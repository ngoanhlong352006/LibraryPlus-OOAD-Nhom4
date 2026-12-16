# 🎓 CẨM NANG ÔN TẬP & HỎI – ĐÁP BẢO VỆ ĐỒ ÁN OOAD CHO 5 THÀNH VIÊN (NHÓM 4 – LIBRARYPLUS)

> **Mục tiêu tài liệu:** Chia đều khối lượng kiến thức **20%/thành viên** theo đúng cụm logic mà từng người phụ trách trong báo cáo `BaoCao_CuoiKy_OOAD_Nhom4_LibraryPlus.docx`. Mỗi thành viên chỉ cần nắm chắc **phần khung tổng quan 2 phút** và **phần chuyên sâu của riêng mình** là tự tin trả lời trọn điểm vấn đáp môn **Phân tích và Thiết kế Hướng Đối Tượng (OOAD / OOD)**.

---

## 📌 PHẦN CHUNG (CẢ 5 THÀNH VIÊN CẦN NẮM TRONG 2 PHÚT)

- **Tên đề tài:** Hệ thống Quản lý Thư viện Đại học Thông minh (**LibraryPlus**).
- **Kiến trúc OOD áp dụng:** Phân tầng **Presentation (Controllers) → Application (Services) → Domain (Rich Entities, Enums, Contracts, Strategies, Factories) → Infrastructure (Singleton PDO, Repositories, External Adapters)** — tương ứng mô hình **Boundary – Control – Entity (BCE)** mở rộng.
- **Số lượng thành phần chuẩn hóa 100% xuyên suốt:**
  - **6 Actors:** `Guest` `<|--` `Reader`; `Librarian` `<|--` `Admin`; cùng 2 hệ thống ngoài `Google Gemini AI API` và `MBBank VietQR API`.
  - **15 Use Cases cốt lõi (`UC01`..`UC15`):** Mỗi thành viên phụ trách đúng **3 Use Case** + **1 Biểu đồ Use Case Phân rã** + **3 Biểu đồ Tuần tự Phân tích** + **1 Biểu đồ Tuần tự Thiết kế chi tiết (`SD-D01`..`SD-D05`)** + **1 Hạng mục Mô hình hóa trọng tâm**.
  - **17 Lớp khái niệm Domain Model (OOA)** → Ánh xạ chuẩn sang **18 Bảng CSDL 3NF (ERD)** và **5 Design Patterns** (*Strategy, Adapter, Repository, Factory Method, Singleton*).

---

## 👤 THÀNH VIÊN 1: NGÔ ANH LONG (`A49591` – Nhóm trưởng)
### Phụ trách: Phân hệ 1 (Xác thực & Hồ sơ) · Use Case Tổng quát · Yêu cầu FR/NFR & Ma trận Truy vết (20%)

#### 1. Hồ sơ phụ trách cần mở khi bảo vệ
- **Mục báo cáo:** Chương 1 (Lời mở đầu & Phân công), Mục `2.1` (Mô tả bài toán & Tác nhân), Mục `2.2` (`FR-01..20`, `NFR-01..08`, Ma trận truy vết), Mục `2.3.1` (UC Tổng quát), Phân rã PH1, Đặc tả `UC01`, `UC02`, `UC09`, Thiết kế `SD-D01`.
- **Sơ đồ `.drawio`:** `01_UseCase_TongQuat.drawio`, trang 1 của `02_UseCase_PhanRa.drawio`, `SD_A01`, `SD_A02`, `SD_A09` và `SD_D01` trong `03_Sequence_Diagrams.drawio`.
- **Lớp mã nguồn `/src`:** `BaseAccount` (abstract), `Reader`, `StaffUser` (`AccountEntities.php`), `AuthService`, `AuthController`.

#### 2. Tóm tắt luồng nghiệp vụ & tư duy OOD cốt lõi
- Hệ thống dùng **1 cổng đăng nhập hợp nhất** cho cả Nhân viên lẫn Độc giả. Thay vì viết 2 hàm kiểm tra mật khẩu rời rạc, ta thiết kế lớp trừu tượng `BaseAccount` chứa `#email`, `#passwordHash`, `#status` và phương thức `+verifyPassword()`, `+changePassword()`, `+abstract getRoleName()`.
- `Reader` và `StaffUser` kế thừa `BaseAccount`. Khi `AuthService.authenticate()` chạy, nó tìm trong `IStaffRepository` trước rồi tới `IReaderRepository`, trả về kiểu đa hình `BaseAccount` (thỏa mãn **Liskov Substitution Principle – LSP**).

#### 3. Bộ 6 Câu hỏi – Đáp Phản biện OOAD dành cho Thành viên 1

**Câu 1.1: Tại sao trong Biểu đồ Use Case Tổng quát, nhóm vẽ mũi tên tam giác rỗng từ `Reader` lên `Guest` và từ `Admin` lên `Librarian`?**
> **Trả lời:** Đó là quan hệ **Khái quát hóa / Kế thừa Tác nhân (Actor Generalization)** trong UML 2.5. `Reader` kế thừa toàn bộ quyền không cần đăng nhập của `Guest` (như tra cứu sách `UC03`, hỏi Chatbot `UC04`) và bổ sung các quyền cá nhân (`UC05..UC09`). Tương tự, `Admin` kế thừa toàn bộ nghiệp vụ vận hành của `Librarian` (`UC10..UC14`) và có thêm quyền quản trị hệ thống (`UC15`). Cách vẽ này đúng bản chất hướng đối tượng và giúp sơ đồ không bị rối bởi hàng chục đường nối lặp lại.

