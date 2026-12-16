# Danh mục Giao diện Mockup & Màn hình Thực nghiệm (LibraryPlus)

Thư mục `/mockups` lưu trữ bộ ảnh giao diện người dùng (UI Mockup & Thực nghiệm) được ánh xạ trực tiếp tới tầng **Boundary / Presentation** trong kiến trúc hướng đối tượng của dự án **LibraryPlus**:

| STT | Tệp hình ảnh | Màn hình / Boundary tương ứng | Use Case liên kết | Phụ trách |
|:---:|---|---|---|---|
| 1 | `ui_01_login.png` | `LoginView` / `AuthController` – Giao diện Đăng nhập hợp nhất (Email / Mã thẻ `DGxxxxx` + OAuth) | `UC01`, `UC02` | Thành viên 1 (Ngô Anh Long) |
| 2 | `ui_02_catalog.png` | `CatalogView` / `CatalogController` – Cổng Độc giả, Tìm kiếm không dấu & Chatbot Gemini AI | `UC03`, `UC04`, `UC08` | Thành viên 2 (Chu Thiên Việt) & TV4 |
| 3 | `ui_03_mybooks.png` | `ReaderPortalView` / `PaymentModalView` – Sách của tôi, Gia hạn, Hàng đợi FIFO & Banner VietQR | `UC05`, `UC06`, `UC07`, `UC09` | Thành viên 3, TV4, TV5 |
| 4 | `ui_04_dashboard.png` | `AdminDashboardView` / `AdminReportController` – Bảng điều khiển KPI & Biểu đồ lưu thông 12 tháng | `UC15` | Thành viên 5 (Nguyễn Bảo Trọng Nghĩa) |
| 5 | `ui_05_books.png` | `BookManagementView` / `CatalogController` – Quản lý Đầu sách & Tồn kho Bản sao vật lý (`LP-2026-XXXXX`) | `UC10`, `UC11` | Thành viên 2 (Chu Thiên Việt) |
| 6 | `ui_06_loans.png` | `CirculationDeskView` / `CirculationController` – Quản lý Lưu thông Mượn – Trả & Theo dõi Quá hạn | `UC12`, `UC13`, `UC14` | Thành viên 3 (Ngô Xuân Tùng) & TV5 |

- **Liên kết thiết kế Figma gốc của nhóm:** https://www.figma.com/design/A9Ph4GiJ5dBWBMDlZzo2tr/wed_thu_vien
