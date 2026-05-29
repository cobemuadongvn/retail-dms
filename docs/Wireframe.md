# Wireframe / Screen Specification

Tài liệu này mô tả wireframe ở mức low-fidelity cho các màn hình chính của hệ thống Retail-DMS. 

---

## 1. Login Screen

**Mục đích:** Cho phép người dùng đăng nhập vào hệ thống theo vai trò.

```text
+------------------------------------------------+
|              Retail-DMS Login                  |
|------------------------------------------------|
| Email                                          |
| [__________________________________________]   |
| Password                                       |
| [__________________________________________]   |
|                                                |
| [ Đăng nhập ]                                  |
|                                                |
| Demo accounts: Admin / Manager / Sales / WH    |
+------------------------------------------------+
```

**Business Notes:**
- Nếu đăng nhập sai, hệ thống hiển thị thông báo lỗi.
- Nếu đăng nhập đúng, hệ thống điều hướng đến dashboard.

---

## 2. Dashboard Screen

**Mục đích:** Hiển thị tổng quan hoạt động kinh doanh và tồn kho.

```text
+-------------------+------------------------------------------+
| Sidebar           | Dashboard                                |
|-------------------|------------------------------------------|
| Dashboard         | [Revenue] [Orders] [Stock] [Low Stock]   |
| Products          |                                          |
| Customers         | Recent Orders / Overview                 |
| Orders            | +--------------------------------------+ |
| Reports           | | Mã đơn | Khách | Trạng thái | Tổng  | |
| Import            | +--------------------------------------+ |
+-------------------+------------------------------------------+
```

**Business Notes:**
- Manager/Admin dùng dashboard để theo dõi nhanh tình hình.
- Số liệu lấy từ trạng thái đơn hàng và tồn kho hiện tại.

---

## 3. Product Management Screen

**Mục đích:** Quản lý danh mục sản phẩm và tồn kho.

```text
+-------------------+------------------------------------------+
| Sidebar           | Products                                 |
|-------------------|------------------------------------------|
|                   | Add Product Form                         |
|                   | [Name] [Price] [Stock] [Add]             |
|                   |                                          |
|                   | Product List                             |
|                   | +--------------------------------------+ |
|                   | | Name | Price | Stock | Action       | |
|                   | +--------------------------------------+ |
+-------------------+------------------------------------------+
```

**Business Notes:**
- Admin là vai trò chính quản lý dữ liệu sản phẩm.
- Sales/Warehouse cần xem tồn kho để xử lý đơn hàng.

---

## 4. Customer Management Screen

**Mục đích:** Quản lý danh sách khách hàng/đại lý.

```text
+-------------------+------------------------------------------+
| Sidebar           | Customers                                |
|-------------------|------------------------------------------|
|                   | Add Customer Form                        |
|                   | [Name] [Email] [Address] [Add]           |
|                   |                                          |
|                   | Customer List                            |
|                   | +--------------------------------------+ |
|                   | | Name | Email | Address | Created    | |
|                   | +--------------------------------------+ |
+-------------------+------------------------------------------+
```

**Business Notes:**
- Sales có thể thêm khách hàng trước khi tạo đơn.
- Email khách hàng cần unique để tránh trùng dữ liệu.

---

## 5. Create Order Screen

**Mục đích:** Sales tạo đơn hàng mới cho khách hàng.

```text
+-------------------+------------------------------------------+
| Sidebar           | Create Order                             |
|-------------------|------------------------------------------|
|                   | Customer: [Dropdown khách hàng]          |
|                   |                                          |
|                   | Product Selection                        |
|                   | +--------------------------------------+ |
|                   | | Product | Price | Stock | Quantity   | |
|                   | +--------------------------------------+ |
|                   |                                          |
|                   | Total Amount:  [auto calculated]         |
|                   | [Create Order]                           |
+-------------------+------------------------------------------+
```

**Business Notes:**
- Hệ thống validate số lượng không vượt tồn kho.
- Đơn mới tạo có trạng thái `pending`.
- Tồn kho chưa trừ cho đến khi Manager duyệt đơn.

---

## 6. Order Approval / Order List Screen

**Mục đích:** Manager duyệt/từ chối đơn; Warehouse xác nhận xuất hàng.

```text
+-------------------+------------------------------------------+
| Sidebar           | Orders                                   |
|-------------------|------------------------------------------|
|                   | +--------------------------------------+ |
|                   | | ID | Customer | Total | Status      | |
|                   | |    |          |       | Actions     | |
|                   | +--------------------------------------+ |
|                   | Actions by role:                         |
|                   | - Manager: Approve / Reject / Cancel     |
|                   | - Warehouse: Deliver                     |
+-------------------+------------------------------------------+
```

**Business Notes:**
- Manager chỉ xử lý đơn `pending` hoặc hủy đơn `approved`.
- Warehouse chỉ thấy đơn `approved`.
- Đơn `delivered` được tính vào doanh thu.

---

## 7. Report Screen

**Mục đích:** Quản lý xem báo cáo doanh thu và tình trạng đơn hàng.

```text
+-------------------+------------------------------------------+
| Sidebar           | Reports                                  |
|-------------------|------------------------------------------|
|                   | Filter: [Date From] [Date To] [Search]   |
|                   |                                          |
|                   | Summary Cards                            |
|                   | [Total Revenue] [Delivered Orders]       |
|                   |                                          |
|                   | Report Table                             |
|                   | +--------------------------------------+ |
|                   | | Date | Orders | Revenue | Status    | |
|                   | +--------------------------------------+ |
+-------------------+------------------------------------------+
```

**Business Notes:**
- Doanh thu chỉ tính đơn `delivered`.
- Đơn `cancelled` không tính vào doanh thu.

---

## 8. Import Data Screen

**Mục đích:** Admin import dữ liệu sản phẩm ban đầu từ file CSV.

```text
+-------------------+------------------------------------------+
| Sidebar           | Import Data                              |
|-------------------|------------------------------------------|
|                   | CSV Template: name, price, stock         |
|                   | [Choose File] [Upload]                   |
|                   |                                          |
|                   | Import Result                            |
|                   | - Success rows                           |
|                   | - Invalid rows                           |
+-------------------+------------------------------------------+
```

**Business Notes:**
- Dùng trong giai đoạn triển khai ban đầu.
- Cần validate dữ liệu trước khi lưu vào database.
