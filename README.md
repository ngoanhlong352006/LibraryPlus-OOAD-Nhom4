# 📚 LibraryPlus — Phân tích và Thiết kế Hướng Đối Tượng (OOAD / OOD)

> **Học phần:** Phân tích và Thiết kế Hướng Đối Tượng (*Object-Oriented Analysis and Design – OOAD*)  
> **Đề tài:** Hệ thống Quản lý Thư viện Đại học Thông minh (**LibraryPlus**)  
> **Nhóm thực hiện:** **Nhóm 4**  
> **Chuẩn mô hình hóa:** UML 2.5.1 · Kiến trúc Phân tầng BCE / Controller–Service–Repository · SOLID · GRASP · GoF Design Patterns · CSDL 3NF (18 bảng)

---

## 1. Giới thiệu & Mục tiêu OOAD

Kho lưu trữ này được thiết kế **độc lập hoàn toàn cho học phần Phân tích & Thiết kế Hướng Đối Tượng (OOAD/OOD)** của dự án **LibraryPlus**. Thay vì tiếp cận hướng thủ tục (Procedural/Script-centric), toàn bộ hệ thống được phân tích và thiết kế xuyên suốt theo tư duy hướng đối tượng chuẩn mực:

1. **Tách bạch rõ ràng Giai đoạn Phân tích (OOA) và Thiết kế (OOD):**
   - **OOA:** Xác định Tác nhân kế thừa, 15 Use Case cốt lõi kèm phân rã `<<include>>` / `<<extend>>`, Đặc tả Use Case gắn liền 1-1 với Biểu đồ Tuần tự Phân tích, và **Mô hình Miền (Domain Model)** thuần khái niệm nghiệp vụ (không trộn khóa ngoại hay phương thức lập trình).
   - **OOD:** Thiết kế **ERD 18 bảng chuẩn 3NF** có giải thích quy tắc ánh xạ từ Domain Model, **Biểu đồ Tuần tự Thiết kế chi tiết** theo kiến trúc `Controller – Service – Repository – Entity` (BCE/CSR) sử dụng khung `alt`/`opt`/`loop`, **4 Biểu đồ Trạng thái (State Machine Diagrams)** và **Biểu đồ Lớp Chi tiết (Design Class Diagram)** đầy đủ phạm vi truy cập, kiểu dữ liệu, chữ ký phương thức.
2. **Áp dụng 4 Tính chất OOP, Nguyên lý SOLID / GRASP & 5 Mẫu Thiết kế (Design Patterns):**
   - **Strategy Pattern:** `IFineCalculationStrategy` (`StandardOverdueFineStrategy`, `LecturerGraceFineStrategy`, `DamagedOrLostFineStrategy`) tính phạt đa hình theo hạng thẻ và tình trạng sách trả.
   - **Repository Pattern:** `IBookRepository`, `ILoanRepository`, `IReaderRepository`, `IFineRepository`... tách biệt logic miền khỏi truy vấn SQL PDO.
   - **Adapter Pattern:** `IPaymentGateway` (`MbBankVietQrAdapter`) và `IAiAssistantProvider` (`GeminiRagAdapter`) cô lập sự thay đổi của API bên thứ ba (*Protected Variations*).
   - **Factory Method Pattern:** `CodeGeneratorFactory` chuẩn hóa sinh mã `DGxxxxx`, `LP-2026-XXXXX`, `PM-2026-XXXX`, `LPQRxxxxxx`.
   - **Singleton Pattern:** `DatabaseConnection` quản lý phiên kết nối PDO và Transaction ACID thống nhất.
3. **Truy vết Nhất quán 100% (End-to-End Traceability):** Yêu cầu (`FR-01..FR-20`) ↔ Use Case (`UC01..UC15`) ↔ Sequence Diagram ↔ State Diagram ↔ Design Class Diagram ↔ Khung mã nguồn OOP (`/src`) ↔ Lược đồ CSDL (`/database`).

---

## 2. Phân công Nhiệm vụ 5 Thành viên (Nhóm 4 — Đồng đều 20%/người)