**Câu 1.2: Phân biệt rõ quan hệ `<<include>>` và `<<extend>>` trong sơ đồ phân rã Phân hệ 1 của em? Tại sao chiều mũi tên lại ngược nhau?**
> **Trả lời:**
> - `<<include>>` là hành vi **bắt buộc phải thực thi** mỗi khi Use Case gốc chạy. Ví dụ `UC01 (Đăng nhập)` luôn `<<include>>` `UC01.1 (Kiểm tra Rate-Limit & Bcrypt)` — mũi tên hướng **từ UC gốc sang UC bị bao hàm** vì UC gốc phụ thuộc vào nó.
> - `<<extend>>` là hành vi **tùy chọn, chỉ kích hoạt khi thỏa điều kiện** tại điểm mở rộng. Ví dụ `UC09.1 (Đổi mật khẩu)` `<<extend>>` `UC09 (Quản lý hồ sơ)` chỉ khi độc giả nhập mật khẩu mới — mũi tên hướng **từ UC mở rộng quay về UC gốc** để giữ cho `UC09` hoàn toàn độc lập, không cần biết tới các nhánh mở rộng.

**Câu 1.3: Tại sao lớp `BaseAccount` phải khai báo là `abstract class` mà không phải lớp thường hay `interface`?**
> **Trả lời:** Vì trong thế giới thực của LibraryPlus không tồn tại một "tài khoản chung chung" nào không mang vai trò cụ thể (phải là `Reader` hoặc `StaffUser`), nên `BaseAccount` không được phép khởi tạo trực tiếp (`new BaseAccount()`). Đồng thời, ta dùng `abstract class` thay vì `interface` vì `Reader` và `StaffUser` chia sẻ chung cả **trạng thái lưu trữ** (`#id`, `#fullName`, `#email`, `#passwordHash`, `#status`) lẫn **cài đặt phương thức dùng chung** (`verifyPassword()`, `changePassword()`), trong khi ép các lớp con cài đặt đa hình phương thức trừu tượng `getRoleName()`.

**Câu 1.4: Sự khác nhau giữa Biểu đồ Tuần tự ở mục `2.4` (`SD-A01`) và Biểu đồ Tuần tự ở mục `2.7` (`SD-D01`) là gì?**
> **Trả lời:**
> - Ở mục `2.4` (**Mức Phân tích – OOA**): Tập trung trả lời câu hỏi *Hệ thống làm gì (What)* theo từng bước trong bảng đặc tả Use Case, sử dụng các đối tượng phân tích khái quát (`LoginView`, `AuthController`, `BaseAccount`).
> - Ở mục `2.7` (**Mức Thiết kế chi tiết – OOD**): Trả lời câu hỏi *Các đối tượng phần mềm cộng tác thế nào (How)* theo kiến trúc phân tầng `AuthController → AuthService → IStaffRepository/IReaderRepository → BaseAccount → IActivityLogRepository`, sử dụng đúng 100% tên phương thức, tham số, kiểu trả về và khung `alt` khớp với Biểu đồ Lớp Chi tiết.

**Câu 1.5: Ma trận truy vết (Traceability Matrix) ở mục `2.2.3` đóng vai trò gì trong đồ án OOAD?**
> **Trả lời:** Ma trận truy vết chứng minh hệ thống không có "yêu cầu mồ côi" hay "lớp thừa vô nghĩa": mỗi yêu cầu `FR` đều dẫn tới ít nhất một `Use Case`, được hiện thực hóa bởi một cụm lớp `Controller/Service/Entity` cụ thể và lưu trữ xuống đúng bảng vật lý trong `ERD`. Khi một yêu cầu thay đổi, nhóm xác định được ngay những lớp và bảng nào bị ảnh hưởng.

**Câu 1.6: Yêu cầu phi chức năng `NFR-03` (Tính dễ bảo trì & mở rộng) ảnh hưởng thế nào tới thiết kế hướng đối tượng của nhóm?**
> **Trả lời:** `NFR-03` buộc nhóm không viết gộp SQL và giao diện vào cùng một file như lối thủ tục, mà phải áp dụng **DIP (Dependency Inversion)** và **OCP (Open/Closed)**: tách giao diện `I*Repository`, `IFineCalculationStrategy`, `IPaymentGateway` để dễ dàng mở rộng tính năng mà không sửa mã lõi.

---

## 👤 THÀNH VIÊN 2: CHU THIÊN VIỆT (`A49763`)
### Phụ trách: Phân hệ 2 (Biên mục Kho sách & Tra cứu Catalog) · Mô hình Miền (Domain Model – Mục 2.5) (20%)

#### 1. Hồ sơ phụ trách cần mở khi bảo vệ
- **Mục báo cáo:** Phân rã PH2 (`2.3.2`), Đặc tả & Sequence phân tích `UC03`, `UC10`, `UC11`, Sequence thiết kế `SD-D02` (`2.7.2`), và toàn bộ **Mục `2.5` – Mô hình Miền (Domain Model)**.
- **Sơ đồ `.drawio`:** `04_Domain_Model.drawio`, trang 2 của `02_UseCase_PhanRa.drawio`, `SD_A03`, `SD_A10`, `SD_A11`, `SD_D02` trong `03_Sequence_Diagrams.drawio`.
- **Lớp mã nguồn `/src`:** `Book`, `BookCopy`, `Category`, `Author`, `Publisher`, `Shelf` (`CatalogEntities.php`), `CatalogService`, `CatalogController`.

