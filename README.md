<div align="center">
  <h1>Retail Distribution Management System (Retail-DMS)</h1>
  <p><b>BA/Implementation Portfolio Project</b></p>
  <p><i>Hệ thống quản lý phân phối bán lẻ: Sales tạo đơn → Manager duyệt → Warehouse xuất hàng → cập nhật tồn kho/doanh thu</i></p>

  <p>
    <img src="https://img.shields.io/badge/Role-Business_Analyst-blue?style=for-the-badge" alt="Role">
    <img src="https://img.shields.io/badge/PHP-Native-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
    <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
    <img src="https://img.shields.io/badge/Docker-Ready-2496ED?style=for-the-badge&logo=docker&logoColor=white" alt="Docker">
  </p>
</div>

---

## 1. Project Overview

**Retail-DMS** là một web application mô phỏng hệ thống quản lý phân phối bán lẻ. Project được xây dựng theo hướng **Business Analyst / Implementation Intern portfolio**, không chỉ có prototype chạy được mà còn có bộ tài liệu phân tích nghiệp vụ đi kèm.

Project phù hợp để ứng tuyển các vị trí:

- Business Analyst Intern
- IT Business Analyst Intern
- Implementation Intern
- Product/Project Support Intern
- Tester Intern có thiên hướng phân tích nghiệp vụ/UAT

---

## 2. Business Problem

Trong nhiều doanh nghiệp bán lẻ nhỏ/vừa, quy trình quản lý đơn hàng và tồn kho còn phụ thuộc vào Excel hoặc ghi nhận thủ công, dẫn đến các vấn đề:

- Dữ liệu tồn kho không đồng bộ giữa Sales, Manager và Warehouse.
- Sales có thể tạo đơn vượt quá tồn kho thực tế.
- Manager khó kiểm soát trạng thái đơn hàng.
- Warehouse không biết đơn nào đã được duyệt để xuất hàng.
- Báo cáo doanh thu phải tổng hợp thủ công, dễ sai lệch.

**Retail-DMS** giải quyết bài toán này bằng một workflow khép kín có phân quyền và kiểm soát tồn kho theo trạng thái đơn hàng.

---

## 3. Main Actors

| Role | Trách nhiệm chính | Quyền hạn nổi bật |
|---|---|---|
| **Admin** | Quản trị hệ thống | Quản lý dữ liệu, sản phẩm, khách hàng, import dữ liệu, xem toàn bộ báo cáo. |
| **Manager** | Quản lý kinh doanh | Xem dashboard, duyệt/từ chối/hủy đơn hàng, theo dõi báo cáo. |
| **Sales** | Nhân viên bán hàng | Quản lý khách hàng, kiểm tra tồn kho, tạo đơn hàng mới. |
| **Warehouse** | Nhân viên kho | Xem đơn đã được duyệt và xác nhận xuất hàng. |

---

## 4. Core Business Flow

```mermaid
flowchart LR
    A[Sales tạo đơn hàng] --> B[Trạng thái: Pending]
    B --> C{Manager xét duyệt}
    C -->|Approve| D[Trạng thái: Approved]
    C -->|Reject| E[Trạng thái: Cancelled]
    D --> F[Hệ thống trừ tồn kho để giữ hàng]
    F --> G[Warehouse xuất hàng]
    G --> H[Trạng thái: Delivered]
    H --> I[Cập nhật báo cáo doanh thu]
```

**Business rules chính:**

- Khi Sales tạo đơn: hệ thống kiểm tra tồn kho nhưng chưa trừ kho.
- Khi Manager duyệt đơn: hệ thống chuyển đơn sang `approved` và trừ tồn kho.
- Khi Warehouse xuất hàng: hệ thống chuyển đơn sang `delivered`.
- Nếu đơn `approved` bị hủy: hệ thống hoàn lại tồn kho.
- Chỉ đơn `delivered` được tính vào doanh thu.

---

## 5. Main Features

- **Authentication & Role-based Access Control:** Đăng nhập và hiển thị chức năng theo vai trò.
- **Product Management:** Quản lý sản phẩm, giá bán và tồn kho.
- **Customer Management:** Quản lý khách hàng/đại lý.
- **Order Processing:** Tạo đơn, duyệt đơn, hủy đơn, xuất hàng.
- **Inventory Control:** Kiểm tra tồn kho, trừ kho khi duyệt, hoàn kho khi hủy.
- **Dashboard & Reports:** Theo dõi doanh thu, đơn hàng, tồn kho và sản phẩm sắp hết hàng.
- **Data Import:** Import dữ liệu sản phẩm từ file CSV.

---

## 6. Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, JavaScript |
| Backend | Native PHP |
| Database | MySQL 8.0 |
| Deployment | Docker, Docker Compose |
| BA Tools/Artifacts | BRD, SRS, User Story, Use Case, Business Flow, ERD, UAT, Wireframe |

---

## 7. How to Run with Docker

### Prerequisites

- Docker Desktop đã được cài và đang chạy.
- Đảm bảo các biến môi trường `MYSQL_HOST`, `MYSQL_USER`, `MYSQL_PASSWORD`, `MYSQL_DATABASE` được thiết lập (Docker Compose sẽ thiết lập mặc định).
- Port `8080` chưa bị ứng dụng khác sử dụng.
- MySQL được map tới port `3307`; đảm bảo cổng này không bị chiếm dụng.

