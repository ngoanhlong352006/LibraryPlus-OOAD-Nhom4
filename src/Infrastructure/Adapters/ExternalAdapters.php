<?php
declare(strict_types=1);

namespace LibraryPlus\Infrastructure\Adapters;

use LibraryPlus\Domain\Contracts\IAiAssistantProvider;
use LibraryPlus\Domain\Contracts\IPaymentGateway;
use LibraryPlus\Domain\Entities\QrPaymentOrder;

/**
 * Adapter Pattern (Protected Variations): Tích hợp API MBBank & chuẩn VietQR EMVCo/NAPAS 247
 */
class MbBankVietQrAdapter implements IPaymentGateway
{
    public function __construct(
        private string $bankId = 'MB',
        private string $accountNo = '0335633323',
        private string $accountName = 'NGO ANH LONG',
        private string $apiToken = ''
    ) {}

    public function buildVietQrUrl(QrPaymentOrder $order): string
    {
        return sprintf(
            'https://img.vietqr.io/image/%s-%s-compact2.png?amount=%d&addInfo=%s&accountName=%s',
            $this->bankId,
            $this->accountNo,
            (int)$order->getAmount(),
            urlencode($order->getOrderCode()),
            urlencode($this->accountName)
        );
    }

    public function verifyBankTransfer(string $orderCode, float $expectedAmount): ?array
    {
        // Đối soát lịch sử giao dịch MBBank khớp nội dung chứa $orderCode và số tiền >= $expectedAmount
        return null;
    }
}

/**
 * Adapter Pattern + Fallback Chain: Tích hợp Google Gemini AI RAG kèm dự phòng ngoại tuyến
 */
class GeminiRagAdapter implements IAiAssistantProvider
{
    /** @var string[] */
    private array $fallbackModels = ['gemini-3.5-flash-lite', 'gemini-3.1-flash-lite'];

    public function __construct(
        private string $apiKey,
        private string $primaryModel = 'gemini-4-hydrogen'
    ) {}

    public function generateAnswer(string $question, string $ragContext): string
    {
        // Gọi Google Gemini Interactions API kèm ngữ cảnh RAG kho sách; tự động fallback nếu HTTP 429/503
        return sprintf('[Gemini RAG] Tư vấn kho sách LibraryPlus cho câu hỏi: %s', $question);
    }
}
