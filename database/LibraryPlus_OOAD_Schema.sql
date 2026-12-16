/* ==========================================================================
   HỆ THỐNG QUẢN LÝ THƯ VIỆN ĐẠI HỌC THÔNG MINH (LIBRARYPLUS)
   Học phần   : Phân tích và Thiết kế Hướng Đối Tượng (OOAD / OOD)
   Nhóm       : Nhóm 4
   Chuẩn CSDL : 18 Bảng Chuẩn Hóa 3NF (Microsoft SQL Server / T-SQL)
   Ánh xạ 1-1 : Khớp 100% với Mô hình Miền (5e), ERD (5f) và Class Detail (5i)
   ========================================================================== */

USE master;
GO

IF DB_ID(N'LibraryPlus_OOAD') IS NOT NULL
BEGIN
    ALTER DATABASE LibraryPlus_OOAD SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
    DROP DATABASE LibraryPlus_OOAD;
END
GO

CREATE DATABASE LibraryPlus_OOAD;
GO

USE LibraryPlus_OOAD;
GO

/* ==========================================================================
   PHẦN 1. ĐỊNH NGHĨA CẤU TRÚC 18 BẢNG DỮ LIỆU (DDL - CHUẨN 3NF)
   ========================================================================== */

-- 1. Bảng users (Ánh xạ từ lớp StaffUser kế thừa BaseAccount - Chiến lược Concrete Table Inheritance)
CREATE TABLE users (
    id INT IDENTITY(1,1) PRIMARY KEY,
    full_name NVARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'librarian' CHECK (role IN ('admin', 'librarian')),
    phone VARCHAR(30) NULL,
    shift_name NVARCHAR(60) NULL DEFAULT N'Ca hành chính',
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'locked')),
    last_login_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE()
);

-- 2. Bảng member_policies (Ánh xạ từ lớp MemberPolicy)
CREATE TABLE member_policies (
    id INT IDENTITY(1,1) PRIMARY KEY,
    policy_code VARCHAR(30) NOT NULL UNIQUE,
    policy_name NVARCHAR(100) NOT NULL,
    max_books INT NOT NULL DEFAULT 5 CHECK (max_books > 0),
    max_days INT NOT NULL DEFAULT 14 CHECK (max_days > 0),
    max_renewals INT NOT NULL DEFAULT 2 CHECK (max_renewals >= 0),
    fine_per_day DECIMAL(12,0) NOT NULL DEFAULT 3000 CHECK (fine_per_day >= 0)
);

-- 3. Bảng readers (Ánh xạ từ lớp Reader kế thừa BaseAccount)
CREATE TABLE readers (
    id INT IDENTITY(1,1) PRIMARY KEY,
    member_code VARCHAR(20) NOT NULL UNIQUE,
    full_name NVARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NULL,
    birth_date DATE NULL,
    gender NVARCHAR(20) NULL,
    address NVARCHAR(255) NULL,
    policy_id INT NOT NULL DEFAULT 1,
    card_expiry DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'locked', 'expired')),
    created_at DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_readers_policy FOREIGN KEY (policy_id) REFERENCES member_policies(id)
);

-- 4. Bảng categories (Ánh xạ từ lớp Category)
CREATE TABLE categories (
    id INT IDENTITY(1,1) PRIMARY KEY,
    name NVARCHAR(120) NOT NULL UNIQUE,
    description NVARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE()
);

-- 5. Bảng authors (Ánh xạ từ lớp Author)
CREATE TABLE authors (
    id INT IDENTITY(1,1) PRIMARY KEY,
    name NVARCHAR(150) NOT NULL,
    country NVARCHAR(100) NULL,
    bio NVARCHAR(500) NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE()
);

-- 6. Bảng publishers (Ánh xạ từ lớp Publisher)
CREATE TABLE publishers (
    id INT IDENTITY(1,1) PRIMARY KEY,
    name NVARCHAR(150) NOT NULL,
    phone VARCHAR(30) NULL,
    email VARCHAR(150) NULL,
    address NVARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE()
);