#### 2. Tóm tắt luồng nghiệp vụ & tư duy OOD cốt lõi
- Phân biệt rõ hai khái niệm cốt tử của nghiệp vụ thư viện: **`Book` (Đầu sách biên mục)** mang ISBN, nhan đề, tác giả và **`BookCopy` (Bản sao vật lý)** mang mã vạch cá biệt `LP-2026-XXXXX` nằm trên kệ để cho mượn.
- Giữa `Book` và `BookCopy` là quan hệ **Hợp thành chặt (`Composition *--`)**, còn giữa `Shelf` (Tủ kệ) và `Book` là quan hệ **Kết tập lỏng (`Aggregation o--`)**.
- **Domain Model (Mục 2.5)** là mô hình khái niệm thuần OOA: tuyệt đối không có khóa ngoại (`author_id`), không có bảng trung gian (`favorites`), không có phương thức lập trình.

#### 3. Bộ 6 Câu hỏi – Đáp Phản biện OOAD dành cho Thành viên 2

**Câu 2.1: Tại sao trong Domain Model của em KHÔNG có các thuộc tính như `author_id`, `category_id`, `policy_id` và cũng KHÔNG có lớp `Favorites`?**
> **Trả lời:** Vì Domain Model thuộc giai đoạn **Phân tích Hướng Đối Tượng (OOA)** — mô tả các khái niệm thực tế của bài toán chứ chưa phải thiết kế bảng CSDL. Trong thế giới đối tượng, mối liên kết giữa `Book` và `Author` được biểu diễn bằng **đường Association** có nhãn *"sáng tác (`1 — 0..*`)"*, không phải bằng khóa ngoại số nguyên `author_id`. Tương tự, việc độc giả yêu thích nhiều đầu sách là mối quan hệ **Nhiều – Nhiều trực tiếp (`0..* — 0..*`)** giữa `Reader` và `Book` (chưa mang thuộc tính nghiệp vụ riêng); chỉ khi sang giai đoạn thiết kế CSDL quan hệ (ERD ở mục 2.6) ta mới tách quan hệ N–M này thành bảng trung gian `favorites`.

**Câu 2.2: Giải thích tại sao `Book *-- BookCopy` dùng hình thoi ĐẶC (Composition), còn `Shelf o-- Book` lại dùng hình thoi RỖNG (Aggregation)?**
> **Trả lời:**
> - **Composition (`Book 1 *-- 1..* BookCopy`):** Là quan hệ *Whole–Part* ràng buộc chặt vòng đời. Một bản sao mã vạch `LP-2026-00001` là bản in cụ thể của đúng một đầu sách `Book` duy nhất và không thể tồn tại có ý nghĩa nếu đầu sách đó bị xóa khỏi biên mục (ánh xạ xuống CSDL là `NOT NULL ON DELETE CASCADE`).
> - **Aggregation (`Shelf 0..1 o-- 0..* Book`):** Là quan hệ chứa đựng lỏng lẻo. Tủ kệ `A01` chứa các đầu sách, nhưng nếu thư viện tháo dỡ hoặc đổi lại sơ đồ kệ `Shelf`, các đầu sách `Book` vẫn tồn tại độc lập (ánh xạ xuống CSDL là `shelf_id NULL`).

**Câu 2.3: Làm thế nào em tìm ra được 17 lớp khái niệm trong Domain Model mà không bị sót hoặc thừa?**
> **Trả lời:** Em kết hợp 2 kỹ thuật chuẩn của Craig Larman: (1) **Phân tích cụm danh từ (Noun-Phrase Identification)** từ 15 bảng đặc tả Use Case, giữ lại các thực thể có trạng thái & chu kỳ sống riêng, loại bỏ các danh từ chỉ là thuộc tính đơn (như ISBN, số trang) hoặc giao diện kỹ thuật (như tệp CSV, modal QR); và (2) **Đối chiếu theo Danh mục phân loại khái niệm** (Vai trò con người, Chính sách quy tắc, Vật phẩm vật lý/Đặc tả, Giao dịch nghiệp vụ, Bút toán tài chính, Nhật ký).

**Câu 2.4: Tại sao phải tách riêng `Book` và `BookCopy` mà không gộp chung vào một lớp `Book` chỉ có thuộc tính `quantity` (số lượng)?**
> **Trả lời:** Nếu chỉ lưu một con số `quantity` như bán hàng tạp hóa, thư viện sẽ không thể biết cuốn sách nào đang nằm trong tay sinh viên nào, cuốn nào bị rách bìa đang bảo trì (`Maintenance`), hay cuốn nào đang được giữ 72h cho người đặt trước (`Reserved`). Tách `Book` (*Item Descriptor*) và `BookCopy` (*Physical Item* có mã vạch `LP-2026-XXXXX` và trạng thái riêng) là mẫu phân tích kinh điển (*Item–Description Pattern*) trong OOAD.

**Câu 2.5: Trong biểu đồ tuần tự thiết kế `SD-D02`, nguyên lý GRASP `Creator` được áp dụng ở đâu?**
> **Trả lời:** Nguyên lý **GRASP Creator** quy định lớp `B` nên chịu trách nhiệm khởi tạo lớp `A` nếu `B` hợp thành hoặc chứa `A`. Vì `Book` hợp thành (`*--`) danh sách `BookCopy`, trong `SD-D02`, `CatalogService` không tự ghép mảng bản sao bên ngoài mà gọi phương thức `book.addCopy(barcode, "Tốt")` để chính đối tượng `Book` khởi tạo `BookCopy` và tự cập nhật `recalculateStock()`.

