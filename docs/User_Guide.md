# Hướng Dẫn Sử Dụng (User Guide) - Retail-DMS

Tài liệu hướng dẫn thao tác trên hệ thống Quản lý Phân phối Bán lẻ (Retail-DMS). Vui lòng thực hiện theo từng bước dưới đây dựa trên Role (Phân quyền) của bạn.

---

## 1. Cách đăng nhập
- Truy cập vào đường dẫn hệ thống (VD: `http://localhost:8080`).
- Nhập **Email** và **Mật khẩu** đã được cấp (Xem danh sách tài khoản Demo trong README).
- Nhấn nút **Đăng nhập**. Hệ thống sẽ tự động điều hướng bạn đến màn hình làm việc tương ứng với Role của bạn.

---

## 2. Cách thêm sản phẩm (Role: Admin)
- Ở thanh menu bên trái (Sidebar), chọn mục **Sản phẩm**.
- Cuộn xuống dưới danh sách sản phẩm, bạn sẽ thấy form **Thêm sản phẩm mới**.
- Nhập thông tin: `Tên sản phẩm`, `Đơn giá (VND)`, và `Tồn kho` ban đầu.
- Nhấn nút **Thêm sản phẩm**. Thông báo thành công sẽ hiển thị và danh sách tự động cập nhật.

---

## 3. Cách thêm khách hàng (Role: Admin / Sales)
- Ở thanh menu bên trái, chọn mục **Khách hàng**.
- Điền đầy đủ thông tin vào form: `Tên khách hàng`, `Email` (duy nhất), và `Địa chỉ`.
- Nhấn nút **Thêm khách hàng** để lưu vào cơ sở dữ liệu. Khách hàng này sẽ lập tức xuất hiện trong danh sách khi tạo đơn hàng.

---

## 4. Cách tạo đơn hàng (Role: Sales)
- Ở thanh menu bên trái, chọn mục **Tạo Đơn Hàng**.
- **Bước 1:** Chọn Khách hàng từ danh sách thả xuống (Dropdown).
- **Bước 2:** Kéo xuống danh sách sản phẩm. Tại đây hệ thống hiển thị trực quan Tên, Đơn giá và Số lượng Tồn kho.
- **Bước 3:** Nhập số lượng muốn bán vào ô nhập liệu (Input). Hệ thống sẽ tự động tính **Thành tiền** cho từng mặt hàng và cộng dồn vào **Tổng tiền** ở góc trên.
  - *Lưu ý: Hệ thống không cho phép nhập số lượng lớn hơn mức Tồn kho thực tế.*
- **Bước 4:** Nhấn **Xác nhận tạo đơn**. Đơn hàng mới sẽ được tạo với trạng thái ban đầu là `Pending`.

---

## 5. Cách cập nhật trạng thái đơn hàng
**Dành cho Manager (Duyệt / Hủy đơn):**
- Truy cập mục **Đơn hàng**. Bạn sẽ thấy các đơn có trạng thái `Pending`.
- Nhấn **Chi tiết** để xem rõ thông tin người đặt, mặt hàng.
- Trở lại danh sách, nhấn **Duyệt**: Trạng thái đổi thành `Approved`, kho lập tức bị trừ để giữ hàng.
- Hoặc nhấn **Từ chối / Hủy đơn**: Trạng thái đổi thành `Cancelled`, kho được hoàn trả.

**Dành cho Warehouse (Xuất kho):**
- Truy cập mục **Đơn hàng**. Nhân viên kho CHỈ nhìn thấy các đơn đã được Manager duyệt (`Approved`).
- Tiến hành soạn hàng và giao.
- Sau khi giao thành công, nhấn **Xuất hàng**: Trạng thái đơn chuyển sang `Delivered`.

---

## 6. Cách import dữ liệu (Role: Admin)
- Tính năng này giúp tiết kiệm thời gian khởi tạo dữ liệu ban đầu.
- Truy cập mục **Import Data**.
- Tải về file mẫu CSV (nếu có) và chuẩn bị danh sách Sản phẩm theo đúng định dạng.
- Nhấn **Chọn file** và Tải file lên.
- Hệ thống sẽ đọc file và đẩy hàng loạt dữ liệu (Tên SP, Giá, Tồn kho) vào cơ sở dữ liệu. Thông báo số lượng dòng Import thành công sẽ hiển thị.

---

## 7. Cách xem báo cáo (Role: Manager / Admin)
- Truy cập mục **Dashboard** (Trang chủ) hoặc **Báo cáo**.
- Tại đây, hệ thống trực quan hóa các số liệu kinh doanh:
  - Tổng doanh thu (Từ các đơn hàng `Delivered`).
  - Số lượng đơn hàng theo từng trạng thái (Pending, Approved, Delivered, Cancelled).
  - Thống kê hàng tồn kho.
- Dữ liệu được cập nhật theo thời gian thực (Real-time), hỗ trợ quản lý đưa ra quyết định nhập/xuất hàng nhanh chóng.