-- 7. Bảng shelves (Ánh xạ từ lớp Shelf - Quan hệ Aggregation o-- với Book)
CREATE TABLE shelves (
    id INT IDENTITY(1,1) PRIMARY KEY,
    shelf_code VARCHAR(30) NOT NULL UNIQUE,
    floor_area NVARCHAR(100) NOT NULL,
    description NVARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE()
);

-- 8. Bảng books (Ánh xạ từ lớp Book)
CREATE TABLE books (
    id INT IDENTITY(1,1) PRIMARY KEY,
    isbn VARCHAR(25) NOT NULL UNIQUE,
    title NVARCHAR(255) NOT NULL,
    author_id INT NOT NULL,
    category_id INT NOT NULL,
    publisher_id INT NOT NULL,
    shelf_id INT NULL,
    publish_year INT NULL,
    language NVARCHAR(60) NOT NULL DEFAULT N'Tiếng Việt',
    pages INT NULL CHECK (pages IS NULL OR pages > 0),
    cover_url VARCHAR(500) NOT NULL,
    description NVARCHAR(MAX) NULL,
    total_copies INT NOT NULL DEFAULT 0 CHECK (total_copies >= 0),
    available_copies INT NOT NULL DEFAULT 0 CHECK (available_copies >= 0),
    status VARCHAR(20) NOT NULL DEFAULT 'active' CHECK (status IN ('active', 'hidden')),
    created_at DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_books_author FOREIGN KEY (author_id) REFERENCES authors(id),
    CONSTRAINT FK_books_category FOREIGN KEY (category_id) REFERENCES categories(id),
    CONSTRAINT FK_books_publisher FOREIGN KEY (publisher_id) REFERENCES publishers(id),
    CONSTRAINT FK_books_shelf FOREIGN KEY (shelf_id) REFERENCES shelves(id)
);