| STT | Thành viên | Mã SV | Nhánh Git (`branch`) | Phân hệ & Hạng mục OOAD Phụ trách | Đóng góp |
|:---:|---|---:|---|---|:---:|
| **1** | **Ngô Anh Long** *(Nhóm trưởng)* | `A49591` | `member1-auth-usecase` | **Phân hệ 1 (Xác thực & Hồ sơ):** Lời mở đầu, Mô tả bài toán, Yêu cầu `FR`/`NFR`, Use Case Tổng quát, Phân rã PH1, Đặc tả & Sequence `UC01`, `UC02`, `UC09`, Ma trận truy vết. | **20%** |
| **2** | **Chu Thiên Việt** | `A49763` | `member2-catalog-domain` | **Phân hệ 2 (Kho sách & Biên mục):** Phân rã PH2, Đặc tả & Sequence `UC03`, `UC10`, `UC11`, Thiết kế `SD-D02`, Xây dựng **Domain Model (5e)** & phân tích lớp khái niệm miền. | **20%** |
| **3** | **Ngô Xuân Tùng** | `A49636` | `member3-circulation-erd` | **Phân hệ 3 (Lưu thông Mượn – Trả & Thẻ):** Phân rã PH3, Đặc tả & Sequence `UC05`, `UC12`, `UC13`, Thiết kế `SD-D03`, Xây dựng **ERD 18 bảng 3NF & Ánh xạ Domain → ERD (5f)**. | **20%** |
| **4** | **Trương Gia Bảo** | `A49954` | `member4-reservation-state` | **Phân hệ 4 (Đặt trước FIFO, Tương tác & AI):** Phân rã PH4, Đặc tả & Sequence `UC04`, `UC07`, `UC08`, Thiết kế `SD-D04`, Xây dựng **4 Biểu đồ Trạng thái – State Diagrams (5h)**. | **20%** |
| **5** | **Nguyễn Bảo Trọng Nghĩa** | `A49994` | `member5-payment-classdetail` | **Phân hệ 5 (VietQR, Tiền phạt & Quản trị):** Phân rã PH5, Đặc tả & Sequence `UC06`, `UC14`, `UC15`, Thiết kế `SD-D05`, **Class Detail (5i)**, OOP/SOLID/GRASP/Patterns, Thực nghiệm & Kết luận. | **20%** |

---

## 3. Cấu trúc Kho lưu trữ (Repository Structure)

