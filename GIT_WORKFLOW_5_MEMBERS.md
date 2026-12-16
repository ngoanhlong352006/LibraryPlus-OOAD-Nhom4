# 🌿 Quy trình Làm việc với Git & Phân nhánh cho 5 Thành viên (Nhóm 4 - OOAD)

Tài liệu này hướng dẫn 5 thành viên Nhóm 4 thiết lập kho lưu trữ GitHub **độc lập hoàn toàn với môn CNPM**, tạo nhánh riêng (`branch`) và đẩy commit đúng phần việc được phân công để lịch sử đóng góp (*Contributors / Insights → Network*) trên GitHub minh bạch, chuyên nghiệp khi bảo vệ đồ án OOAD.

---

## 1. Cấu trúc Nhánh (Branching Strategy)

- `main`: Nhánh chính ổn định dùng để nộp bài cho giảng viên (chứa toàn bộ sản phẩm tích hợp).
- `develop`: Nhánh tích hợp trung gian để nhóm trưởng rà soát tính nhất quán (*Traceability*) trước khi gộp vào `main`.
- **5 Nhánh tính năng/mô hình hóa theo từng thành viên:**
  1. `member1-auth-usecase` — **Ngô Anh Long (`A49591`)**: Khởi tạo repo, Use Case Tổng quát, Phân hệ 1 (`UC01`, `UC02`, `UC09`), Ma trận truy vết.
  2. `member2-catalog-domain` — **Chu Thiên Việt (`A49763`)**: Phân hệ 2 (`UC03`, `UC10`, `UC11`), Domain Model (`04_Domain_Model.drawio`) & lớp miền Catalog.
  3. `member3-circulation-erd` — **Ngô Xuân Tùng (`A49636`)**: Phân hệ 3 (`UC05`, `UC12`, `UC13`), ERD 18 bảng (`05_ERD.drawio`) & script SQL (`database/LibraryPlus_OOAD_Schema.sql`).
  4. `member4-reservation-state` — **Trương Gia Bảo (`A49954`)**: Phân hệ 4 (`UC04`, `UC07`, `UC08`), 4 Biểu đồ Trạng thái (`06_State_Diagrams.drawio`) & `ReservationService`.
  5. `member5-payment-classdetail` — **Nguyễn Bảo Trọng Nghĩa (`A49994`)**: Phân hệ 5 (`UC06`, `UC14`, `UC15`), Design Class Diagram (`07_Class_Detail.drawio`), Strategy/Adapter Patterns & báo cáo tổng hợp.

---

## 2. Bước 1: Nhóm trưởng Khởi tạo Repo GitHub mới (Tách biệt với CNPM)

1. Nhóm trưởng đăng nhập GitHub, nhấn **New repository**:
   - **Repository name:** `LibraryPlus-OOAD-Nhom4`
   - **Description:** `Đồ án Phân tích và Thiết kế Hướng Đối Tượng (OOAD/OOD) - Hệ thống Quản lý Thư viện Đại học Thông minh LibraryPlus (Nhóm 4)`
   - **Visibility:** Public (hoặc Private kèm mời email giảng viên & 4 thành viên vào **Settings → Collaborators**).
   - *Không* tích chọn "Add a README file" (vì thư mục này đã có sẵn `README.md` và `.gitignore`).
2. Mở Terminal / PowerShell tại thư mục `LibraryPlus-OOAD-Nhom4` và chạy:

```bash
git init
git branch -M main
git add README.md .gitignore GIT_WORKFLOW_5_MEMBERS.md
git commit -m "chore(init): initialize LibraryPlus OOAD repository structure"
git remote add origin https://github.com/<tai-khoan-nhom-truong>/LibraryPlus-OOAD-Nhom4.git
git push -u origin main

# Tạo nhánh tích hợp develop
git checkout -b develop
git push -u origin develop
```

---

## 3. Bước 2: Quy trình Commit & Tạo Pull Request cho Từng Thành viên