### Run project

```bash
docker-compose up -d
```

Sau đó mở trình duyệt:

```text
http://localhost:8080
```

### Stop project

```bash
docker-compose down
```

### Sample CSV

Bạn có thể dùng file mẫu `sample_data/products_template.csv` để thử chức năng Import Data.

### Reset database nếu cần

```bash
docker-compose down -v
docker-compose up -d
```

> Lưu ý: MySQL được map ra port `3307` để tránh trùng với MySQL local trên máy.

---

## 8. Demo Accounts

| Role | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `123456` |
| Manager | `manager@gmail.com` | `123456` |
| Sales | `sales@gmail.com` | `123456` |
| Warehouse | `warehouse@gmail.com` | `123456` |

---

## 9. Screenshots

### Login
![Login](screenshots/login.png)

### Dashboard
![Dashboard](screenshots/dashboard.png)

### Products
![Products](screenshots/products.png)

### Customers
![Customers](screenshots/customers.png)

### Create Order
![Create Order](screenshots/create_order.png)

### Orders
![Orders](screenshots/orders.png)

### Reports
![Reports](screenshots/reports.png)

### Import Data
![Import](screenshots/import.png)

---

## 10. BA Documents

Bộ tài liệu BA nằm trong thư mục `docs/`:

| Document | Description |
|---|---|
| [BA Portfolio Index](docs/BA_Portfolio_Index.md) | Trang mục lục giúp nhà tuyển dụng xem nhanh toàn bộ tài liệu BA. |
| [BRD - Business Requirements Document](docs/BRD.md) | Mô tả bài toán nghiệp vụ, mục tiêu, phạm vi và quy trình đề xuất. |
| [SRS - Software Requirements Specification](docs/SRS.md) | Đặc tả yêu cầu phần mềm, chức năng, phi chức năng và phân quyền. |
| [User Stories & Acceptance Criteria](docs/User_Stories.md) | Các user story theo vai trò và tiêu chí chấp nhận. |
| [Use Case Document](docs/Use_Case_Document.md) | Use case, actor, luồng chính, ngoại lệ. |
| [Business Flow](docs/Business_Flow.md) | Workflow nghiệp vụ cốt lõi bằng Mermaid. |
| [Wireframe / Screen Specification](docs/Wireframe.md) | Mô tả wireframe low-fidelity cho các màn hình chính. |
| [ERD](docs/ERD.md) | Sơ đồ dữ liệu và mô tả bảng. |
| [Functional Specification](docs/Functional_Specification.md) | Đặc tả chức năng chi tiết theo mã chức năng. |
| [UAT Test Cases](docs/UAT_Test_Cases.md) | Kịch bản kiểm thử nghiệm thu theo nghiệp vụ. |
| [Implementation Plan](docs/Implementation_Plan.md) | Kế hoạch triển khai hệ thống. |
| [User Guide](docs/User_Guide.md) | Hướng dẫn sử dụng hệ thống theo vai trò. |
| [CV Project Summary](docs/CV_Project_Summary.md) | Nội dung có thể copy vào CV. |
| [JD Mapping](docs/JD_Mapping.md) | Mapping project với JD BA/Implementation Intern. |

---

## 11. Suggested CV Description

**Retail Distribution Management System (Retail-DMS) - BA/Implementation Project**  
*PHP, MySQL, Docker, BRD, SRS, User Story, Use Case, Business Flow, ERD, UAT, Wireframe*

- Phân tích bài toán quản lý phân phối bán lẻ gồm sản phẩm, khách hàng, đơn hàng, tồn kho và báo cáo doanh thu.
- Xây dựng bộ tài liệu BA gồm BRD, SRS, User Stories, Use Case Document, Business Flow, ERD, Wireframe và UAT Test Cases.
- Thiết kế quy trình Sales tạo đơn → Manager duyệt/từ chối → Warehouse xuất hàng → hệ thống cập nhật tồn kho và doanh thu.
- Xây dựng ma trận phân quyền cho 4 vai trò: Admin, Manager, Sales và Warehouse.
- Phát triển prototype web bằng PHP + MySQL, đóng gói Docker để dễ chạy demo và kiểm thử nghiệp vụ.

---

## 12. Interview Pitch

> Em xây dựng project Retail-DMS theo hướng BA/Implementation. Trong project này, em phân tích bài toán quản lý phân phối bán lẻ, viết BRD, SRS, User Story, Use Case, Business Flow, ERD, Wireframe và UAT Test Cases. Em cũng xây dựng prototype bằng PHP, MySQL và Docker để minh họa cách yêu cầu nghiệp vụ được chuyển thành chức năng phần mềm. Luồng chính của hệ thống là Sales tạo đơn, Manager duyệt, Warehouse xuất hàng, sau đó hệ thống cập nhật tồn kho và doanh thu.

---

## 13. Notes for Production Improvement

Đây là project portfolio/demo. Nếu triển khai production, có thể cải tiến thêm:

- Thay MD5 bằng `password_hash()` và `password_verify()`.
- Bổ sung CSRF token cho form POST.
- Chuẩn hóa toàn bộ SQL bằng prepared statements.
- Thêm audit log cho các thao tác duyệt/hủy/xuất hàng.
- Thêm phân quyền chi tiết theo chi nhánh/kho.
- Thêm export Excel/PDF cho báo cáo.