**Câu 2.6: Tại sao trong `UC11`, khi xóa Thể loại hoặc Tủ kệ phải có bước `<<include>>` kiểm tra toàn vẹn tham chiếu?**
> **Trả lời:** Để bảo vệ tính toàn vẹn của đồ thị đối tượng: nếu xóa một `Category` đang phân loại hàng trăm đầu sách `Book`, các đầu sách đó sẽ mất thông tin phân loại bắt buộc (`1 — 0..*`). Do đó hệ thống kiểm tra ràng buộc trước khi xóa và hướng dẫn Thủ thư chuyển sách sang thể loại khác hoặc ẩn đầu sách thay vì xóa cứng.

---

## 👤 THÀNH VIÊN 3: NGÔ XUÂN TÙNG (`A49636`)
### Phụ trách: Phân hệ 3 (Lưu thông Mượn – Trả & Thẻ) · Thiết kế ERD 18 Bảng 3NF & Ánh xạ Domain → ERD (20%)

#### 1. Hồ sơ phụ trách cần mở khi bảo vệ
- **Mục báo cáo:** Phân rã PH3 (`2.3.2`), Đặc tả & Sequence phân tích `UC05`, `UC12`, `UC13`, Sequence thiết kế `SD-D03` (`2.7.3`), và toàn bộ **Mục `2.6` – Thiết kế CSDL (Quy tắc ánh xạ Domain Model → ERD, Biểu đồ ERD 18 bảng 3NF & Đặc tả bảng)**.
- **Sơ đồ `.drawio` & SQL:** `05_ERD.drawio`, trang 3 của `02_UseCase_PhanRa.drawio`, `SD_A05`, `SD_A12`, `SD_A13`, `SD_D03` trong `03_Sequence_Diagrams.drawio`, và tệp `database/LibraryPlus_OOAD_Schema.sql`.
- **Lớp mã nguồn `/src`:** `Loan`, `MemberPolicy`, `CirculationService`, `CirculationController`.

#### 2. Tóm tắt luồng nghiệp vụ & tư duy OOD cốt lõi
- Nghiệp vụ Mượn – Trả – Gia hạn không gán cứng con số "5 cuốn, 14 ngày" trong code mà đọc động từ đối tượng **`MemberPolicy`** gắn với `Reader` (`STUDENT`: 5 cuốn/14 ngày/2 lần gia hạn; `LECTURER`: 10 cuốn/30 ngày/3 lần gia hạn).
- Luồng trả sách `SD-D03` kết hợp đồng thời **3 đối tượng miền lớn** trong 1 Transaction ACID: đóng phiếu `Loan` → gọi đa hình `IFineCalculationStrategy` sinh `Fine` (nếu trễ/hỏng) → gọi `ReservationService` giữ bản sao 72h cho người đầu hàng đợi FIFO.
- Ánh xạ từ Domain Model (17 lớp khái niệm) sang **18 bảng vật lý chuẩn 3NF** theo 5 quy tắc ORM rõ ràng.

#### 3. Bộ 6 Câu hỏi – Đáp Phản biện OOAD dành cho Thành viên 3

**Câu 3.1: Cây kế thừa `BaseAccount <|-- Reader, StaffUser` được em ánh xạ xuống cơ sở dữ liệu ERD theo chiến lược nào? Tại sao không gộp chung vào 1 bảng `accounts` duy nhất?**
> **Trả lời:** Trong OOD có 3 chiến lược ánh xạ kế thừa xuống RDBMS (*Single Table*, *Class Table / Joined*, và *Concrete Table Inheritance*). Nhóm chọn **Concrete Table Inheritance** — tách thành 2 bảng vật lý độc lập `readers` và `users` — vì:
> 1. Tập thuộc tính chuyên biệt rất khác nhau (`readers` có `member_code`, `policy_id`, `card_expiry`, `birth_date`; còn `users` có `role`, `shift_name`, `last_login_at`) — nếu gộp Single Table sẽ sinh ra rất nhiều cột `NULL` dư thừa.
> 2. Mọi khóa ngoại lưu thông (`loans.reader_id`, `reservations.reader_id`, `fines.reader_id`) chỉ được phép trỏ tới **Độc giả** chứ không bao giờ trỏ nhầm sang Nhân viên; tách bảng giúp hệ quản trị CSDL cưỡng chế toàn vẹn khóa ngoại chính xác 100% mà không tốn phép `JOIN` với bảng cha.

**Câu 3.2: Tại sao trong Domain Model có 17 lớp khái niệm mà sang ERD ở mục 2.6 lại có 18 bảng vật lý?**
> **Trả lời:** Con số biến đổi hoàn toàn có quy tắc toán học:
> - `17` lớp khái niệm miền **trừ đi `1`** lớp trừu tượng `BaseAccount` (vì dùng Concrete Table Inheritance đẩy thuộc tính xuống `readers` và `users`) = còn `16` bảng thực thể.
> - **Cộng thêm `1`** bảng trung gian `favorites` được tách ra từ quan hệ Nhiều – Nhiều (`0..* — 0..*`) giữa `Reader` và `Book` = `17` bảng.
> - **Cộng thêm `1`** bảng cấu hình kỹ thuật hệ thống `settings` (`SystemSetting`) ở tầng thiết kế vật lý = **chính xác `18` bảng chuẩn hóa 3NF**.

**Câu 3.3: Quan hệ `1 — 0..1` giữa `Loan` (Phiếu mượn) và `Fine` (Khoản phạt) được đảm bảo ở mức CSDL như thế nào?**
> **Trả lời:** Trong bảng `fines`, cột khóa ngoại `loan_id INT NOT NULL` tham chiếu tới `loans(id)` được gắn thêm ràng buộc **`UNIQUE`**. Nhờ đó, một phiếu mượn trả đúng hạn có thể không có bản ghi phạt nào (`0`), nhưng nếu quá hạn thì chỉ phát sinh tối đa đúng `1` hồ sơ phạt duy nhất (`0..1`), không bao giờ bị tạo trùng 2 phiếu phạt cho cùng 1 lượt mượn.

