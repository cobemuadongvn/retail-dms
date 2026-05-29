# Functional Specification Document (FSD)

Tài liệu này mô tả các chức năng chính của hệ thống Retail-DMS ở mức đủ để Developer triển khai và Tester xây dựng test case.

| Mã chức năng | Tên chức năng | Actor | Input | Xử lý chính | Output |
|---|---|---|---|---|---|
| F01 | Đăng nhập | Admin, Manager, Sales, Warehouse | Email, Password | Kiểm tra tài khoản trong DB, xác thực thông tin, lưu session | Vào dashboard nếu thành công; báo lỗi nếu thất bại |
| F02 | Quản lý sản phẩm | Admin | Tên, giá, tồn kho | Validate dữ liệu, lưu sản phẩm vào DB | Danh sách sản phẩm được cập nhật |
| F03 | Quản lý khách hàng | Admin, Sales | Tên, email, địa chỉ | Validate email unique, lưu khách hàng vào DB | Danh sách khách hàng được cập nhật |
| F04 | Tạo đơn hàng | Sales, Admin | Khách hàng, danh sách sản phẩm, số lượng | Kiểm tra tồn kho, tính tổng tiền, lưu đơn ở trạng thái `pending` | Đơn hàng mới được tạo |
| F05 | Duyệt đơn hàng | Manager, Admin | Order ID, action approve | Cập nhật trạng thái `approved`, trừ tồn kho để giữ hàng | Đơn được duyệt, tồn kho giảm |
| F06 | Từ chối / hủy đơn | Manager, Admin | Order ID, action cancel | Nếu đơn đang `approved` thì hoàn tồn kho; cập nhật `cancelled` | Đơn bị hủy/từ chối, tồn kho được khôi phục nếu cần |
| F07 | Xác nhận xuất hàng | Warehouse, Admin | Order ID, action deliver | Chỉ xử lý đơn `approved`, cập nhật trạng thái `delivered` | Đơn giao thành công, được tính vào doanh thu |
| F08 | Dashboard | Admin, Manager | Không | Tổng hợp số liệu từ orders/products/customers | Hiển thị doanh thu, đơn hàng, tồn kho, cảnh báo sắp hết hàng |
| F09 | Báo cáo doanh thu | Admin, Manager | Khoảng thời gian/trạng thái nếu có | Lọc và tổng hợp đơn `delivered` | Báo cáo doanh thu/đơn hàng |
| F10 | Import sản phẩm CSV | Admin | File CSV | Đọc file, validate dòng dữ liệu, insert sản phẩm hợp lệ | Thông báo số dòng import thành công/lỗi |

---

## Business Rules

### BR-01: Quy tắc tồn kho khi tạo đơn
- Hệ thống không cho tạo đơn nếu số lượng đặt vượt quá tồn kho hiện tại.
- Khi tạo đơn `pending`, tồn kho chưa bị trừ.

### BR-02: Quy tắc duyệt đơn
- Chỉ Manager/Admin được duyệt đơn.
- Khi đơn chuyển từ `pending` sang `approved`, tồn kho bị trừ theo số lượng trong đơn để giữ hàng.

### BR-03: Quy tắc xuất hàng
- Warehouse chỉ thấy và xử lý đơn `approved`.
- Khi xác nhận xuất hàng, đơn chuyển sang `delivered`.
- Không trừ kho thêm ở bước xuất hàng vì kho đã bị trừ khi duyệt.

### BR-04: Quy tắc hủy đơn
- Nếu hủy đơn `pending`, chỉ đổi trạng thái sang `cancelled`.
- Nếu hủy đơn `approved`, hệ thống hoàn lại tồn kho rồi đổi trạng thái sang `cancelled`.

### BR-05: Quy tắc doanh thu
- Chỉ đơn `delivered` được tính vào doanh thu.
- Đơn `pending`, `approved`, `cancelled` không được tính vào doanh thu thực tế.