```text
LibraryPlus-OOAD-Nhom4/
├── README.md                                   # Tổng quan dự án OOAD & hướng dẫn sử dụng
├── GIT_WORKFLOW_5_MEMBERS.md                   # Quy trình phân nhánh Git minh bạch cho 5 thành viên
├── .gitignore                                  # Loại bỏ file tạm Word, Draw.io backup, môi trường
│
├── report/                                     # TÀI LIỆU BÁO CÁO & ÔN TẬP BẢO VỆ
│   ├── BaoCao_CuoiKy_OOAD_Nhom4_LibraryPlus.docx       # Báo cáo Word hoàn chỉnh chuẩn học thuật (chèn sẵn toàn bộ sơ đồ)
│   ├── HuongDan_OnTap_BaoVe_5ThanhVien.md              # Tài liệu học bài & 30+ câu hỏi-đáp phản biện OOAD (Markdown)
│   └── HuongDan_OnTap_BaoVe_5ThanhVien.docx            # Bản in Word tài liệu ôn tập bảo vệ chia cho 5 thành viên
│
├── diagrams/                                   # BỘ SƠ ĐỒ UML 2.5 CHUẨN DRAW.IO (.drawio)
│   ├── 01_UseCase_TongQuat.drawio              # Biểu đồ Use Case tổng quát toàn hệ thống (6 Actor, 15 UC)
│   ├── 02_UseCase_PhanRa.drawio                # 5 trang Use Case phân rã theo 5 phân hệ (<<include>>, <<extend>>)
│   ├── 03_Sequence_Diagrams.drawio             # Biểu đồ tuần tự Phân tích (15 UC) & Thiết kế chi tiết BCE/CSR (5 luồng lõi)
│   ├── 04_Domain_Model.drawio                  # Mô hình miền khái niệm (OOA - 16 lớp miền, không FK/method)
│   ├── 05_ERD.drawio                           # Lược đồ quan hệ thực thể vật lý ERD 18 bảng chuẩn hóa 3NF
│   ├── 06_State_Diagrams.drawio                # 4 Biểu đồ trạng thái: BookCopy, Loan, Reservation, Fine
│   ├── 07_Class_Detail.drawio                  # Biểu đồ lớp thiết kế chi tiết (Design Class Diagram + Patterns)
│   └── exports/                                # Toàn bộ ảnh PNG độ phân giải cao kết xuất từ bộ sơ đồ UML
│
├── database/                                   # THIẾT KẾ CƠ SỞ DỮ LIỆU VẬT LÝ (MỤC 5f)
│   └── LibraryPlus_OOAD_Schema.sql             # Kịch bản T-SQL tạo 18 bảng 3NF, PK/FK/CHECK, Index & Seed Data
│
├── src/                                        # KHUNG MÃ NGUỒN OOP PHP 8.2+ KHỚP 1-1 VỚI CLASS DETAIL (MỤC 5i)
│   ├── Domain/
│   │   ├── Enums/LibraryEnums.php              # Các Enum trạng thái khớp 100% với State Diagram
│   │   ├── Entities/AccountEntities.php        # BaseAccount (abstract), Reader, StaffUser, MemberPolicy
│   │   ├── Entities/CatalogEntities.php        # Book, BookCopy (Composition), Category, Author, Publisher, Shelf, Review
│   │   ├── Entities/CirculationEntities.php    # Loan, Reservation, Fine, FineTransaction, QrPaymentOrder, ActivityLog
│   │   ├── Contracts/DomainInterfaces.php      # Interfaces: Strategy, Gateways & Repositories (DIP)
│   │   ├── Strategies/FineStrategies.php       # 3 lớp cài đặt Strategy tính tiền phạt đa hình
│   │   └── Factories/CodeGeneratorFactory.php  # Factory sinh mã DGxxxxx, LP-2026-XXXXX, PM-2026-XXXX, LPQRxxxxxx
│   ├── Infrastructure/
│   │   ├── Persistence/DatabaseConnection.php  # Singleton quản lý kết nối PDO & Transaction ACID
│   │   ├── Repositories/Repositories.php       # Các lớp Repository truy xuất CSDL SQL Server / SQLite
│   │   └── Adapters/ExternalAdapters.php       # MbBankVietQrAdapter & GeminiRagAdapter
│   ├── Application/
│   │   └── Services/ApplicationServices.php    # AuthService, CatalogService, CirculationService, ReservationService, PaymentService...
│   └── Presentation/
│       └── Controllers/Controllers.php         # Các lớp GRASP Controller nhận request từ tầng giao diện Boundary
│
└── mockups/                                    # GIAO DIỆN MOCKUP & MÀN HÌNH THỰC NGHIỆM (MỤC 6 & PHỤ LỤC 8)
    ├── MOCKUPS_INDEX.md                        # Bảng ánh xạ màn hình UI ↔ Boundary ↔ Use Case
    └── ui_01_login.png ... ui_06_loans.png     # Ảnh chụp màn hình giao diện thực tế
```

---

## 4. Hướng dẫn Mở Sơ đồ `.drawio`, Báo cáo & Khởi tạo CSDL

1. **Xem và chỉnh sửa sơ đồ UML (`.drawio`):**
   - Mở trang web [https://app.diagrams.net](https://app.diagrams.net) (hoặc cài **Draw.io Desktop** / extension **Draw.io Integration** trên VS Code).
   - Chọn **File → Open from → Device** và mở bất kỳ tệp nào trong thư mục `/diagrams`. Các tệp nhiều trang (`02_UseCase_PhanRa.drawio`, `03_Sequence_Diagrams.drawio`, `06_State_Diagrams.drawio`) có thanh chuyển tab từng sơ đồ ở góc dưới màn hình.
2. **Xem Báo cáo Cuối kỳ & Cập nhật Mục lục Word:**
   - Mở `report/BaoCao_CuoiKy_OOAD_Nhom4_LibraryPlus.docx` bằng Microsoft Word 2016/2019/365.
   - Toàn bộ sơ đồ PNG độ phân giải cao từ `/diagrams/exports` và ảnh Mockup từ `/mockups` **đã được nhúng trực tiếp** đúng vị trí.
   - Nếu chỉnh sửa thêm nội dung, nhấn `Ctrl + A` rồi nhấn `F9` → chọn *Update entire table* để cập nhật số trang tự động cho Mục lục.
3. **Khởi tạo Cơ sở dữ liệu 18 bảng:**
   - Mở **SQL Server Management Studio (SSMS)**, kết nối tới `localhost\SQLEXPRESS`, mở tệp `database/LibraryPlus_OOAD_Schema.sql` và nhấn **Execute (F5)**.