**Câu 3.4: Theo nguyên lý GRASP `Information Expert`, tại sao logic kiểm tra điều kiện mượn sách lại đặt ở `Reader.canBorrow()` và logic gia hạn đặt ở `Loan.renew()` thay vì viết hết trong Controller?**
> **Trả lời:** Theo **Information Expert**, trách nhiệm phải được giao cho lớp nắm giữ trực tiếp dữ liệu cần thiết để ra quyết định. `Reader` nắm giữ `status`, `cardExpiry` và đối tượng `MemberPolicy` (`maxBooks`), nên `Reader.canBorrow()` là chuyên gia tự thẩm định khả năng mượn. Tương tự, `Loan` nắm giữ `status`, `dueDate` và `renewalCount`, nên `Loan.renew()` tự bảo vệ bất biến không cho gia hạn phiếu đã quá hạn hoặc vượt `maxRenewals`. Controller chỉ làm nhiệm vụ điều phối.

**Câu 3.5: Điều gì xảy ra nếu trong quá trình trả sách tại quầy (`UC13`), bước cập nhật phiếu `Loan` thành công nhưng bước tạo `Fine` hoặc đồng bộ tồn kho gặp lỗi?**
> **Trả lời:** Trong `CirculationService::returnAtCounter()`, toàn bộ chuỗi thao tác trên `Loan`, `Fine`, `ReservationService` và `BookRepository::syncStock()` được đặt trong khối `DatabaseConnection::beginTransaction() ... commit()`. Nếu bất kỳ bước nào ném ngoại lệ, khối `catch` lập tức gọi `rollBack()`, khôi phục nguyên trạng 100% dữ liệu để không bao giờ xảy ra lệch tồn kho.

**Câu 3.6: Lược đồ 18 bảng của nhóm đạt chuẩn 3NF (Third Normal Form) như thế nào?**
> **Trả lời:** Mọi bảng đều có khóa chính nguyên tử (đạt 1NF), mọi thuộc tính không khóa phụ thuộc đầy đủ vào toàn bộ khóa chính (đạt 2NF), và không có phụ thuộc bắc cầu giữa các thuộc tính không khóa (đạt 3NF — ví dụ thông tin `max_books`, `fine_per_day` được tách riêng sang `member_policies` thay vì lặp lại trong bảng `readers`; thông tin `floor_area` tách sang `shelves` thay vì lặp trong `books`).

---

## 👤 THÀNH VIÊN 4: TRƯƠNG GIA BẢO (`A49954`)
### Phụ trách: Phân hệ 4 (Đặt trước FIFO, Đánh giá & Chatbot AI) · Biểu đồ Trạng thái (State Diagrams – Mục 2.8) (20%)

#### 1. Hồ sơ phụ trách cần mở khi bảo vệ
- **Mục báo cáo:** Phân rã PH4 (`2.3.2`), Đặc tả & Sequence phân tích `UC04`, `UC07`, `UC08`, Sequence thiết kế `SD-D04` (`2.7.4`), và toàn bộ **Mục `2.8` – 4 Biểu đồ Trạng thái (`BookCopy`, `Loan`, `Reservation`, `Fine`)**.
- **Sơ đồ `.drawio`:** `06_State_Diagrams.drawio` (4 trang), trang 4 của `02_UseCase_PhanRa.drawio`, `SD_A04`, `SD_A07`, `SD_A08`, `SD_D04` trong `03_Sequence_Diagrams.drawio`.
- **Lớp mã nguồn `/src`:** `LibraryEnums.php`, `Reservation`, `Review`, `ReservationService`, `AiChatbotService`, `GeminiRagAdapter`.

#### 2. Tóm tắt luồng nghiệp vụ & tư duy OOD cốt lõi
- Cơ chế **Hàng đợi Đặt trước FIFO (`UC07` / `SD-D04`)**: Khi độc giả đặt giữ một đầu sách, nếu còn bản sao `Available` → khóa ngay bản sao đó sang `Reserved` và tạo `Reservation` ở trạng thái **`Ready` (giữ trong 72 giờ)**. Nếu tất cả bản sao đang được mượn → xếp vào hàng đợi ở trạng thái **`Waiting`** với `queuePosition = MAX + 1`.
- Khi một bản sao được trả tại quầy hoặc phiếu `Ready` trước đó hết hạn 72 giờ (`Expired`) / bị hủy (`Cancelled`), hệ thống tự động gọi `allocateCopyToNextFifoOrRelease()` để trao bản sao cho người có `queuePosition` nhỏ nhất đang `Waiting`.
- **4 Biểu đồ Trạng thái (State Machine Diagrams)** mô tả chính xác mọi chuyển tiếp theo cú pháp UML 2.5: `event [guard] / action`.

#### 3. Bộ 6 Câu hỏi – Đáp Phản biện OOAD dành cho Thành viên 4