-- 9. Bảng book_copies (Ánh xạ từ lớp BookCopy - Quan hệ Composition *-- với Book)
CREATE TABLE book_copies (
    id INT IDENTITY(1,1) PRIMARY KEY,
    book_id INT NOT NULL,
    barcode VARCHAR(30) NOT NULL UNIQUE,
    condition_text NVARCHAR(50) NOT NULL DEFAULT N'Tốt',
    status VARCHAR(25) NOT NULL DEFAULT 'available'
        CHECK (status IN ('available', 'borrowed', 'reserved', 'maintenance', 'lost')),
    acquired_date DATE NOT NULL DEFAULT CAST(GETDATE() AS DATE),
    borrow_count INT NOT NULL DEFAULT 0 CHECK (borrow_count >= 0),
    notes NVARCHAR(255) NULL,
    CONSTRAINT FK_copies_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- 10. Bảng loans (Ánh xạ từ lớp Loan)
CREATE TABLE loans (
    id INT IDENTITY(1,1) PRIMARY KEY,
    loan_code VARCHAR(30) NOT NULL UNIQUE,
    reader_id INT NOT NULL,
    copy_id INT NOT NULL,
    book_id INT NOT NULL,
    staff_id INT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    renewal_count INT NOT NULL DEFAULT 0 CHECK (renewal_count >= 0),
    status VARCHAR(20) NOT NULL DEFAULT 'borrowed'
        CHECK (status IN ('borrowed', 'overdue', 'returned', 'lost')),
    return_condition NVARCHAR(100) NULL,
    notes NVARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT CK_loans_dates CHECK (due_date >= borrow_date),
    CONSTRAINT FK_loans_reader FOREIGN KEY (reader_id) REFERENCES readers(id),
    CONSTRAINT FK_loans_copy FOREIGN KEY (copy_id) REFERENCES book_copies(id),
    CONSTRAINT FK_loans_book FOREIGN KEY (book_id) REFERENCES books(id),
    CONSTRAINT FK_loans_staff FOREIGN KEY (staff_id) REFERENCES users(id)
);

-- 11. Bảng reservations (Ánh xạ từ lớp Reservation - Hàng đợi FIFO)
CREATE TABLE reservations (
    id INT IDENTITY(1,1) PRIMARY KEY,
    book_id INT NOT NULL,
    reader_id INT NOT NULL,
    copy_id INT NULL,
    queue_position INT NOT NULL DEFAULT 1 CHECK (queue_position >= 1),
    reserved_at DATETIME NOT NULL DEFAULT GETDATE(),
    expire_at DATETIME NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'waiting'
        CHECK (status IN ('waiting', 'ready', 'fulfilled', 'cancelled', 'expired')),
    notes NVARCHAR(255) NULL,
    CONSTRAINT FK_res_book FOREIGN KEY (book_id) REFERENCES books(id),
    CONSTRAINT FK_res_reader FOREIGN KEY (reader_id) REFERENCES readers(id),
    CONSTRAINT FK_res_copy FOREIGN KEY (copy_id) REFERENCES book_copies(id)
);

-- 12. Bảng fines (Ánh xạ từ lớp Fine - Quan hệ 1 - 0..1 với Loan qua UNIQUE loan_id)
CREATE TABLE fines (
    id INT IDENTITY(1,1) PRIMARY KEY,
    loan_id INT NOT NULL UNIQUE,
    reader_id INT NOT NULL,
    reason NVARCHAR(255) NOT NULL,
    amount DECIMAL(12,0) NOT NULL DEFAULT 0 CHECK (amount >= 0),
    paid_amount DECIMAL(12,0) NOT NULL DEFAULT 0 CHECK (paid_amount >= 0),
    waived_amount DECIMAL(12,0) NOT NULL DEFAULT 0 CHECK (waived_amount >= 0),
    status VARCHAR(20) NOT NULL DEFAULT 'unpaid'
        CHECK (status IN ('unpaid', 'partial', 'paid', 'waived')),
    created_at DATETIME NOT NULL DEFAULT GETDATE(),
    updated_at DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT CK_fines_balance CHECK (paid_amount + waived_amount <= amount),
    CONSTRAINT FK_fines_loan FOREIGN KEY (loan_id) REFERENCES loans(id),
    CONSTRAINT FK_fines_reader FOREIGN KEY (reader_id) REFERENCES readers(id)
);

-- 13. Bảng fine_transactions (Ánh xạ từ lớp FineTransaction - Composition *-- với Fine)
CREATE TABLE fine_transactions (
    id INT IDENTITY(1,1) PRIMARY KEY,
    fine_id INT NOT NULL,
    staff_id INT NULL,
    tx_type VARCHAR(20) NOT NULL CHECK (tx_type IN ('payment', 'waiver')),
    amount DECIMAL(12,0) NOT NULL CHECK (amount > 0),
    payment_method NVARCHAR(50) NULL,
    note NVARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_finetx_fine FOREIGN KEY (fine_id) REFERENCES fines(id) ON DELETE CASCADE,
    CONSTRAINT FK_finetx_staff FOREIGN KEY (staff_id) REFERENCES users(id)
);

-- 14. Bảng reviews (Ánh xạ từ lớp Review)
CREATE TABLE reviews (
    id INT IDENTITY(1,1) PRIMARY KEY,
    book_id INT NOT NULL,
    reader_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment NVARCHAR(1000) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending'
        CHECK (status IN ('pending', 'approved', 'hidden')),
    created_at DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_reviews_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    CONSTRAINT FK_reviews_reader FOREIGN KEY (reader_id) REFERENCES readers(id)
);

-- 15. Bảng favorites (Bảng trung gian tách từ quan hệ N-M Reader <-> Book trong Domain Model)
CREATE TABLE favorites (
    id INT IDENTITY(1,1) PRIMARY KEY,
    reader_id INT NOT NULL,
    book_id INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT UQ_favorites_reader_book UNIQUE (reader_id, book_id),
    CONSTRAINT FK_fav_reader FOREIGN KEY (reader_id) REFERENCES readers(id) ON DELETE CASCADE,
    CONSTRAINT FK_fav_book FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE
);

-- 16. Bảng settings (Ánh xạ từ lớp SystemSetting)
CREATE TABLE settings (
    setting_key VARCHAR(80) PRIMARY KEY,
    setting_value NVARCHAR(MAX) NULL,
    updated_at DATETIME NOT NULL DEFAULT GETDATE()
);

-- 17. Bảng activity_logs (Ánh xạ từ lớp ActivityLog)
CREATE TABLE activity_logs (
    id INT IDENTITY(1,1) PRIMARY KEY,
    actor_name NVARCHAR(120) NOT NULL,
    actor_role VARCHAR(30) NOT NULL,
    category VARCHAR(40) NOT NULL,
    action_text NVARCHAR(500) NOT NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE()
);

-- 18. Bảng qr_payment_orders (Ánh xạ từ lớp QrPaymentOrder - Đối soát VietQR MBBank)
CREATE TABLE qr_payment_orders (
    id INT IDENTITY(1,1) PRIMARY KEY,
    order_code VARCHAR(32) NOT NULL UNIQUE,
    order_type VARCHAR(30) NOT NULL
        CHECK (order_type IN ('fine', 'borrow_online', 'reservation_online')),
    reader_id INT NOT NULL,
    fine_id INT NULL,
    fine_ids_csv VARCHAR(255) NULL,
    book_id INT NULL,
    reservation_id INT NULL,
    result_code VARCHAR(80) NULL,
    amount DECIMAL(12,0) NOT NULL CHECK (amount > 0),
    status VARCHAR(20) NOT NULL DEFAULT 'pending'
        CHECK (status IN ('pending', 'paid', 'expired', 'cancelled')),
    bank_tran_id VARCHAR(80) NULL,
    bank_description NVARCHAR(500) NULL,
    expires_at DATETIME NOT NULL,
    paid_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT GETDATE(),
    CONSTRAINT FK_qr_reader FOREIGN KEY (reader_id) REFERENCES readers(id),
    CONSTRAINT FK_qr_fine FOREIGN KEY (fine_id) REFERENCES fines(id),
    CONSTRAINT FK_qr_book FOREIGN KEY (book_id) REFERENCES books(id),
    CONSTRAINT FK_qr_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);
GO

/* ==========================================================================
   PHẦN 2. CHỈ MỤC TỐI ƯU HIỆU NĂNG TRUY VẤN (INDEXES - ĐÁP ỨNG NFR-01)
   ========================================================================== */
CREATE INDEX IX_books_title ON books(title);
CREATE INDEX IX_books_category ON books(category_id, status);
CREATE INDEX IX_copies_book_status ON book_copies(book_id, status);
CREATE INDEX IX_loans_reader_status ON loans(reader_id, status);
CREATE INDEX IX_loans_status_due ON loans(status, due_date);
CREATE INDEX IX_reservations_fifo ON reservations(book_id, status, queue_position);
CREATE INDEX IX_fines_reader_status ON fines(reader_id, status);
CREATE INDEX IX_qr_orders_lookup ON qr_payment_orders(order_code, status);
CREATE UNIQUE INDEX UX_qr_bank_tran ON qr_payment_orders(bank_tran_id) WHERE bank_tran_id IS NOT NULL;
GO

/* ==========================================================================
   PHẦN 3. DỮ LIỆU KHỞI TẠO CỐT LÕI (SEED DATA KIỂM CHỨNG NGHIỆP VỤ OOAD)
   ========================================================================== */
INSERT INTO member_policies (policy_code, policy_name, max_books, max_days, max_renewals, fine_per_day) VALUES
('STUDENT',  N'Thẻ Sinh viên Đại học',       5, 14, 2, 3000),
('LECTURER', N'Thẻ Giảng viên / Nghiên cứu', 10, 30, 3, 2000),
('STANDARD', N'Thẻ Độc giả Tiêu chuẩn',      4, 14, 1, 3000);

INSERT INTO users (full_name, email, password_hash, role, phone, shift_name, status) VALUES
(N'Ngô Anh Long (Admin)', 'admin@libraryplus.edu.vn', '$2y$10$EMo5zqV0iAV1gQPzrpYY9OBOoNSnYPqFxLXqu.RFlR8LAaW9aMEJG', 'admin', '0335633323', N'Toàn thời gian', 'active'),
(N'Nguyễn Thu Hà',        'thuthu@libraryplus.edu.vn', '$2y$10$EMo5zqV0iAV1gQPzrpYY9OBOoNSnYPqFxLXqu.RFlR8LAaW9aMEJG', 'librarian', '0912345678', N'Ca sáng', 'active');

INSERT INTO readers (member_code, full_name, email, password_hash, phone, birth_date, gender, address, policy_id, card_expiry, status) VALUES
('DG00001', N'Nguyễn Minh Anh', 'minhanh@student.edu.vn', '$2y$10$EMo5zqV0iAV1gQPzrpYY9OBOoNSnYPqFxLXqu.RFlR8LAaW9aMEJG', '0905112233', '2004-03-15', N'Nữ', N'Cầu Giấy, Hà Nội', 1, '2027-12-31', 'active'),
('DG00002', N'TS. Đặng Thanh Tùng', 'thanhtung@lecturer.edu.vn', '$2y$10$EMo5zqV0iAV1gQPzrpYY9OBOoNSnYPqFxLXqu.RFlR8LAaW9aMEJG', '0966558899', '1988-01-25', N'Nam', N'Ba Đình, Hà Nội', 2, '2028-12-31', 'active');

INSERT INTO categories (name, description) VALUES
(N'Công nghệ phần mềm', N'Phân tích thiết kế hướng đối tượng, kiến trúc hệ thống, Clean Code'),
(N'Khoa học dữ liệu',   N'Cơ sở dữ liệu phân tán, trí tuệ nhân tạo, học máy');

INSERT INTO authors (name, country, bio) VALUES
(N'Robert C. Martin', N'Hoa Kỳ', N'Tác giả Clean Code, Clean Architecture và nguyên lý SOLID'),
(N'Craig Larman',     N'Canada', N'Tác giả Applying UML and Patterns (GRASP & OOAD kinh điển)');

INSERT INTO publishers (name, phone, email, address) VALUES
(N'Prentice Hall / Pearson', '02438512345', 'academic@pearson.com', N'New Jersey, USA');

INSERT INTO shelves (shelf_code, floor_area, description) VALUES
('A01', N'Tầng 2 - Khu CNTT', N'Kệ sách Kỹ thuật phần mềm & OOAD');

INSERT INTO books (isbn, title, author_id, category_id, publisher_id, shelf_id, publish_year, language, pages, cover_url, description, total_copies, available_copies, status) VALUES
('9780131489066', N'Applying UML and Patterns: An Introduction to OOAD', 2, 1, 1, 1, 2004, N'Tiếng Anh', 736, 'https://covers.openlibrary.org/b/isbn/9780131489066-L.jpg', N'Giáo trình kinh điển về OOA/OOD, Domain Model và 9 nguyên lý GRASP.', 2, 2, 'active'),
('9780132350884', N'Clean Code: A Handbook of Agile Software Craftsmanship', 1, 1, 1, 1, 2008, N'Tiếng Anh', 464, 'https://covers.openlibrary.org/b/isbn/9780132350884-L.jpg', N'Chuẩn mực viết mã hướng đối tượng sạch và dễ bảo trì.', 2, 2, 'active');

INSERT INTO book_copies (book_id, barcode, condition_text, status, acquired_date, borrow_count) VALUES
(1, 'LP-2026-00001', N'Tốt', 'available', '2026-01-15', 5),
(1, 'LP-2026-00002', N'Tốt', 'available', '2026-01-15', 3),
(2, 'LP-2026-00003', N'Tốt', 'available', '2026-01-15', 8),
(2, 'LP-2026-00004', N'Tốt', 'available', '2026-01-15', 4);

INSERT INTO settings (setting_key, setting_value) VALUES
('library_name', N'Thư viện Đại học Thông minh LibraryPlus'),
('grace_days', N'0'),
('reservation_hold_hours', N'72'),
('qr_order_ttl_minutes', N'15'),
('vietqr_bank_id', N'MB'),
('vietqr_account_no', N'0335633323');
GO
