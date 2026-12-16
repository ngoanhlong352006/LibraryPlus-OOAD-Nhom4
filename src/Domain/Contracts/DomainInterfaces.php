<?php
declare(strict_types=1);

namespace LibraryPlus\Domain\Contracts;

use LibraryPlus\Domain\Entities\Book;
use LibraryPlus\Domain\Entities\BookCopy;
use LibraryPlus\Domain\Entities\Fine;
use LibraryPlus\Domain\Entities\FineTransaction;
use LibraryPlus\Domain\Entities\Loan;
use LibraryPlus\Domain\Entities\MemberPolicy;
use LibraryPlus\Domain\Entities\QrPaymentOrder;
use LibraryPlus\Domain\Entities\Reader;
use LibraryPlus\Domain\Entities\Reservation;
use LibraryPlus\Domain\Entities\StaffUser;

/**
 * Strategy Pattern: Giao diện chiến lược tính tiền phạt đa hình
 */
interface IFineCalculationStrategy
{
    public function calculateFine(int $lateDays, MemberPolicy $policy, string $returnCondition): float;
}

/**
 * Adapter Pattern: Giao diện trừu tượng hóa cổng thanh toán ngân hàng ngoài
 */
interface IPaymentGateway
{
    public function buildVietQrUrl(QrPaymentOrder $order): string;
    public function verifyBankTransfer(string $orderCode, float $expectedAmount): ?array;
}

/**
 * Adapter Pattern: Giao diện nhà cung cấp trợ lý AI RAG
 */
interface IAiAssistantProvider
{
    public function generateAnswer(string $question, string $ragContext): string;
}

/**
 * Repository Pattern Interfaces (Dependency Inversion Principle - DIP)
 */
interface IBookRepository
{
    public function findById(int $id): ?Book;
    public function searchCatalog(string $keyword, ?int $categoryId, bool $onlyAvailable, int $page): array;
    public function findCopyByBarcode(string $barcode): ?BookCopy;
    public function findAvailableCopy(int $bookId): ?BookCopy;
    public function save(Book $book): int;
    public function saveCopy(BookCopy $copy): int;
    public function syncStock(int $bookId): void;
}

interface IReaderRepository
{
    public function findByIdentifier(string $emailOrMemberCode): ?Reader;
    public function findById(int $id): ?Reader;
    public function existsByEmail(string $email): bool;
    public function save(Reader $reader): int;
}

interface IStaffRepository
{
    public function findByEmail(string $email): ?StaffUser;
    public function findById(int $id): ?StaffUser;
    public function save(StaffUser $staff): int;
}

interface ILoanRepository
{
    public function findById(int $id): ?Loan;
    public function countActiveByReader(int $readerId): int;
    public function findActiveByReader(int $readerId): array;
    public function save(Loan $loan): int;
}

interface IReservationRepository
{
    public function findById(int $id): ?Reservation;
    public function findNextWaitingFifo(int $bookId): ?Reservation;
    public function getNextQueuePosition(int $bookId): int;
    public function hasActiveReservation(int $readerId, int $bookId): bool;
    public function save(Reservation $reservation): int;
}

interface IFineRepository
{
    public function findById(int $id): ?Fine;
    public function findByLoanId(int $loanId): ?Fine;
    public function sumUnpaidByReader(int $readerId): float;
    public function findUnpaidByReader(int $readerId): array;
    public function save(Fine $fine): int;
    public function saveTransaction(FineTransaction $tx): int;
}

interface IQrOrderRepository
{
    public function findByOrderCode(string $orderCode): ?QrPaymentOrder;
    public function existsByBankTranId(string $bankTranId): bool;
    public function save(QrPaymentOrder $order): int;
}

interface IActivityLogRepository
{
    public function log(string $actorName, string $role, string $category, string $action, string $ip): void;
}