**Câu 4.1: Giải thích ý nghĩa cú pháp `event [guard] / action` trên Biểu đồ Trạng thái của em bằng một ví dụ thực tế trong LibraryPlus?**
> **Trả lời:** Trong UML 2.5 State Machine:
> - `event` là sự kiện/thông điệp kích hoạt;
> - `[guard]` là điều kiện chốt kiểu Boolean — chỉ khi `true` thì chuyển trạng thái mới được phép xảy ra;
> - `/ action` là hành động nguyên tử thực thi ngay khi chuyển tiếp.
> Ví dụ trên đối tượng `Loan`: chuyển tiếp tự thân tại trạng thái `Borrowed` có nhãn `renew() [renewalCount < maxRenewals && nợ phạt == 0] / dueDate += maxDays; renewalCount++`. Nếu điều kiện chốt `[guard]` sai (đã hết lượt gia hạn hoặc đang nợ phạt), đối tượng từ chối sự kiện `renew()`.

**Câu 4.2: Tại sao nhóm chọn vẽ State Diagram cho 4 lớp `BookCopy`, `Loan`, `Reservation`, `Fine` mà không vẽ cho `Author` hay `Category`?**
> **Trả lời:** Trong OOAD, ta chỉ vẽ Biểu đồ Trạng thái cho các lớp có **hành vi phụ thuộc mạnh vào vòng đời trạng thái phức tạp** (State-rich objects). Các lớp danh mục tĩnh như `Author`, `Category`, `Publisher` chỉ có thao tác CRUD đơn giản, không có máy trạng thái rẽ nhánh. Ngược lại, `BookCopy` (5 trạng thái), `Loan` (4 trạng thái + vòng lặp gia hạn), `Reservation` (5 trạng thái FIFO/72h) và `Fine` (4 trạng thái công nợ) là trái tim kiểm soát tính đúng đắn của toàn bộ nghiệp vụ lưu thông.

**Câu 4.3: Chuyện gì xảy ra với bản sao sách (`BookCopy`) nếu người đặt trước đã được chuyển sang trạng thái `Ready` nhưng sau 72 giờ không đến thư viện nhận sách?**
> **Trả lời:** Khi quá mốc `expireAt` (+72 giờ), phương thức `checkAndMarkExpired()` chuyển phiếu `Reservation` đó từ `Ready` sang trạng thái kết thúc **`Expired`**. Ngay lập tức, hành động hệ quả gọi `allocateCopyToNextFifoOrRelease(bookId, copyId)`: nếu trong hàng đợi vẫn còn độc giả khác đang `Waiting`, bản sao giữ nguyên trạng thái `Reserved` nhưng được gán sang cho người kế tiếp đầu hàng đợi thêm 72 giờ mới; nếu hàng đợi trống, bản sao mới quay về `Available` và cộng lại `availableCopies` trên Catalog.

**Câu 4.4: Tại sao Chatbot Gemini AI (`UC04`) được thiết kế thông qua giao diện `IAiAssistantProvider` và lớp `GeminiRagAdapter`?**
> **Trả lời:** Đó là việc áp dụng **Adapter Pattern** kết hợp nguyên lý **GRASP Protected Variations**. API AI bên ngoài thay đổi phiên bản model rất nhanh hoặc có thể bị nghẽn mạng (HTTP 429/503). Nhờ bọc trong `GeminiRagAdapter`, `AiChatbotService` chỉ gọi một hàm duy nhất `generateAnswer(question, ragContext)`. Bên trong Adapter tự xử lý chuyển model dự phòng và rơi về chế độ trả lời SQL cục bộ khi đứt mạng mà không ảnh hưởng gì tới tầng nghiệp vụ.

**Câu 4.5: Làm thế nào đảm bảo các tên trạng thái giữa State Diagram, Class Detail và CSDL không bị lệch nhau?**
> **Trả lời:** Nhóm định nghĩa tập trung toàn bộ trạng thái trong `src/Domain/Enums/LibraryEnums.php` (`CopyStatus`, `LoanStatus`, `ReservationStatus`, `FineStatus`) với các giá trị chuỗi khớp 1-1 với các ô trạng thái trên `06_State_Diagrams.drawio` và khớp 100% với ràng buộc `CHECK (status IN (...))` trong kịch bản SQL 18 bảng.

**Câu 4.6: Tại sao đánh giá sách (`Review`) của độc giả không hiển thị ngay khi gửi mà phải qua trạng thái `Pending`?**
> **Trả lời:** Theo luật nghiệp vụ `BR-16`, môi trường học thuật đại học cần kiểm soát nội dung bình luận văn minh và chống spam. Do đó thực thể `Review` khởi tạo ở trạng thái `Pending`, chỉ khi Thủ thư gọi hành vi `review.approve()` (`UC14`) chuyển trạng thái sang `Approved` thì `CatalogService` mới nạp lên trang chi tiết sách.

---

## 👤 THÀNH VIÊN 5: NGUYỄN BẢO TRỌNG NGHĨA (`A49994`)
### Phụ trách: Phân hệ 5 (VietQR, Tiền phạt & Quản trị) · Class Detail (Mục 2.9) · SOLID / Patterns & Thực nghiệm (20%)

#### 1. Hồ sơ phụ trách cần mở khi bảo vệ
- **Mục báo cáo:** Phân rã PH5 (`2.3.2`), Đặc tả & Sequence phân tích `UC06`, `UC14`, `UC15`, Sequence thiết kế `SD-D05` (`2.7.5`), toàn bộ **Mục `2.9` – Biểu đồ Lớp Chi tiết (Class Detail) & Phân tích OOP/SOLID/GRASP/Design Patterns**, Chương 3 (Thực nghiệm), Chương 4 (Kết luận) & Phụ lục.
- **Sơ đồ `.drawio`:** `07_Class_Detail.drawio` (2 trang), trang 5 của `02_UseCase_PhanRa.drawio`, `SD_A06`, `SD_A14`, `SD_A15`, `SD_D05` trong `03_Sequence_Diagrams.drawio`.
- **Lớp mã nguồn `/src`:** `Fine`, `FineTransaction`, `QrPaymentOrder`, `IFineCalculationStrategy`, `FineStrategies.php`, `IPaymentGateway`, `MbBankVietQrAdapter`, `DatabaseConnection`, `CodeGeneratorFactory`, `PaymentService`.

