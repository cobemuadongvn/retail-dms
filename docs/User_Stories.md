# User Stories and Acceptance Criteria

## User Story 1: Tạo đơn hàng
Là nhân viên bán hàng, tôi muốn tạo đơn hàng cho khách hàng để ghi nhận giao dịch bán hàng.

**Acceptance Criteria:**
- Người dùng chọn được khách hàng từ danh sách.
- Người dùng thêm được nhiều sản phẩm vào đơn hàng với số lượng.
- Hệ thống tự tính tổng tiền dựa trên giá sản phẩm.
- Không cho tạo đơn nếu số lượng vượt quá tồn kho hiện tại.
- Sau khi tạo đơn, trạng thái mặc định là "Pending".
- Đơn hàng được lưu vào cơ sở dữ liệu với thông tin đầy đủ.

## User Story 2: Duyệt đơn hàng
Là người quản lý, tôi muốn duyệt đơn hàng để xác nhận giao dịch.

**Acceptance Criteria:**
- Người dùng xem được danh sách đơn hàng ở trạng thái "Pending".
- Có thể duyệt (Approved) hoặc từ chối (Cancelled) đơn hàng.
- Sau khi duyệt, trạng thái thay đổi và thông báo cho nhân viên kho.
- Không thể chỉnh sửa đơn hàng sau khi duyệt.

## User Story 3: Xác nhận xuất hàng
Là nhân viên kho, tôi muốn xác nhận xuất hàng để cập nhật tồn kho.

**Acceptance Criteria:**
- Xem danh sách đơn hàng "Approved".
- Xác nhận xuất hàng, trạng thái chuyển thành "Delivered".
- Tồn kho của sản phẩm giảm tương ứng.
- Nếu tồn kho không đủ, không cho xác nhận và báo lỗi.

## User Story 4: Xem dashboard
Là người quản lý, tôi muốn xem dashboard để theo dõi tổng quan kinh doanh.

**Acceptance Criteria:**
- Hiển thị tổng doanh thu trong tháng.
- Hiển thị số lượng đơn hàng theo trạng thái.
- Hiển thị tổng số sản phẩm tồn kho.
- Có biểu đồ đơn giản cho doanh thu theo ngày.

## User Story 5: Import sản phẩm từ Excel
Là Admin, tôi muốn import danh sách sản phẩm từ Excel để nhập dữ liệu ban đầu.

**Acceptance Criteria:**
- Upload file Excel với định dạng cụ thể (cột: Tên, Giá, Tồn kho).
- Hệ thống validate dữ liệu (không để trống, giá > 0).
- Lưu thành công vào DB, hiển thị số lượng import.
- Nếu lỗi, hiển thị chi tiết lỗi và không lưu.

## User Story 6: Quản lý sản phẩm
Là Admin, tôi muốn thêm/sửa/xóa sản phẩm để duy trì danh mục.

**Acceptance Criteria:**
- Thêm sản phẩm mới với tên, giá, tồn kho.
- Sửa thông tin sản phẩm hiện có.
- Xóa sản phẩm (chỉ khi không có trong đơn hàng nào).
- Danh sách sản phẩm hiển thị phân trang.

## User Story 7: Quản lý khách hàng
Là nhân viên bán hàng, tôi muốn thêm/sửa/xem khách hàng để quản lý đại lý.

**Acceptance Criteria:**
- Thêm khách hàng với tên, email, địa chỉ.
- Email phải unique.
- Sửa thông tin khách hàng.
- Xem danh sách khách hàng với tìm kiếm.