Mỗi thành viên clone kho lưu trữ về máy cá nhân, tạo đúng nhánh của mình từ `develop`, đưa các tệp mình phụ trách lên và tạo **Pull Request (PR)**:

### Thành viên 1 — Ngô Anh Long (`member1-auth-usecase`)
```bash
git checkout develop
git pull origin develop
git checkout -b member1-auth-usecase

git add diagrams/01_UseCase_TongQuat.drawio src/Domain/Entities/AccountEntities.php
git commit -m "feat(ooad-auth): add overall use case diagram, UC01/UC02/UC09 specs and BaseAccount hierarchy"
git push -u origin member1-auth-usecase
```

### Thành viên 2 — Chu Thiên Việt (`member2-catalog-domain`)
```bash
git clone https://github.com/<tai-khoan-nhom-truong>/LibraryPlus-OOAD-Nhom4.git
cd LibraryPlus-OOAD-Nhom4
git checkout -b member2-catalog-domain origin/develop

git add diagrams/04_Domain_Model.drawio src/Domain/Entities/CatalogEntities.php
git commit -m "feat(ooad-domain): add conceptual Domain Model and Catalog entity composition (Book-BookCopy)"
git push -u origin member2-catalog-domain
```

### Thành viên 3 — Ngô Xuân Tùng (`member3-circulation-erd`)
```bash
git clone https://github.com/<tai-khoan-nhom-truong>/LibraryPlus-OOAD-Nhom4.git
cd LibraryPlus-OOAD-Nhom4
git checkout -b member3-circulation-erd origin/develop

git add diagrams/05_ERD.drawio database/LibraryPlus_OOAD_Schema.sql
git commit -m "feat(ooad-erd): design 18-table 3NF ERD, Domain-to-ERD mapping and T-SQL schema"
git push -u origin member3-circulation-erd
```

### Thành viên 4 — Trương Gia Bảo (`member4-reservation-state`)
```bash
git clone https://github.com/<tai-khoan-nhom-truong>/LibraryPlus-OOAD-Nhom4.git
cd LibraryPlus-OOAD-Nhom4
git checkout -b member4-reservation-state origin/develop

git add diagrams/06_State_Diagrams.drawio diagrams/02_UseCase_PhanRa.drawio src/Domain/Enums/LibraryEnums.php
git commit -m "feat(ooad-state): model UML 2.5 state diagrams for BookCopy, Loan, Reservation and Fine"
git push -u origin member4-reservation-state
```

### Thành viên 5 — Nguyễn Bảo Trọng Nghĩa (`member5-payment-classdetail`)
```bash
git clone https://github.com/<tai-khoan-nhom-truong>/LibraryPlus-OOAD-Nhom4.git
cd LibraryPlus-OOAD-Nhom4
git checkout -b member5-payment-classdetail origin/develop

git add diagrams/07_Class_Detail.drawio diagrams/03_Sequence_Diagrams.drawio src/ report/ mockups/
git commit -m "feat(ooad-design): add Design Class Diagram, BCE Sequence Diagrams, Strategy/Adapter patterns and final report"
git push -u origin member5-payment-classdetail
```

---

## 4. Bước 3: Quy ước Đặt tên Commit (Conventional Commits) & Gộp nhánh

- Sử dụng tiền tố rõ ràng để lịch sử Git chuẩn kỹ thuật phần mềm:
  - `feat(ooad-...):` Thêm sơ đồ UML, đặc tả Use Case hoặc khung lớp OOP mới.
  - `docs(report):` Cập nhật báo cáo Word hoặc tài liệu ôn tập bảo vệ.
  - `fix(traceability):` Đồng bộ tên phương thức/trạng thái giữa Sequence Diagram và Class Detail.
- Sau khi 5 thành viên tạo **5 Pull Request** vào `develop`, nhóm trưởng kiểm tra chéo và nhấn **Merge pull request** (chọn *Create a merge commit* thay vì *Squash* để giữ nguyên tên tác giả từng commit), sau đó merge `develop` → `main` và gắn thẻ phát hành `v1.0-ooad-final`.
