<?php
declare(strict_types=1);

namespace LibraryPlus\Application\Services;

use DateTimeImmutable;
use DomainException;
use LibraryPlus\Domain\Contracts\IActivityLogRepository;
use LibraryPlus\Domain\Contracts\IAiAssistantProvider;
use LibraryPlus\Domain\Contracts\IBookRepository;
use LibraryPlus\Domain\Contracts\IFineCalculationStrategy;
use LibraryPlus\Domain\Contracts\IFineRepository;
use LibraryPlus\Domain\Contracts\ILoanRepository;
use LibraryPlus\Domain\Contracts\IPaymentGateway;
use LibraryPlus\Domain\Contracts\IQrOrderRepository;
use LibraryPlus\Domain\Contracts\IReaderRepository;
use LibraryPlus\Domain\Contracts\IReservationRepository;
use LibraryPlus\Domain\Contracts\IStaffRepository;
use LibraryPlus\Domain\Entities\BaseAccount;
use LibraryPlus\Domain\Entities\Fine;
use LibraryPlus\Domain\Entities\Loan;
use LibraryPlus\Domain\Entities\QrPaymentOrder;
use LibraryPlus\Domain\Entities\Reservation;
use LibraryPlus\Domain\Enums\ReservationStatus;
use LibraryPlus\Domain\Factories\CodeGeneratorFactory;
use LibraryPlus\Infrastructure\Persistence\DatabaseConnection;

/**
 * AuthService: Xử lý đăng nhập hợp nhất (UC01), đăng ký thẻ (UC02) & hồ sơ cá nhân (UC09)
 */
class AuthService
{
    public function __construct(
        private IReaderRepository $readerRepo,
        private IStaffRepository $staffRepo,
        private IActivityLogRepository $logRepo
    ) {}

    public function authenticate(string $identifier, string $password, string $ip): BaseAccount
    {
        $account = $this->staffRepo->findByEmail($identifier)
            ?? $this->readerRepo->findByIdentifier($identifier);

        if ($account === null || !$account->verifyPassword($password)) {
            throw new DomainException('Thông tin đăng nhập hoặc mật khẩu không chính xác.');
        }
        if (!$account->isActive()) {
            throw new DomainException('Tài khoản hoặc thẻ thư viện hiện đang bị khóa.');
        }
        $this->logRepo->log($account->getFullName(), $account->getRoleName(), 'login', 'Đăng nhập thành công', $ip);
        return $account;
    }
}

/**
 * ReservationService: Điều phối đặt trước hàng đợi FIFO & cấp quyền giữ sách 72 giờ (UC07)
 */
class ReservationService
{
    public function __construct(
        private DatabaseConnection $db,
        private IBookRepository $bookRepo,
        private IReaderRepository $readerRepo,
        private IReservationRepository $resRepo,
        private IFineRepository $fineRepo
    ) {}

