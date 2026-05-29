# Kế hoạch Kiểm thử Chấp nhận Người dùng (UAT - User Acceptance Testing)

Tài liệu này định nghĩa các kịch bản kiểm thử (Test Cases) để thực hiện UAT cho hệ thống Retail-DMS. Mục tiêu là để đảm bảo hệ thống đáp ứng đúng các yêu cầu nghiệp vụ kinh doanh đã đề ra trước khi Go-live hoặc bàn giao cho khách hàng (End-Users).

## 1. Phân quyền và Truy cập (Authentication & Authorization)

| ID | Test Case | Steps (Các bước thực hiện) | Expected Result (Kết quả mong đợi) | Status |
|---|---|---|---|---|
| AUTH-01 | Đăng nhập thành công | 1. Truy cập trang chủ.<br>2. Nhập email/password hợp lệ.<br>3. Bấm Đăng nhập. | Hệ thống chuyển hướng vào Dashboard, hiển thị tên và Role của người dùng. | ✅ Pass |
| AUTH-02 | Đăng nhập sai mật khẩu | 1. Truy cập trang chủ.<br>2. Nhập sai password.<br>3. Bấm Đăng nhập. | Hệ thống hiển thị thông báo "Email hoặc mật khẩu không đúng". Không cho phép vào hệ thống. | ✅ Pass |
| AUTH-03 | Phân quyền truy cập | 1. Đăng nhập tài khoản Sales.<br>2. Cố tình truy cập URL của trang "Duyệt đơn" hoặc "Báo cáo". | Hệ thống tự động chặn và chuyển hướng về trang Dashboard. | ✅ Pass |

## 2. Quản lý Đơn hàng (Order Management)

| ID | Test Case | Steps (Các bước thực hiện) | Expected Result (Kết quả mong đợi) | Status |
|---|---|---|---|---|
| ORD-01 | Tạo đơn hàng hợp lệ | 1. Đăng nhập vai trò Sales.<br>2. Vào "Tạo đơn hàng".<br>3. Chọn Khách hàng.<br>4. Nhập số lượng sản phẩm (nhỏ hơn tồn kho).<br>5. Bấm "Xác nhận tạo đơn". | Đơn hàng được tạo thành công, lưu trạng thái `pending`. Tổng tiền tính chính xác dựa trên đơn giá x số lượng. | ✅ Pass |
| ORD-02 | Tạo đơn khi thiếu khách hàng | 1. Vào "Tạo đơn hàng".<br>2. **Không chọn** Khách hàng (để trống).<br>3. Bấm "Xác nhận". | Hệ thống báo lỗi (Validate required field) ngăn không cho tạo đơn. | ✅ Pass |
| ORD-03 | Tạo đơn vượt quá tồn kho | 1. Chọn Khách hàng.<br>2. Nhập số lượng mua lớn hơn số tồn kho hiện tại (Hiển thị màu đỏ).<br>3. Cố tình Submit. | Giao diện tự động chặn, hiển thị alert JavaScript cảnh báo số lượng vượt quá tồn kho. Ép số lượng về mức max (số tồn). | ✅ Pass |
| ORD-04 | Duyệt đơn hàng | 1. Đăng nhập vai trò Manager/Admin.<br>2. Vào "Quản lý Đơn hàng".<br>3. Chọn đơn `pending`, bấm "Duyệt". | Đơn chuyển sang trạng thái `approved`. Hệ thống cập nhật bảng dữ liệu. | ✅ Pass |
| ORD-05 | Xuất hàng | 1. Đăng nhập vai trò Warehouse.<br>2. Chọn đơn `approved`, bấm "Xuất hàng". | Đơn chuyển sang trạng thái `delivered`. (Thủ kho không thấy đơn `pending`). | ✅ Pass |

## 3. Xử lý Tồn kho (Inventory Control)

| ID | Test Case | Steps (Các bước thực hiện) | Expected Result (Kết quả mong đợi) | Status |
|---|---|---|---|---|
| INV-01 | Trừ tồn kho khi duyệt đơn | 1. Manager duyệt một đơn hàng (`pending` -> `approved`).<br>2. Vào xem danh mục "Sản phẩm". | Số lượng tồn kho của các sản phẩm trong đơn hàng bị trừ tương ứng chính xác (Stock deduction). | ✅ Pass |
| INV-02 | Không trừ tồn kho khi mới tạo | 1. Sales tạo đơn mới (`pending`).<br>2. Kiểm tra danh mục "Sản phẩm". | Số lượng tồn kho vẫn giữ nguyên (Không trừ realtime để tránh giam hàng). | ✅ Pass |
| INV-03 | Hoàn tồn kho khi hủy đơn | 1. Manager Hủy đơn đã được duyệt (`approved` -> `cancelled`).<br>2. Kiểm tra danh mục "Sản phẩm". | Số lượng tồn kho tự động được cộng lại đúng với số lượng trong đơn đã hủy (Stock restoration). | ✅ Pass |

## 4. Báo cáo & Thống kê (Reporting)

| ID | Test Case | Steps (Các bước thực hiện) | Expected Result (Kết quả mong đợi) | Status |
|---|---|---|---|---|
| REP-01 | Thống kê doanh thu đơn thành công | 1. Giao thành công 1 đơn (`delivered`).<br>2. Vào xem "Báo cáo". | Doanh thu cập nhật cộng thêm giá trị của đơn hàng vừa giao. | ✅ Pass |
| REP-02 | Bỏ qua đơn hủy | 1. Hủy 1 đơn (`cancelled`).<br>2. Vào xem "Báo cáo". | Giá trị của đơn bị hủy KHÔNG được tính vào tổng doanh thu thực tế. | ✅ Pass |
| REP-03 | Lịch sử giá bán | 1. Tạo đơn với SP A giá 100k.<br>2. Đổi giá SP A thành 150k trong Master Data.<br>3. Kiểm tra lại đơn vừa tạo. | Đơn giá trong đơn hàng cũ vẫn giữ mốc 100k. Đơn mới tạo sẽ lấy giá 150k. Đảm bảo tính nhất quán (Audit tracking). | ✅ Pass |

---
> **Ghi chú Dành Cho Đội Triển Khai (Implementation Team):** 
> - Kết quả Pass ở tất cả các Test Cases chứng minh logic cốt lõi (Core Business Flow) của hệ thống đã sẵn sàng đưa vào áp dụng.
> - Trong thực tế triển khai (On-site Implementation), các BA sẽ in tài liệu này để End-users (Khách hàng) thực hiện bấm test từng bước và ký xác nhận nghiệm thu (Sign-off).
