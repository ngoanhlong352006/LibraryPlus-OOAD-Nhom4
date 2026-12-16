<?php
declare(strict_types=1);

namespace LibraryPlus\Domain\Entities;

use DateTimeImmutable;
use DomainException;
use LibraryPlus\Domain\Enums\FineStatus;
use LibraryPlus\Domain\Enums\LoanStatus;
use LibraryPlus\Domain\Enums\OrderStatus;
use LibraryPlus\Domain\Enums\ReservationStatus;

/**
 * Lớp Loan (Phiếu mượn / Trả sách - Khớp State Diagram Loan)
 */
class Loan
{
    public function __construct(
        private int $id,
        private string $loanCode,
        private int $readerId,
        private int $copyId,
        private int $bookId,
        private ?int $staffId,
        private DateTimeImmutable $borrowDate,
        private DateTimeImmutable $dueDate,
        private ?DateTimeImmutable $returnDate = null,
        private int $renewalCount = 0,
        private LoanStatus $status = LoanStatus::BORROWED,
        private ?string $returnCondition = null
    ) {}

    public function getId(): int { return $this->id; }
    public function getLoanCode(): string { return $this->loanCode; }
    public function getReaderId(): int { return $this->readerId; }
    public function getCopyId(): int { return $this->copyId; }
    public function getBookId(): int { return $this->bookId; }
    public function getDueDate(): DateTimeImmutable { return $this->dueDate; }
    public function getRenewalCount(): int { return $this->renewalCount; }
    public function getStatus(): LoanStatus { return $this->status; }

    public function getLateDays(DateTimeImmutable $refDate): int
    {
        if ($refDate <= $this->dueDate) {
            return 0;
        }
        return (int)$this->dueDate->diff($refDate)->days;
    }

    public function checkAndMarkOverdue(DateTimeImmutable $refDate, int $graceDays = 0): bool
    {
        if ($this->status === LoanStatus::BORROWED && $this->getLateDays($refDate) > $graceDays) {
            $this->status = LoanStatus::OVERDUE;
            return true;
        }
        return false;
    }

    public function renew(int $extensionDays, int $maxRenewals): void
    {
        if ($this->status !== LoanStatus::BORROWED) {
            throw new DomainException('Chỉ phiếu đang mượn đúng hạn mới được gia hạn.');
        }
        if ($this->renewalCount >= $maxRenewals) {
            throw new DomainException('Phiếu mượn đã đạt giới hạn gia hạn tối đa.');
        }
        $this->dueDate = $this->dueDate->modify(sprintf('+%d days', $extensionDays));
        $this->renewalCount++;
    }

    public function completeReturn(DateTimeImmutable $returnDate, string $condition): void
    {
        $this->returnDate = $returnDate;
        $this->returnCondition = $condition;
        $this->status = ($condition === 'Mất') ? LoanStatus::LOST : LoanStatus::RETURNED;
    }
}

/**
 * Lớp Reservation (Yêu cầu đặt trước giữ sách FIFO - Khớp State Diagram Reservation)
 */
class Reservation
{
    public function __construct(
        private int $id,
        private int $bookId,
        private int $readerId,
        private ?int $copyId,
        private int $queuePosition,
        private DateTimeImmutable $reservedAt,
        private ?DateTimeImmutable $expireAt = null,
        private ReservationStatus $status = ReservationStatus::WAITING,
        private ?string $notes = null
    ) {}

    public function getId(): int { return $this->id; }
    public function getBookId(): int { return $this->bookId; }
    public function getReaderId(): int { return $this->readerId; }
    public function getCopyId(): ?int { return $this->copyId; }
    public function getStatus(): ReservationStatus { return $this->status; }

    public function assignCopyHold(int $copyId, int $holdHours = 72): void
    {
        $this->copyId = $copyId;
        $this->status = ReservationStatus::READY;
        $this->expireAt = (new DateTimeImmutable())->modify(sprintf('+%d hours', $holdHours));
    }

    public function fulfill(): void
    {
        if ($this->status !== ReservationStatus::READY) {
            throw new DomainException('Phiếu đặt trước chưa sẵn sàng để bàn giao.');
        }
        $this->status = ReservationStatus::FULFILLED;
    }

    public function cancel(): void
    {
        if (!in_array($this->status, [ReservationStatus::WAITING, ReservationStatus::READY], true)) {
            throw new DomainException('Không thể hủy phiếu đặt trước đã kết thúc.');
        }
        $this->status = ReservationStatus::CANCELLED;
    }

    public function checkAndMarkExpired(DateTimeImmutable $now): bool
    {
        if ($this->status === ReservationStatus::READY && $this->expireAt !== null && $now > $this->expireAt) {
            $this->status = ReservationStatus::EXPIRED;
            return true;
        }
        return false;
    }
}