    public function createReservation(int $readerId, int $bookId): Reservation
    {
        $reader = $this->readerRepo->findById($readerId)
            ?? throw new DomainException('Không tìm thấy thẻ độc giả.');
        if ($this->fineRepo->sumUnpaidByReader($readerId) > 0) {
            throw new DomainException('Độc giả đang có khoản phạt chưa tất toán.');
        }
        if ($this->resRepo->hasActiveReservation($readerId, $bookId)) {
            throw new DomainException('Độc giả đã có yêu cầu đặt trước đang hoạt động cho đầu sách này.');
        }

        $this->db->beginTransaction();
        try {
            $availCopy = $this->bookRepo->findAvailableCopy($bookId);
            $now = new DateTimeImmutable();
            if ($availCopy !== null) {
                $availCopy->markReserved();
                $this->bookRepo->saveCopy($availCopy);
                $reservation = new Reservation(0, $bookId, $readerId, $availCopy->getId(), 1, $now);
                $reservation->assignCopyHold($availCopy->getId(), 72);
            } else {
                $nextPos = $this->resRepo->getNextQueuePosition($bookId);
                $reservation = new Reservation(0, $bookId, $readerId, null, $nextPos, $now, null, ReservationStatus::WAITING);
            }
            $this->resRepo->save($reservation);
            $this->bookRepo->syncStock($bookId);
            $this->db->commit();
            return $reservation;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function allocateCopyToNextFifoOrRelease(int $bookId, int $copyId): void
    {
        $nextWaiting = $this->resRepo->findNextWaitingFifo($bookId);
        if ($nextWaiting !== null) {
            $nextWaiting->assignCopyHold($copyId, 72);
            $this->resRepo->save($nextWaiting);
        }
        $this->bookRepo->syncStock($bookId);
    }
}

/**
 * CirculationService: Lập phiếu mượn, trả sách, tính phạt Strategy & gia hạn (UC05, UC13)
 */
class CirculationService
{
    public function __construct(
        private DatabaseConnection $db,
        private IBookRepository $bookRepo,
        private IReaderRepository $readerRepo,
        private ILoanRepository $loanRepo,
        private IFineRepository $fineRepo,
        private ReservationService $reservationService,
        private IFineCalculationStrategy $fineStrategy,
        private IActivityLogRepository $logRepo
    ) {}

    public function borrowAtCounter(int $readerId, string $barcode, int $staffId, string $ip = '127.0.0.1'): Loan
    {
        $today = new DateTimeImmutable();
        $reader = $this->readerRepo->findById($readerId)
            ?? throw new DomainException('Độc giả không tồn tại.');
        $activeLoans = $this->loanRepo->countActiveByReader($readerId);
        $unpaidFine  = $this->fineRepo->sumUnpaidByReader($readerId);

        if (!$reader->canBorrow($activeLoans, $unpaidFine, $today)) {
            throw new DomainException('Độc giả vượt hạn mức mượn, thẻ hết hạn hoặc đang nợ tiền phạt.');
        }

        $copy = $this->bookRepo->findCopyByBarcode($barcode)
            ?? throw new DomainException('Mã vạch bản sao không tồn tại.');

        $this->db->beginTransaction();
        try {
            $copy->markBorrowed();
            $this->bookRepo->saveCopy($copy);

            $loanCode = CodeGeneratorFactory::generateLoanCode((int)$today->format('Y'), random_int(1, 9999));
            $dueDate  = $reader->getPolicy()->calculateDueDate($today);
            $loan     = new Loan(0, $loanCode, $readerId, $copy->getId(), $copy->getBookId(), $staffId, $today, $dueDate);

            $this->loanRepo->save($loan);
            $this->bookRepo->syncStock($copy->getBookId());
            $this->logRepo->log('Staff#' . $staffId, 'librarian', 'loan', 'Lập phiếu mượn ' . $loanCode, $ip);
            $this->db->commit();
            return $loan;
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function returnAtCounter(int $loanId, string $condition, int $staffId, string $ip = '127.0.0.1'): array
    {
        $today = new DateTimeImmutable();
        $loan  = $this->loanRepo->findById($loanId)
            ?? throw new DomainException('Không tìm thấy phiếu mượn.');
        $reader = $this->readerRepo->findById($loan->getReaderId())
            ?? throw new DomainException('Không tìm thấy độc giả.');

        $this->db->beginTransaction();
        try {
            $lateDays = $loan->getLateDays($today);
            $loan->completeReturn($today, $condition);
            $this->loanRepo->save($loan);

            $fineAmount = $this->fineStrategy->calculateFine($lateDays, $reader->getPolicy(), $condition);
            $createdFine = null;
            if ($fineAmount > 0.0) {
                $reason = sprintf('Trả sách quá hạn %d ngày / Tình trạng: %s', $lateDays, $condition);
                $createdFine = new Fine(0, $loan->getId(), $reader->getId(), $reason, $fineAmount);
                $this->fineRepo->save($createdFine);
            }

            if ($condition !== 'Mất') {
                $this->reservationService->allocateCopyToNextFifoOrRelease($loan->getBookId(), $loan->getCopyId());
            } else {
                $this->bookRepo->syncStock($loan->getBookId());
            }

            $this->logRepo->log('Staff#' . $staffId, 'librarian', 'loan', 'Tiếp nhận trả phiếu ' . $loan->getLoanCode(), $ip);
            $this->db->commit();
            return ['loan' => $loan, 'fine' => $createdFine];
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function renewLoanOnline(int $loanId, int $readerId): Loan
    {
        $loan   = $this->loanRepo->findById($loanId) ?? throw new DomainException('Phiếu mượn không tồn tại.');
        $reader = $this->readerRepo->findById($readerId) ?? throw new DomainException('Độc giả không tồn tại.');

        if ($this->fineRepo->sumUnpaidByReader($readerId) > 0.0) {
            throw new DomainException('Vui lòng thanh toán hết nợ phạt trước khi gia hạn.');
        }

        $policy = $reader->getPolicy();
        $loan->renew($policy->getMaxDays(), $policy->getMaxRenewals());
        $this->loanRepo->save($loan);
        return $loan;
    }
}

/**
 * PaymentService: Khởi tạo lệnh VietQR động & đối soát gạch nợ tự động lũy đẳng (UC06, UC14)
 */
class PaymentService
{
    public function __construct(
        private DatabaseConnection $db,
        private IQrOrderRepository $qrOrderRepo,
        private IFineRepository $fineRepo,
        private IPaymentGateway $paymentGateway,
        private IActivityLogRepository $logRepo
    ) {}

    public function createQrOrder(int $readerId, string $orderType, float $amount, ?string $fineIdsCsv = null): array
    {
        $orderCode = CodeGeneratorFactory::generateQrOrderCode();
        $expiresAt = (new DateTimeImmutable())->modify('+15 minutes');
        $order = new QrPaymentOrder(0, $orderCode, $orderType, $readerId, $amount, $expiresAt, fineIdsCsv: $fineIdsCsv);
        $this->qrOrderRepo->save($order);

        return [
            'orderCode' => $orderCode,
            'qrImageUrl' => $this->paymentGateway->buildVietQrUrl($order),
            'expiresAt' => $expiresAt->format('Y-m-d H:i:s'),
        ];
    }

    public function checkAndSettleOrder(string $orderCode): array
    {
        $order = $this->qrOrderRepo->findByOrderCode($orderCode)
            ?? throw new DomainException('Không tìm thấy lệnh thanh toán QR.');

        $now = new DateTimeImmutable();
        if ($order->isExpired($now)) {
            return ['status' => 'expired'];
        }

        $matchedTx = $this->paymentGateway->verifyBankTransfer($orderCode, $order->getAmount());
        if ($matchedTx === null) {
            return ['status' => 'pending'];
        }

        // Kiểm tra tính lũy đẳng (Idempotency - BR-12)
        $bankTranId = (string)$matchedTx['bankTranId'];
        if ($this->qrOrderRepo->existsByBankTranId($bankTranId)) {
            return ['status' => 'paid', 'idempotent' => true];
        }

        $this->db->beginTransaction();
        try {
            $order->markPaid($bankTranId, $now);
            $this->qrOrderRepo->save($order);

            if ($order->getOrderType() === 'fine') {
                $unpaidFines = $this->fineRepo->findUnpaidByReader($order->getReaderId());
                foreach ($unpaidFines as $fine) {
                    $tx = $fine->applyPayment($fine->getRemainingBalance(), 'VietQR MBBank', null, $bankTranId);
                    $this->fineRepo->save($fine);
                    $this->fineRepo->saveTransaction($tx);
                }
            }

            $this->logRepo->log('Reader#' . $order->getReaderId(), 'reader', 'fine', 'Gạch nợ VietQR ' . $orderCode, '127.0.0.1');
            $this->db->commit();
            return ['status' => 'paid', 'bankTranId' => $bankTranId];
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}

/**
 * CatalogService & AiChatbotService & AdminReportService
 */
class CatalogService
{
    public function __construct(private IBookRepository $bookRepo) {}

    public function searchBooks(string $keyword, ?int $categoryId, bool $onlyAvailable, int $page = 1): array
    {
        return $this->bookRepo->searchCatalog($keyword, $categoryId, $onlyAvailable, $page);
    }
}

class AiChatbotService
{
    public function __construct(
        private IBookRepository $bookRepo,
        private IAiAssistantProvider $aiProvider
    ) {}

    public function askLibraryAssistant(string $question): string
    {
        $catalogSnapshot = json_encode($this->bookRepo->searchCatalog($question, null, false, 1), JSON_UNESCAPED_UNICODE);
        return $this->aiProvider->generateAnswer($question, (string)$catalogSnapshot);
    }
}

class AdminReportService
{
    public function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }
        return $value;
    }
}
