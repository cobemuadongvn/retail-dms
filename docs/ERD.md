# Entity Relationship Diagram (ERD)

Tài liệu này mô tả cấu trúc cơ sở dữ liệu (Database Schema) của hệ thống Retail-DMS, bao gồm các bảng dữ liệu chính, các trường thông tin (fields) và mối quan hệ giữa các bảng. Sơ đồ và mô tả dưới đây phục vụ cho quá trình phân tích dữ liệu, tích hợp hệ thống (Implementation).

## Sơ đồ ERD

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "creates"
    CUSTOMERS ||--o{ ORDERS : "places"
    ORDERS ||--|{ ORDER_ITEMS : "contains"
    PRODUCTS ||--o{ ORDER_ITEMS : "is part of"

    USERS {
        int id PK
        varchar email "UNIQUE"
        varchar password
        enum role "admin, manager, sales, warehouse"
        varchar name
        timestamp created_at
    }

    PRODUCTS {
        int id PK
        varchar name
        decimal price
        int stock
        timestamp created_at
    }

    CUSTOMERS {
        int id PK
        varchar name
        varchar email "UNIQUE"
        text address
        timestamp created_at
    }

    ORDERS {
        int id PK
        int customer_id FK
        int user_id FK
        decimal total
        enum status "pending, approved, delivered, cancelled"
        timestamp created_at
    }

    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        int quantity
        decimal price
    }
```

## Mô tả chi tiết các Bảng dữ liệu (Tables)

### 1. Bảng `users` (Người dùng/Nhân viên)
Lưu trữ thông tin của các nhân viên sử dụng hệ thống. Bảng này quản lý việc phân quyền (Role-based access control) thông qua trường `role`.
- **id**: Khóa chính (Primary Key).
- **email**: Địa chỉ email đăng nhập (Unique). Đóng vai trò là định danh khi đăng nhập hệ thống.
- **password**: Mật khẩu (được băm/mã hóa MD5).
- **role**: Vai trò của user (`admin`, `manager`, `sales`, `warehouse`). Phục vụ việc giới hạn quyền truy cập các tính năng.
- **name**: Tên hiển thị của nhân viên.
- **created_at**: Thời gian tạo tài khoản.

### 2. Bảng `products` (Sản phẩm)
Quản lý danh mục hàng hóa (Master Data) và số lượng tồn kho (Inventory).
- **id**: Khóa chính.
- **name**: Tên sản phẩm.
- **price**: Giá bán lẻ hiện tại.
- **stock**: Số lượng tồn kho. Quản lý việc giảm/tăng tồn kho tự động dựa trên trạng thái của Đơn hàng (Duyệt đơn thì trừ tồn kho, Hủy đơn thì hoàn lại kho).
- **created_at**: Thời điểm tạo mới sản phẩm.

### 3. Bảng `customers` (Khách hàng)
Lưu trữ thông tin của các đại lý, điểm bán, hoặc khách hàng mua hàng (Master Data).
- **id**: Khóa chính.
- **name**: Tên khách hàng / Tên cửa hàng.
- **email**: Email liên hệ (Unique).
- **address**: Địa chỉ giao hàng.
- **created_at**: Thời điểm khách hàng được thêm vào hệ thống.

### 4. Bảng `orders` (Đơn đặt hàng)
Quản lý các đơn hàng được tạo bởi nhân viên Sale cho một Khách hàng cụ thể. Bảng này là trung tâm của luồng nghiệp vụ kinh doanh.
- **id**: Khóa chính (Mã đơn hàng).
- **customer_id**: Khóa ngoại (FK) liên kết tới bảng `customers`. Xác định khách hàng nào đặt đơn.
- **user_id**: Khóa ngoại (FK) liên kết tới bảng `users`. Xác định nhân viên Sale phụ trách tạo đơn.
- **total**: Tổng giá trị của đơn hàng. Được tính toán dựa trên danh sách các sản phẩm và số lượng.
- **status**: Trạng thái đơn hàng (`pending`, `approved`, `delivered`, `cancelled`). Định hướng luồng nghiệp vụ duyệt đơn và xử lý kho.
- **created_at**: Thời gian đơn hàng được tạo.

### 5. Bảng `order_items` (Chi tiết đơn hàng)
Lưu trữ chi tiết từng mặt hàng, số lượng và đơn giá tại thời điểm đặt hàng. Bảng này giải quyết mối quan hệ nhiều-nhiều (N-N) giữa `orders` và `products`.
- **id**: Khóa chính.
- **order_id**: Khóa ngoại (FK) liên kết với bảng `orders`.
- **product_id**: Khóa ngoại (FK) liên kết với bảng `products`.
- **quantity**: Số lượng sản phẩm mua trong đơn này.
- **price**: Đơn giá của sản phẩm tại **thời điểm tạo đơn hàng**. Việc lưu lại giá trị này rất quan trọng để đảm bảo báo cáo doanh thu luôn chính xác và không bị ảnh hưởng nếu giá `products` thay đổi trong tương lai.

---
> **Góc nhìn BA/Implementation (Triển khai & Phân tích)**
> - **Data Migration (Chuyển đổi dữ liệu):** Các dữ liệu danh mục cốt lõi như **Users**, **Products** và **Customers** thường sẽ là dữ liệu đầu tiên được map và import từ hệ thống cũ hoặc file Excel lên hệ thống DMS mới tại quá trình triển khai (Implementation phase).
> - **Audit & Tracking:** Việc tách riêng `price` ở `order_items` và `products` cho thấy thiết kế đã tính toán đến yếu tố lịch sử giá trị đơn hàng - một điểm chạm kinh doanh (Business rule) quan trọng trong các hệ thống bán lẻ.
> - **Inventory Control:** Trường `stock` trong bảng `products` gắn kết chặt chẽ với sự thay đổi của cột `status` trong `orders`. Khi triển khai, cần test kỹ khâu mapping dữ liệu để tránh lệch luồng trừ hàng tồn kho.
