# Kế Hoạch Triển Khai Hệ Thống (Implementation Plan)

Tài liệu này mô tả lộ trình chi tiết các bước triển khai hệ thống **Retail-DMS** từ giai đoạn tiếp nhận yêu cầu, cấu hình hệ thống, đào tạo đến hỗ trợ sau Go-live.

## Phase 1: Khảo sát yêu cầu
- Đội ngũ BA/Implementation làm việc trực tiếp với các phòng ban (Sales, Manager, Warehouse) để thu thập yêu cầu thực tế.
- Phân tích hiện trạng quản lý tồn kho và quy trình duyệt đơn hiện tại.
- Thống nhất tài liệu **BRD (Business Requirements Document)** và ký duyệt với các bên liên quan.

## Phase 2: Chuẩn bị dữ liệu
- Thu thập danh mục Master Data từ khách hàng, bao gồm:
  - Danh mục Sản phẩm (Mã SP, Tên SP, Đơn giá).
  - Danh sách Khách hàng/Đại lý phân phối.
  - Danh sách nhân sự sử dụng hệ thống và phân quyền tương ứng.
- Tiến hành làm sạch (Cleanse) và định dạng dữ liệu theo chuẩn form Excel/CSV của hệ thống.

## Phase 3: Cấu hình hệ thống
- Khởi tạo môi trường (Production/Staging).
- Cấu hình phân quyền (Role-Based Access Control) cho 4 nhóm User: Admin, Manager, Sales, Warehouse.
- Thiết lập các tham số hệ thống cơ bản và kiểm tra luồng (Flow) duyệt đơn.

## Phase 4: Import dữ liệu ban đầu
- Sử dụng công cụ Import của hệ thống (chức năng Import CSV của Admin) để đẩy Master Data (Sản phẩm, Khách hàng) vào database.
- Thực hiện kiểm tra chéo (Cross-check) số lượng tồn kho đầu kỳ trên hệ thống so với số liệu thực tế tại kho.

## Phase 5: UAT
- Tổ chức buổi kiểm thử thực tế với Key Users của doanh nghiệp.
- Cung cấp tài liệu **UAT Test Cases**.
- Người dùng trực tiếp chạy thử kịch bản: Tạo đơn ➔ Duyệt đơn (Trừ kho) ➔ Hủy đơn (Hoàn kho) ➔ Xuất hàng.
- Ghi nhận lỗi (Bugs) hoặc phản hồi (Feedback) để khắc phục trước khi Go-live.

## Phase 6: Training user
- Tổ chức các buổi đào tạo trực tiếp (hoặc Online) cho End-Users (Sales, Kho).
- Cung cấp **User Guide (Tài liệu Hướng dẫn sử dụng)** và Video hướng dẫn.
- Đảm bảo 100% nhân sự nắm vững cách tạo đơn, kiểm tra tồn kho và xuất hàng trên hệ thống mới.

## Phase 7: Go-live
- Chính thức chuyển đổi (Cut-over) từ hệ thống cũ/Excel sang hệ thống Retail-DMS.
- Đội ngũ Implementation trực tiếp đồng hành (Stand-by) cùng User trong 1-2 tuần đầu tiên để xử lý các vấn đề phát sinh tức thời.
- Theo dõi sát sao quy trình duyệt đơn và trừ tồn kho thực tế.

## Phase 8: Support sau triển khai
- Tiếp nhận các yêu cầu hỗ trợ (Support Tickets) từ người dùng.
- Khắc phục sự cố (Troubleshooting) và giải đáp thắc mắc về luồng nghiệp vụ.
- Cập nhật, tối ưu hóa hệ thống dựa trên phản hồi thực tế từ quá trình vận hành dài hạn.
