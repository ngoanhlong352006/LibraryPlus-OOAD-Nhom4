<?php
declare(strict_types=1);

namespace LibraryPlus\Domain\Strategies;

use LibraryPlus\Domain\Contracts\IFineCalculationStrategy;
use LibraryPlus\Domain\Entities\MemberPolicy;

/**
 * Chiến lược tính phạt tiêu chuẩn cho Sinh viên & Độc giả tiêu chuẩn
 */
class StandardOverdueFineStrategy implements IFineCalculationStrategy
{
    public function __construct(private int $graceDays = 0) {}

    public function calculateFine(int $lateDays, MemberPolicy $policy, string $returnCondition): float
    {
        if ($lateDays <= $this->graceDays) {
            return 0.0;
        }
        return (float)($lateDays * $policy->getFinePerDay());
    }
}

/**
 * Chiến lược tính phạt ưu đãi ân hạn cho hạng thẻ Giảng viên / Nghiên cứu
 */
class LecturerGraceFineStrategy implements IFineCalculationStrategy
{
    public function __construct(private int $lecturerGraceDays = 3) {}

    public function calculateFine(int $lateDays, MemberPolicy $policy, string $returnCondition): float
    {
        $chargeableDays = max(0, $lateDays - $this->lecturerGraceDays);
        return (float)($chargeableDays * $policy->getFinePerDay());
    }
}

/**
 * Chiến lược tính phạt kết hợp phụ phí hư hỏng / mất bản sao vật lý
 */
class DamagedOrLostFineStrategy implements IFineCalculationStrategy
{
    public function calculateFine(int $lateDays, MemberPolicy $policy, string $returnCondition): float
    {
        $overduePart = max(0, $lateDays) * $policy->getFinePerDay();
        $conditionSurcharge = match ($returnCondition) {
            'Mất'      => 200000.0,
            'Hỏng nhẹ' => 50000.0,
            default    => 0.0,
        };
        return $overduePart + $conditionSurcharge;
    }
}
