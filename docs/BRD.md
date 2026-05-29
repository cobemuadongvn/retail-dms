# Business Requirement Document (BRD)

## Mục tiêu hệ thống
Hệ thống Retail Distribution Management System nhằm số hóa quy trình quản lý phân phối hàng tiêu dùng, giúp công ty cải thiện hiệu quả kinh doanh, giảm sai sót và tăng khả năng theo dõi.

## Vấn đề hiện tại của doanh nghiệp
- Quản lý đơn hàng và tồn kho bằng Excel dẫn đến sai sót dữ liệu.
- Khó theo dõi trạng thái đơn hàng theo thời gian thực.
- Mất thời gian tổng hợp báo cáo doanh thu và tồn kho.
- Khó quản lý khách hàng và đại lý phân tán.
- Thiếu công cụ để import dữ liệu ban đầu từ Excel.

## Người dùng hệ thống
- Người quản lý: Xem dashboard, báo cáo.
- Nhân viên bán hàng: Tạo đơn hàng, quản lý khách hàng.
- Nhân viên kho: Xác nhận xuất hàng, cập nhật tồn kho.
- Admin: Import dữ liệu, quản lý sản phẩm.

## Phạm vi chức năng
- Quản lý sản phẩm (thêm, sửa, xóa, xem).
- Quản lý khách hàng/đại lý.
- Quản lý đơn hàng (tạo, duyệt, cập nhật trạng thái).
- Quản lý tồn kho.
- Ghi nhận nhân viên bán hàng.
- Theo dõi doanh thu.
- Xem báo cáo đơn hàng và doanh thu theo trạng thái.
- Import dữ liệu sản phẩm từ CSV.
- Dashboard cho người quản lý.

## Yêu cầu nghiệp vụ
- Hệ thống phải hỗ trợ đa người dùng với phân quyền.
- Tự động kiểm tra tồn kho khi tạo đơn hàng.
- Tính toán doanh thu theo thời gian thực.
- Hiển thị báo cáo doanh thu và tình trạng đơn hàng.
- Import dữ liệu từ CSV với validation cơ bản.

## Quy trình hiện tại
1. Khách hàng liên hệ nhân viên bán hàng.
2. Nhân viên ghi đơn hàng trên giấy hoặc Excel.
3. Gửi đơn cho quản lý duyệt.
4. Kho kiểm tra tồn kho và xuất hàng.
5. Tổng hợp báo cáo thủ công.

## Quy trình đề xuất
1. Khách hàng đặt hàng qua hệ thống.
2. Nhân viên tạo đơn hàng online.
3. Hệ thống kiểm tra tồn kho tự động.
4. Quản lý duyệt đơn.
5. Kho xác nhận xuất hàng, cập nhật tồn kho.
6. Báo cáo tự động cập nhật.

## Ràng buộc và giả định
- Hệ thống chạy trên web, hỗ trợ browser phổ biến.
- Dữ liệu lưu trữ trong MySQL.
- Giả định người dùng có kiến thức cơ bản về máy tính.
- Đây là project demo/portfolio; nếu triển khai thực tế cần bổ sung audit log, mã hóa mật khẩu mạnh và chuẩn hóa bảo mật form.