<?php
declare(strict_types=1);

namespace LibraryPlus\Domain\Factories;

/**
 * Factory Method Pattern: Chuẩn hóa quy tắc sinh mã định danh nghiệp vụ toàn hệ thống
 */
final class CodeGeneratorFactory
{
    public static function generateMemberCode(int $nextSeq): string
    {
        return sprintf('DG%05d', $nextSeq);
    }

    public static function generateCopyBarcode(int $year, int $nextSeq): string
    {
        return sprintf('LP-%d-%05d', $year, $nextSeq);
    }

    public static function generateLoanCode(int $year, int $nextSeq): string
    {
        return sprintf('PM-%d-%04d', $year, $nextSeq);
    }

    public static function generateQrOrderCode(): string
    {
        return 'LPQR' . strtoupper(bin2hex(random_bytes(3)));
    }
}
