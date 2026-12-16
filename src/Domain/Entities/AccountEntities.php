<?php
declare(strict_types=1);

namespace LibraryPlus\Domain\Entities;

use DateTimeImmutable;
use DomainException;
use LibraryPlus\Domain\Enums\AccountStatus;
use LibraryPlus\Domain\Enums\StaffRole;

/**
 * Lớp trừu tượng BaseAccount (Thể hiện tính Trừu tượng & Kế thừa trong OOP)
 */
abstract class BaseAccount
{
    public function __construct(
        protected int $id,
        protected string $fullName,
        protected string $email,
        protected string $passwordHash,
        protected ?string $phone,
        protected AccountStatus $status,
        protected DateTimeImmutable $createdAt
    ) {}

    public function getId(): int { return $this->id; }
    public function getFullName(): string { return $this->fullName; }
    public function getEmail(): string { return $this->email; }
    public function getStatus(): AccountStatus { return $this->status; }

    public function isActive(): bool
    {
        return $this->status === AccountStatus::ACTIVE;
    }

    public function verifyPassword(string $rawPassword): bool
    {
        return password_verify($rawPassword, $this->passwordHash);
    }

    public function changePassword(string $oldRaw, string $newRaw): void
    {
        if (!$this->verifyPassword($oldRaw)) {
            throw new DomainException('Mật khẩu hiện tại không chính xác.');
        }
        if (mb_strlen($newRaw) < 6) {
            throw new DomainException('Mật khẩu mới phải có tối thiểu 6 ký tự.');
        }
        $this->passwordHash = password_hash($newRaw, PASSWORD_BCRYPT);
    }

    abstract public function getRoleName(): string;
}

/**
 * Lớp MemberPolicy (Chính sách mượn theo hạng thẻ - Quan hệ Aggregation o-- với Reader)
 */
class MemberPolicy
{
    public function __construct(
        private int $id,
        private string $policyCode,
        private string $policyName,
        private int $maxBooks,
        private int $maxDays,
        private int $maxRenewals,
        private float $finePerDay
    ) {}

    public function getId(): int { return $this->id; }
    public function getPolicyCode(): string { return $this->policyCode; }
    public function getPolicyName(): string { return $this->policyName; }
    public function getMaxBooks(): int { return $this->maxBooks; }
    public function getMaxDays(): int { return $this->maxDays; }
    public function getMaxRenewals(): int { return $this->maxRenewals; }
    public function getFinePerDay(): float { return $this->finePerDay; }

    public function calculateDueDate(DateTimeImmutable $borrowDate): DateTimeImmutable
    {
        return $borrowDate->modify(sprintf('+%d days', $this->maxDays));
    }

    public function allowsRenewal(int $currentRenewals): bool
    {
        return $currentRenewals < $this->maxRenewals;
    }
}

/**
 * Lớp Reader kế thừa BaseAccount (Ánh xạ bảng readers)
 */
class Reader extends BaseAccount
{
    public function __construct(
        int $id,
        private string $memberCode,
        string $fullName,
        string $email,
        string $passwordHash,
        ?string $phone,
        private ?DateTimeImmutable $birthDate,
        private ?string $gender,
        private ?string $address,
        private MemberPolicy $policy,
        private DateTimeImmutable $cardExpiry,
        AccountStatus $status,
        DateTimeImmutable $createdAt
    ) {
        parent::__construct($id, $fullName, $email, $passwordHash, $phone, $status, $createdAt);
    }

    public function getMemberCode(): string { return $this->memberCode; }
    public function getPolicy(): MemberPolicy { return $this->policy; }
    public function getCardExpiry(): DateTimeImmutable { return $this->cardExpiry; }

    public function isCardExpired(DateTimeImmutable $refDate): bool
    {
        return $refDate > $this->cardExpiry || $this->status === AccountStatus::EXPIRED;
    }

    public function canBorrow(int $activeLoanCount, float $unpaidFineTotal, DateTimeImmutable $today): bool
    {
        return $this->isActive()
            && !$this->isCardExpired($today)
            && $unpaidFineTotal <= 0.0
            && $activeLoanCount < $this->policy->getMaxBooks();
    }

    public function updateProfile(string $fullName, ?string $phone, ?string $address, ?string $gender): void
    {
        $this->fullName = trim($fullName);
        $this->phone = $phone;
        $this->address = $address;
        $this->gender = $gender;
    }

    public function getRoleName(): string
    {
        return 'reader';
    }
}

/**
 * Lớp StaffUser kế thừa BaseAccount (Ánh xạ bảng users - Thủ thư & Quản trị viên)
 */
class StaffUser extends BaseAccount
{
    public function __construct(
        int $id,
        string $fullName,
        string $email,
        string $passwordHash,
        private StaffRole $role,
        ?string $phone,
        private string $shiftName,
        AccountStatus $status,
        private ?DateTimeImmutable $lastLoginAt,
        DateTimeImmutable $createdAt
    ) {
        parent::__construct($id, $fullName, $email, $passwordHash, $phone, $status, $createdAt);
    }

    public function isAdmin(): bool
    {
        return $this->role === StaffRole::ADMIN;
    }

    public function recordLoginTimestamp(DateTimeImmutable $now): void
    {
        $this->lastLoginAt = $now;
    }

    public function getRoleName(): string
    {
        return $this->role->value;
    }
}
