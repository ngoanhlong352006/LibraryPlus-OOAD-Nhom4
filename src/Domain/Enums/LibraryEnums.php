<?php
declare(strict_types=1);

namespace LibraryPlus\Domain\Enums;

/**
 * Kiểu liệt kê trạng thái tài khoản (BaseAccount: Reader & StaffUser)
 */
enum AccountStatus: string
{
    case ACTIVE  = 'active';
    case LOCKED  = 'locked';
    case EXPIRED = 'expired';
}

/**
 * Vai trò nhân sự vận hành thư viện (StaffUser)
 */
enum StaffRole: string
{
    case LIBRARIAN = 'librarian';
    case ADMIN     = 'admin';
}

/**
 * Vòng đời trạng thái Bản sao sách vật lý (BookCopy - Khớp State Diagram 06_State_Diagrams)
 */
enum CopyStatus: string
{
    case AVAILABLE   = 'available';
    case RESERVED    = 'reserved';
    case BORROWED    = 'borrowed';
    case MAINTENANCE = 'maintenance';
    case LOST        = 'lost';
}

/**
 * Vòng đời trạng thái Phiếu mượn (Loan - Khớp State Diagram 06_State_Diagrams)
 */
enum LoanStatus: string
{
    case BORROWED = 'borrowed';
    case OVERDUE  = 'overdue';
    case RETURNED = 'returned';
    case LOST     = 'lost';
}

/**
 * Vòng đời trạng thái Yêu cầu đặt trước FIFO (Reservation - Khớp State Diagram 06_State_Diagrams)
 */
enum ReservationStatus: string
{
    case WAITING   = 'waiting';
    case READY     = 'ready';
    case FULFILLED = 'fulfilled';
    case CANCELLED = 'cancelled';
    case EXPIRED   = 'expired';
}

/**
 * Vòng đời trạng thái Khoản phạt (Fine - Khớp State Diagram 06_State_Diagrams)
 */
enum FineStatus: string
{
    case UNPAID  = 'unpaid';
    case PARTIAL = 'partial';
    case PAID    = 'paid';
    case WAIVED  = 'waived';
}

/**
 * Trạng thái Lệnh thanh toán VietQR tự động (QrPaymentOrder)
 */
enum OrderStatus: string
{
    case PENDING   = 'pending';
    case PAID      = 'paid';
    case EXPIRED   = 'expired';
    case CANCELLED = 'cancelled';
}

/**
 * Trạng thái kiểm duyệt đánh giá bạn đọc (Review)
 */
enum ReviewStatus: string
{
    case PENDING  = 'pending';
    case APPROVED = 'approved';
    case HIDDEN   = 'hidden';
}
