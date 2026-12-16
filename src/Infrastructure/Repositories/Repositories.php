<?php
declare(strict_types=1);

namespace LibraryPlus\Infrastructure\Repositories;

use LibraryPlus\Domain\Contracts\IActivityLogRepository;
use LibraryPlus\Domain\Contracts\IBookRepository;
use LibraryPlus\Domain\Contracts\IFineRepository;
use LibraryPlus\Domain\Contracts\ILoanRepository;
use LibraryPlus\Domain\Contracts\IQrOrderRepository;
use LibraryPlus\Domain\Contracts\IReaderRepository;
use LibraryPlus\Domain\Contracts\IReservationRepository;
use LibraryPlus\Domain\Contracts\IStaffRepository;
use LibraryPlus\Domain\Entities\Book;
use LibraryPlus\Domain\Entities\BookCopy;
use LibraryPlus\Domain\Entities\Fine;
use LibraryPlus\Domain\Entities\FineTransaction;
use LibraryPlus\Domain\Entities\Loan;
use LibraryPlus\Domain\Entities\QrPaymentOrder;
use LibraryPlus\Domain\Entities\Reader;
use LibraryPlus\Domain\Entities\Reservation;
use LibraryPlus\Domain\Entities\StaffUser;
use LibraryPlus\Infrastructure\Persistence\DatabaseConnection;

/**
 * Tầng Repository (Pure Fabrication theo GRASP) đóng gói toàn bộ truy vấn PDO SQL
 */
class BookRepository implements IBookRepository
{
    public function __construct(private DatabaseConnection $db) {}

    public function findById(int $id): ?Book { /* PDO SELECT books JOIN authors/categories/publishers/shelves */ return null; }
    public function searchCatalog(string $keyword, ?int $categoryId, bool $onlyAvailable, int $page): array { return []; }
    public function findCopyByBarcode(string $barcode): ?BookCopy { return null; }
    public function findAvailableCopy(int $bookId): ?BookCopy { return null; }
    public function save(Book $book): int { return $book->getId(); }
    public function saveCopy(BookCopy $copy): int { return $copy->getId(); }

    public function syncStock(int $bookId): void
    {
        $pdo = $this->db->getPdo();
        $stmtTotal = $pdo->prepare("SELECT COUNT(*) FROM book_copies WHERE book_id = ? AND status <> 'lost'");
        $stmtTotal->execute([$bookId]);
        $total = (int)$stmtTotal->fetchColumn();

        $stmtAvail = $pdo->prepare("SELECT COUNT(*) FROM book_copies WHERE book_id = ? AND status = 'available'");
        $stmtAvail->execute([$bookId]);
        $avail = (int)$stmtAvail->fetchColumn();

        $pdo->prepare("UPDATE books SET total_copies = ?, available_copies = ? WHERE id = ?")
            ->execute([$total, $avail, $bookId]);
    }
}

class ReaderRepository implements IReaderRepository
{
    public function __construct(private DatabaseConnection $db) {}

    public function findByIdentifier(string $emailOrMemberCode): ?Reader { return null; }
    public function findById(int $id): ?Reader { return null; }
    public function existsByEmail(string $email): bool { return false; }
    public function save(Reader $reader): int { return $reader->getId(); }
}

class StaffRepository implements IStaffRepository
{
    public function __construct(private DatabaseConnection $db) {}

    public function findByEmail(string $email): ?StaffUser { return null; }
    public function findById(int $id): ?StaffUser { return null; }
    public function save(StaffUser $staff): int { return $staff->getId(); }
}

class LoanRepository implements ILoanRepository
{
    public function __construct(private DatabaseConnection $db) {}

    public function findById(int $id): ?Loan { return null; }
    public function countActiveByReader(int $readerId): int { return 0; }
    public function findActiveByReader(int $readerId): array { return []; }
    public function save(Loan $loan): int { return $loan->getId(); }
}

class ReservationRepository implements IReservationRepository
{
    public function __construct(private DatabaseConnection $db) {}

    public function findById(int $id): ?Reservation { return null; }
    public function findNextWaitingFifo(int $bookId): ?Reservation { return null; }
    public function getNextQueuePosition(int $bookId): int { return 1; }
    public function hasActiveReservation(int $readerId, int $bookId): bool { return false; }
    public function save(Reservation $reservation): int { return $reservation->getId(); }
}

class FineRepository implements IFineRepository
{
    public function __construct(private DatabaseConnection $db) {}

    public function findById(int $id): ?Fine { return null; }
    public function findByLoanId(int $loanId): ?Fine { return null; }
    public function sumUnpaidByReader(int $readerId): float { return 0.0; }
    public function findUnpaidByReader(int $readerId): array { return []; }
    public function save(Fine $fine): int { return $fine->getId(); }
    public function saveTransaction(FineTransaction $tx): int { return 1; }
}

class QrOrderRepository implements IQrOrderRepository
{
    public function __construct(private DatabaseConnection $db) {}

    public function findByOrderCode(string $orderCode): ?QrPaymentOrder { return null; }
    public function existsByBankTranId(string $bankTranId): bool { return false; }
    public function save(QrPaymentOrder $order): int { return 1; }
}

class ActivityLogRepository implements IActivityLogRepository
{
    public function __construct(private DatabaseConnection $db) {}

    public function log(string $actorName, string $role, string $category, string $action, string $ip): void
    {
        $stmt = $this->db->getPdo()->prepare(
            "INSERT INTO activity_logs (actor_name, actor_role, category, action_text, ip_address) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$actorName, $role, $category, $action, $ip]);
    }
}
