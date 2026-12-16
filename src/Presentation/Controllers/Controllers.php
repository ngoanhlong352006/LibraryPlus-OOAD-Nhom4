<?php
declare(strict_types=1);

namespace LibraryPlus\Presentation\Controllers;

use LibraryPlus\Application\Services\AdminReportService;
use LibraryPlus\Application\Services\AiChatbotService;
use LibraryPlus\Application\Services\AuthService;
use LibraryPlus\Application\Services\CatalogService;
use LibraryPlus\Application\Services\CirculationService;
use LibraryPlus\Application\Services\PaymentService;
use LibraryPlus\Application\Services\ReservationService;

/**
 * Tầng Presentation / Controller (GRASP Controller) điều phối yêu cầu từ Boundary UI vào Application Services
 */
class AuthController
{
    public function __construct(private AuthService $authService) {}

    public function login(string $identifier, string $password, string $ip): array
    {
        $account = $this->authService->authenticate($identifier, $password, $ip);
        return ['id' => $account->getId(), 'role' => $account->getRoleName(), 'name' => $account->getFullName()];
    }
}

class CatalogController
{
    public function __construct(private CatalogService $catalogService) {}

    public function index(string $q = '', ?int $categoryId = null, bool $avail = false, int $page = 1): array
    {
        return $this->catalogService->searchBooks($q, $categoryId, $avail, $page);
    }
}

class CirculationController
{
    public function __construct(private CirculationService $circulationService) {}

    public function createLoan(int $readerId, string $barcode, int $staffId): array
    {
        $loan = $this->circulationService->borrowAtCounter($readerId, $barcode, $staffId);
        return ['loanCode' => $loan->getLoanCode(), 'dueDate' => $loan->getDueDate()->format('Y-m-d')];
    }

    public function returnBook(int $loanId, string $condition, int $staffId): array
    {
        return $this->circulationService->returnAtCounter($loanId, $condition, $staffId);
    }

    public function renewOnline(int $loanId, int $readerId): array
    {
        $loan = $this->circulationService->renewLoanOnline($loanId, $readerId);
        return ['loanCode' => $loan->getLoanCode(), 'newDueDate' => $loan->getDueDate()->format('Y-m-d')];
    }
}

class ReservationController
{
    public function __construct(private ReservationService $reservationService) {}

    public function reserve(int $readerId, int $bookId): array
    {
        $res = $this->reservationService->createReservation($readerId, $bookId);
        return ['reservationId' => $res->getId(), 'status' => $res->getStatus()->value];
    }
}

class PaymentController
{
    public function __construct(private PaymentService $paymentService) {}

    public function initiateVietQr(int $readerId, string $orderType, float $amount, ?string $fineIdsCsv = null): array
    {
        return $this->paymentService->createQrOrder($readerId, $orderType, $amount, $fineIdsCsv);
    }

    public function pollPaymentStatus(string $orderCode): array
    {
        return $this->paymentService->checkAndSettleOrder($orderCode);
    }
}

class ChatbotController
{
    public function __construct(private AiChatbotService $chatbotService) {}

    public function ask(string $question): array
    {
        return ['answer' => $this->chatbotService->askLibraryAssistant($question)];
    }
}

class AdminReportController
{
    public function __construct(private AdminReportService $reportService) {}
}