#### 2. Tóm tắt luồng nghiệp vụ & tư duy OOD cốt lõi
- Thiết kế lớp `Fine` hợp thành (`Composition *--`) danh sách `FineTransaction`, đóng gói chặt thuộc tính số tiền để đảm bảo bất biến `paidAmount + waivedAmount <= amount`.
- Thiết kế luồng thanh toán tự động VietQR MBBank (`SD-D05`) với mã lệnh `LPQRxxxxxx` (TTL 15 phút), đối soát qua `IPaymentGateway` (`MbBankVietQrAdapter`) mỗi 4 giây, và chốt chặn **tính lũy đẳng (Idempotency)** bằng `existsByBankTranId(bankTranId)` kèm Unique Filtered Index dưới CSDL.
- Làm chủ toàn bộ **4 tính chất OOP, 5 nguyên lý SOLID, GRASP và 5 Design Patterns** trên Biểu đồ Lớp Chi tiết.

#### 3. Bộ 6 Câu hỏi – Đáp Phản biện OOAD dành cho Thành viên 5

**Câu 5.1: Hãy giải thích cách nhóm áp dụng `Strategy Pattern` trong Biểu đồ Lớp Chi tiết? Nó thỏa mãn nguyên lý nào trong SOLID?**
> **Trả lời:** Trong nghiệp vụ thư viện, cách tính tiền phạt thay đổi theo nhiều yếu tố: Sinh viên tính phạt ngay khi quá hạn (`StandardOverdueFineStrategy`), Giảng viên có ngày ân hạn nghiên cứu (`LecturerGraceFineStrategy`), còn sách bị rách/mất phải cộng thêm phụ phí đền bù (`DamagedOrLostFineStrategy`). Nhóm trích xuất giao diện `IFineCalculationStrategy` với phương thức `+calculateFine(lateDays, policy, returnCondition): float`. Lớp `CirculationService` chỉ giữ tham chiếu tới `IFineCalculationStrategy` mà không chứa câu lệnh `if/switch` theo loại thẻ. Thiết kế này thỏa mãn hoàn hảo **Open/Closed Principle (OCP)** và **Dependency Inversion Principle (DIP)**: khi nhà trường thêm quy tắc tính phạt mới, ta chỉ cần viết thêm một lớp Strategy mới mà không chạm vào mã nguồn của `CirculationService`.

**Câu 5.2: Trong luồng thanh toán VietQR tự động (`SD-D05`), "Tính lũy đẳng (Idempotency)" là gì và nhóm thiết kế các lớp thế nào để chống lỗi gạch nợ 2 lần?**
> **Trả lời:** Do trình duyệt chạy vòng lặp AJAX polling mỗi 4 giây (`loop`), rất dễ xảy ra tình huống 2 request kiểm tra trạng thái bay lên máy chủ gần như đồng thời đúng lúc khách vừa chuyển khoản xong. Nếu không có cơ chế lũy đẳng, hệ thống có thể ghi nhận thanh toán lặp 2 lần. Nhóm bảo vệ ở **2 lớp**:
> 1. **Ở tầng Application/Repository:** Trước khi gạch nợ, `PaymentService` gọi `qrOrderRepo.existsByBankTranId(bankTranId)`. Nếu mã giao dịch ngân hàng này đã được xử lý, hàm trả về `{status: "paid", idempotent: true}` ngay lập tức.
> 2. **Ở tầng CSDL & Transaction:** Quá trình `order.markPaid()` + `fine.applyPayment()` + `saveTransaction()` nằm trong cùng 1 Transaction ACID và cột `qr_payment_orders.bank_tran_id` có `UNIQUE INDEX`, chặn tuyệt đối mọi xung đột ghi đồng thời (Race Condition).

**Câu 5.3: Phân biệt mối quan hệ `Association (-->)` và `Dependency (..>)` trên Biểu đồ Lớp Thiết kế Chi tiết của em?**
> **Trả lời:**
> - **Association (`-->`, nét liền):** Thể hiện liên kết cấu trúc bền vững qua thuộc tính thành viên của lớp (*field/property*). Ví dụ `PaymentService` có thuộc tính `- paymentGateway: IPaymentGateway` được truyền qua Constructor, nên vẽ nét liền `-->`.
> - **Dependency (`..>`, nét đứt):** Thể hiện sự phụ thuộc tạm thời trong phạm vi thân một phương thức (nhận làm tham số, tạo biến cục bộ hoặc gọi hàm tĩnh). Ví dụ `PaymentService` gọi hàm tĩnh `CodeGeneratorFactory::generateQrOrderCode()` bên trong hàm `createQrOrder()` mà không lưu Factory làm thuộc tính, nên vẽ nét đứt `..>`.