/**
 * Lớp FineTransaction (Bút toán sổ cái thu phạt/miễn giảm - Composition *-- thuộc Fine)
 */
class FineTransaction
{
    public function __construct(
        private int $id,
        private int $fineId,
        private ?int $staffId,
        private string $txType,
        private float $amount,
        private ?string $paymentMethod,
        private ?string $note,
        private DateTimeImmutable $createdAt
    ) {}
}

/**
 * Lớp Fine (Khoản phạt gắn 1 - 0..1 với Loan, sở hữu Composition *-- FineTransaction)
 */
class Fine
{
    /** @var FineTransaction[] */
    private array $transactions = [];

    public function __construct(
        private int $id,
        private int $loanId,
        private int $readerId,
        private string $reason,
        private float $amount,
        private float $paidAmount = 0.0,
        private float $waivedAmount = 0.0,
        private FineStatus $status = FineStatus::UNPAID
    ) {}

    public function getId(): int { return $this->id; }
    public function getAmount(): float { return $this->amount; }
    public function getStatus(): FineStatus { return $this->status; }

    public function getRemainingBalance(): float
    {
        return max(0.0, $this->amount - $this->paidAmount - $this->waivedAmount);
    }

    public function applyPayment(float $amount, string $method, ?int $staffId, string $note): FineTransaction
    {
        $applied = min($amount, $this->getRemainingBalance());
        if ($applied <= 0) {
            throw new DomainException('Khoản phạt đã được tất toán.');
        }
        $this->paidAmount += $applied;
        $this->recalculateStatus();
        $tx = new FineTransaction(0, $this->id, $staffId, 'payment', $applied, $method, $note, new DateTimeImmutable());
        $this->transactions[] = $tx;
        return $tx;
    }

    public function applyWaiver(float $amount, int $staffId, string $reason): FineTransaction
    {
        $applied = min($amount, $this->getRemainingBalance());
        if ($applied <= 0) {
            throw new DomainException('Không còn dư nợ phạt để miễn giảm.');
        }
        $this->waivedAmount += $applied;
        $this->recalculateStatus();
        $tx = new FineTransaction(0, $this->id, $staffId, 'waiver', $applied, 'Waiver', $reason, new DateTimeImmutable());
        $this->transactions[] = $tx;
        return $tx;
    }

    private function recalculateStatus(): void
    {
        if ($this->getRemainingBalance() <= 0.0) {
            $this->status = ($this->paidAmount <= 0.0 && $this->waivedAmount > 0.0)
                ? FineStatus::WAIVED
                : FineStatus::PAID;
        } elseif ($this->paidAmount + $this->waivedAmount > 0.0) {
            $this->status = FineStatus::PARTIAL;
        } else {
            $this->status = FineStatus::UNPAID;
        }
    }
}

/**
 * Lớp QrPaymentOrder (Lệnh thanh toán động VietQR EMVCo MBBank)
 */
class QrPaymentOrder
{
    public function __construct(
        private int $id,
        private string $orderCode,
        private string $orderType,
        private int $readerId,
        private float $amount,
        private DateTimeImmutable $expiresAt,
        private OrderStatus $status = OrderStatus::PENDING,
        private ?string $fineIdsCsv = null,
        private ?int $bookId = null,
        private ?int $reservationId = null,
        private ?string $bankTranId = null,
        private ?DateTimeImmutable $paidAt = null
    ) {}

    public function getOrderCode(): string { return $this->orderCode; }
    public function getOrderType(): string { return $this->orderType; }
    public function getReaderId(): int { return $this->readerId; }
    public function getAmount(): float { return $this->amount; }
    public function getStatus(): OrderStatus { return $this->status; }
    public function getFineIdsCsv(): ?string { return $this->fineIdsCsv; }

    public function isExpired(DateTimeImmutable $now): bool
    {
        return $this->status === OrderStatus::PENDING && $now > $this->expiresAt;
    }

    public function markPaid(string $bankTranId, DateTimeImmutable $paidAt): void
    {
        $this->bankTranId = $bankTranId;
        $this->paidAt = $paidAt;
        $this->status = OrderStatus::PAID;
    }
}

class SystemSetting
{
    public function __construct(
        private string $settingKey,
        private ?string $settingValue,
        private DateTimeImmutable $updatedAt
    ) {}
}

class ActivityLog
{
    public function __construct(
        private int $id,
        private string $actorName,
        private string $actorRole,
        private string $category,
        private string $actionText,
        private ?string $ipAddress,
        private DateTimeImmutable $createdAt
    ) {}
}
