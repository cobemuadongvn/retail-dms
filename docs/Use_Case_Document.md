# Use Case Document

## Use Case 1: Đăng nhập hệ thống
- **Tên use case**: Đăng nhập hệ thống
- **Actor**: Nhân viên, Quản lý, Admin
- **Mô tả**: Người dùng nhập thông tin đăng nhập để truy cập hệ thống.
- **Điều kiện đầu vào**: Người dùng có tài khoản hợp lệ.
- **Luồng chính**:
  1. Người dùng nhập email và password.
  2. Hệ thống kiểm tra thông tin.
  3. Đăng nhập thành công, vào dashboard.
- **Luồng ngoại lệ**: Thông tin sai, hiển thị lỗi.
- **Kết quả đầu ra**: Truy cập dashboard hoặc thông báo lỗi.

## Use Case 2: Quản lý sản phẩm
- **Tên use case**: Quản lý sản phẩm
- **Actor**: Admin
- **Mô tả**: Thêm, sửa, xóa sản phẩm.
- **Điều kiện đầu vào**: Đã đăng nhập với quyền Admin.
- **Luồng chính**:
  1. Chọn chức năng quản lý sản phẩm.
  2. Thêm/sửa/xóa sản phẩm.
  3. Lưu thay đổi.
- **Luồng ngoại lệ**: Dữ liệu không hợp lệ, hiển thị lỗi.
- **Kết quả đầu ra**: Danh sách sản phẩm cập nhật.

## Use Case 3: Quản lý khách hàng
- **Tên use case**: Quản lý khách hàng
- **Actor**: Nhân viên bán hàng
- **Mô tả**: Thêm, sửa, xem khách hàng/đại lý.
- **Điều kiện đầu vào**: Đã đăng nhập.
- **Luồng chính**:
  1. Chọn quản lý khách hàng.
  2. Thêm/sửa/xem thông tin.
  3. Lưu.
- **Luồng ngoại lệ**: Email trùng, báo lỗi.
- **Kết quả đầu ra**: Danh sách khách hàng cập nhật.

## Use Case 4: Tạo đơn hàng
- **Tên use case**: Tạo đơn hàng
- **Actor**: Nhân viên bán hàng
- **Mô tả**: Tạo đơn hàng cho khách hàng.
- **Điều kiện đầu vào**: Khách hàng tồn tại, sản phẩm có sẵn.
- **Luồng chính**:
  1. Chọn khách hàng.
  2. Thêm sản phẩm và số lượng.
  3. Tính tổng tiền.
  4. Tạo đơn, trạng thái Pending.
- **Luồng ngoại lệ**: Vượt tồn kho, báo lỗi.
- **Kết quả đầu ra**: Đơn hàng được tạo.

## Use Case 5: Duyệt đơn hàng
- **Tên use case**: Duyệt đơn hàng
- **Actor**: Quản lý
- **Mô tả**: Duyệt hoặc từ chối đơn hàng.
- **Điều kiện đầu vào**: Đơn hàng ở trạng thái Pending.
- **Luồng chính**:
  1. Xem danh sách đơn Pending.
  2. Duyệt hoặc từ chối.
  3. Cập nhật trạng thái.
- **Luồng ngoại lệ**: Không có đơn, hiển thị trống.
- **Kết quả đầu ra**: Trạng thái đơn cập nhật.

## Use Case 6: Xác nhận xuất hàng
- **Tên use case**: Xác nhận xuất hàng
- **Actor**: Nhân viên kho
- **Mô tả**: Xác nhận các đơn đã được Manager duyệt để hoàn tất quy trình giao hàng.
- **Điều kiện đầu vào**: Đơn hàng ở trạng thái Approved.
- **Luồng chính**:
  1. Nhân viên kho xem danh sách đơn Approved.
  2. Kiểm tra chi tiết đơn hàng.
  3. Nhấn Xuất hàng.
  4. Hệ thống chuyển trạng thái đơn sang Delivered.
- **Luồng ngoại lệ**: Không có đơn Approved, danh sách hiển thị trống.
- **Kết quả đầu ra**: Đơn hàng được ghi nhận giao thành công và được tính vào doanh thu.

## Use Case 7: Xem báo cáo doanh thu
- **Tên use case**: Xem báo cáo doanh thu
- **Actor**: Quản lý
- **Mô tả**: Xem báo cáo theo ngày/tháng.
- **Điều kiện đầu vào**: Có dữ liệu đơn hàng.
- **Luồng chính**:
  1. Chọn khoảng thời gian.
  2. Hệ thống tính toán.
  3. Hiển thị báo cáo.
- **Luồng ngoại lệ**: Không có dữ liệu, hiển thị trống.
- **Kết quả đầu ra**: Báo cáo doanh thu.

## Use Case 8: Import danh sách sản phẩm từ Excel
- **Tên use case**: Import sản phẩm từ Excel
- **Actor**: Admin
- **Mô tả**: Upload file Excel để import sản phẩm.
- **Điều kiện đầu vào**: File Excel đúng định dạng.
- **Luồng chính**:
  1. Upload file.
  2. Validate dữ liệu.
  3. Lưu vào DB.
- **Luồng ngoại lệ**: Định dạng sai, báo lỗi.
- **Kết quả đầu ra**: Sản phẩm được import.

## Use Case 9: Export báo cáo đơn hàng
- **Tên use case**: Export báo cáo đơn hàng
- **Actor**: Quản lý
- **Mô tả**: Xuất báo cáo đơn hàng ra Excel.
- **Điều kiện đầu vào**: Có dữ liệu.
- **Luồng chính**:
  1. Chọn khoảng thời gian.
  2. Xuất file Excel.
- **Luồng ngoại lệ**: Không có dữ liệu, báo lỗi.
- **Kết quả đầu ra**: File Excel tải về.