**Câu 5.4: Tại sao `DatabaseConnection` dùng `Singleton Pattern` còn `CodeGeneratorFactory` dùng `Factory Pattern`?**
> **Trả lời:**
> - `DatabaseConnection` dùng **Singleton** (`private __construct`, `public static getInstance()`) để đảm bảo trong suốt một vòng đời xử lý request, mọi Repository (`LoanRepository`, `FineRepository`, `BookRepository`, `ReservationRepository`) đều dùng chung **đúng một đối tượng PDO duy nhất** — điều kiện tiên quyết để `beginTransaction()` và `commit()` bao trùm được nhiều Repository cùng lúc.
> - `CodeGeneratorFactory` dùng **Factory Method** để gom toàn bộ quy tắc sinh chuỗi định danh nghiệp vụ (`DGxxxxx`, `LP-2026-XXXXX`, `PM-2026-XXXX`, `LPQRxxxxxx`) về một nơi duy nhất (thỏa mãn **Single Responsibility Principle – SRP**).

**Câu 5.5: Tính Đóng gói (Encapsulation) bảo vệ an toàn tài chính trên lớp `Fine` như thế nào?**
> **Trả lời:** Toàn bộ các trường `-amount`, `-paidAmount`, `-waivedAmount`, `-status` của lớp `Fine` đều là `private`, và phương thức `-recalculateStatus()` cũng là `private`. Bên ngoài chỉ có thể tương tác qua `+applyPayment(...)` hoặc `+applyWaiver(...)`. Bên trong 2 hàm này luôn tính `min($amount, $this->getRemainingBalance())`, tự tạo bút toán thành phần `FineTransaction` và tự gọi `recalculateStatus()`. Nhờ vậy không một đoạn mã nào bên ngoài có thể làm sai lệch số dư hay quên ghi sổ cái giao dịch.

**Câu 5.6: Trong `UC15` (Xuất báo cáo CSV), lỗ hổng `CSV Formula Injection` là gì và lớp `AdminReportService` xử lý nó ra sao?**
> **Trả lời:** Nếu một độc giả cố tình đặt tên hoặc viết ghi chú bắt đầu bằng các ký tự kích hoạt công thức như `=`, `+`, `-`, `@` (ví dụ `=cmd|' /C calc'!A0`), khi Quản trị viên xuất báo cáo CSV và mở trên Microsoft Excel, Excel có thể thực thi lệnh độc hại. Phương thức `AdminReportService::sanitizeCsvCell()` kiểm tra ký tự đầu tiên của mọi ô dữ liệu và tự động tiền tố dấu nháy đơn `'` để vô hiệu hóa công thức, đồng thời xuất kèm mã `UTF-8 BOM` giúp hiển thị tiếng Việt có dấu chuẩn xác 100% trên Excel.

---

## 🏆 5 CÂU HỎI TỔNG HỢP "ĂN ĐIỂM TUYỆT ĐỐI" KHI HỘI ĐỒNG HỎI CẢ NHÓM

1. **Hỏi: Điểm nâng cấp lớn nhất của bản báo cáo OOAD này so với cách làm hướng thủ tục / môn CNPM là gì?**
   - **Đáp:** Tách bạch hoàn toàn giai đoạn Phân tích khái niệm (**OOA**: Use Case phân rã `<<include>>/<<extend>>`, Sequence phân tích 1-1, Domain Model thuần khái niệm không FK/join table) và giai đoạn Thiết kế kỹ thuật (**OOD**: quy tắc ánh xạ sang ERD 3NF, Sequence thiết kế theo kiến trúc `Controller–Service–Repository–Entity`, 4 State Machine Diagrams, và Design Class Diagram áp dụng trọn vẹn 4 tính chất OOP, SOLID, GRASP và 5 Design Patterns).
2. **Hỏi: Nếu ngày mai trường yêu cầu tích hợp thêm cổng thanh toán VNPay bên cạnh VietQR MBBank, bản thiết kế của nhóm phải sửa bao nhiêu lớp?**
   - **Đáp:** **Không phải sửa bất kỳ dòng mã nào** trong `PaymentController` hay `PaymentService`! Nhóm chỉ cần viết thêm 1 lớp mới `VnPayGatewayAdapter implements IPaymentGateway` và tiêm (inject) vào `PaymentService` — minh chứng trực tiếp cho nguyên lý **Open/Closed (OCP)** và **Adapter Pattern**.
3. **Hỏi: Nếu trường bổ sung thêm quản lý Sách điện tử (eBook) và Luận văn số thì mở rộng thiết kế lớp thế nào?**
   - **Đáp:** Ta khái quát hóa lớp trừu tượng `LibraryItem` làm lớp cha cho `PhysicalBook` (hợp thành `BookCopy` vật lý) và `DigitalDocument` (chứa URL lưu trữ số, giấy phép truy cập DRM), tận dụng đa hình trong `CatalogService` mà giữ nguyên cấu trúc tìm kiếm và đánh giá.
4. **Hỏi: Đâu là đối tượng phức tạp nhất trong hệ thống LibraryPlus?**
   - **Đáp:** Cụm cộng tác giữa `Loan` – `BookCopy` – `Reservation` – `Fine` trong ca trả sách tại quầy (`SD-D03`), nơi một sự kiện vật lý duy nhất kích hoạt đồng thời biến đổi trạng thái của 4 máy trạng thái (State Machines) dưới sự bảo vệ của Transaction ACID và đa hình `IFineCalculationStrategy`.
5. **Hỏi: Làm sao hội đồng kiểm chứng được sơ đồ trong báo cáo khớp với CSDL và code?**
   - **Đáp:** Nhóm đã xây dựng Ma trận truy vết ở mục `2.2.3`, đồng bộ 100% tên lớp, tên Enum trạng thái và chữ ký phương thức giữa `03_Sequence_Diagrams.drawio`, `06_State_Diagrams.drawio`, `07_Class_Detail.drawio`, kịch bản `database/LibraryPlus_OOAD_Schema.sql` (18 bảng) và khung mã nguồn OOP tại thư mục `src/`.
