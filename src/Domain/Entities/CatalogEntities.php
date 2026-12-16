<?php
declare(strict_types=1);

namespace LibraryPlus\Domain\Entities;

use DateTimeImmutable;
use DomainException;
use LibraryPlus\Domain\Enums\CopyStatus;
use LibraryPlus\Domain\Enums\ReviewStatus;

class Category
{
    public function __construct(
        private int $id,
        private string $name,
        private ?string $description = null
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
}

class Author
{
    public function __construct(
        private int $id,
        private string $name,
        private ?string $country = null,
        private ?string $bio = null
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
}

class Publisher
{
    public function __construct(
        private int $id,
        private string $name,
        private ?string $phone = null,
        private ?string $email = null,
        private ?string $address = null
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
}

class Shelf
{
    public function __construct(
        private int $id,
        private string $shelfCode,
        private string $floorArea,
        private ?string $description = null
    ) {}

    public function getId(): int { return $this->id; }
    public function getShelfCode(): string { return $this->shelfCode; }
    public function getLocationLabel(): string
    {
        return sprintf('%s (%s)', $this->shelfCode, $this->floorArea);
    }
}

/**
 * Lớp BookCopy (Bản sao vật lý - Thuộc thành phần Composition *-- của Book)
 */
class BookCopy
{
    public function __construct(
        private int $id,
        private int $bookId,
        private string $barcode,
        private string $conditionText,
        private CopyStatus $status,
        private DateTimeImmutable $acquiredDate,
        private int $borrowCount = 0,
        private ?string $notes = null
    ) {}

    public function getId(): int { return $this->id; }
    public function getBookId(): int { return $this->bookId; }
    public function getBarcode(): string { return $this->barcode; }
    public function getStatus(): CopyStatus { return $this->status; }

    public function markBorrowed(): void
    {
        if (!in_array($this->status, [CopyStatus::AVAILABLE, CopyStatus::RESERVED], true)) {
            throw new DomainException('Bản sao không ở trạng thái sẵn sàng cho mượn.');
        }
        $this->status = CopyStatus::BORROWED;
        $this->borrowCount++;
    }

    public function markReserved(): void
    {
        if ($this->status !== CopyStatus::AVAILABLE) {
            throw new DomainException('Chỉ bản sao đang sẵn sàng mới có thể đặt giữ.');
        }
        $this->status = CopyStatus::RESERVED;
    }

    public function markReturned(string $conditionText): void
    {
        $this->conditionText = $conditionText;
        $this->status = CopyStatus::AVAILABLE;
    }

    public function markMaintenance(string $reason): void
    {
        $this->status = CopyStatus::MAINTENANCE;
        $this->notes = $reason;
    }

    public function markLost(string $note): void
    {
        $this->status = CopyStatus::LOST;
        $this->notes = $note;
    }
}

/**
 * Lớp Book (Đầu sách biên mục - Sở hữu Composition *-- danh sách BookCopy)
 */
class Book
{
    /** @var BookCopy[] */
    private array $copies = [];

    public function __construct(
        private int $id,
        private string $isbn,
        private string $title,
        private Author $author,
        private Category $category,
        private Publisher $publisher,
        private ?Shelf $shelf,
        private ?int $publishYear,
        private string $language,
        private ?int $pages,
        private string $coverUrl,
        private ?string $description,
        private int $totalCopies = 0,
        private int $availableCopies = 0,
        private string $status = 'active'
    ) {}

    public function getId(): int { return $this->id; }
    public function getIsbn(): string { return $this->isbn; }
    public function getTitle(): string { return $this->title; }
    public function getAvailableCopies(): int { return $this->availableCopies; }

    public function addCopy(string $barcode, string $conditionText = 'Tốt'): BookCopy
    {
        $copy = new BookCopy(0, $this->id, $barcode, $conditionText, CopyStatus::AVAILABLE, new DateTimeImmutable());
        $this->copies[] = $copy;
        $this->recalculateStock();
        return $copy;
    }

    public function recalculateStock(): void
    {
        $activeCopies = array_filter($this->copies, fn(BookCopy $c) => $c->getStatus() !== CopyStatus::LOST);
        $availCopies  = array_filter($this->copies, fn(BookCopy $c) => $c->getStatus() === CopyStatus::AVAILABLE);
        $this->totalCopies = count($activeCopies);
        $this->availableCopies = count($availCopies);
    }

    public function hasAvailableCopy(): bool
    {
        return $this->availableCopies > 0;
    }
}

/**
 * Lớp Review (Đánh giá & Nhận xét sách)
 */
class Review
{
    public function __construct(
        private int $id,
        private int $bookId,
        private int $readerId,
        private int $rating,
        private string $comment,
        private ReviewStatus $status = ReviewStatus::PENDING,
        private ?DateTimeImmutable $createdAt = null
    ) {
        if ($rating < 1 || $rating > 5) {
            throw new DomainException('Điểm đánh giá phải từ 1 đến 5 sao.');
        }
    }

    public function approve(): void { $this->status = ReviewStatus::APPROVED; }
    public function hide(): void { $this->status = ReviewStatus::HIDDEN; }
    public function getStatus(): ReviewStatus { return $this->status; }
}
