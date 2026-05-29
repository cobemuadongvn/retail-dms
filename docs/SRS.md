# Software Requirements Specification (SRS)

## 1. Giới thiệu

### 1.1 Mục đích tài liệu
Tài liệu SRS mô tả chi tiết các yêu cầu chức năng và phi chức năng của hệ thống **Retail Distribution Management System (Retail-DMS)**. Tài liệu này dùng để làm căn cứ cho quá trình phát triển, kiểm thử UAT và trao đổi giữa Business Analyst, Developer, Tester và người dùng nghiệp vụ.

### 1.2 Phạm vi hệ thống
Retail-DMS là hệ thống web hỗ trợ doanh nghiệp bán lẻ/quản lý phân phối trong các nghiệp vụ: quản lý sản phẩm, khách hàng, đơn hàng, duyệt đơn, xuất kho, báo cáo doanh thu và import dữ liệu ban đầu.

### 1.3 Đối tượng sử dụng
- **Admin**: Quản trị dữ liệu, sản phẩm, import dữ liệu và xem toàn bộ hệ thống.
- **Manager**: Theo dõi dashboard, duyệt/từ chối/hủy đơn hàng, xem báo cáo.
- **Sales**: Quản lý khách hàng, tạo đơn hàng cho khách.
- **Warehouse**: Xem đơn đã duyệt và xác nhận xuất hàng.

---

## 2. Tổng quan hệ thống

### 2.1 Bối cảnh nghiệp vụ
Doanh nghiệp đang quản lý đơn hàng và tồn kho bằng Excel/thủ công, dẫn đến dữ liệu không đồng bộ, khó kiểm soát trạng thái đơn hàng, dễ bán vượt tồn kho và mất thời gian tổng hợp báo cáo.

### 2.2 Mục tiêu hệ thống
- Chuẩn hóa quy trình xử lý đơn hàng từ Sales → Manager → Warehouse.
- Kiểm soát tồn kho theo trạng thái đơn hàng.
- Hỗ trợ phân quyền theo vai trò người dùng.
- Cung cấp dashboard và báo cáo phục vụ quản lý.
- Hỗ trợ import dữ liệu master data ban đầu.

### 2.3 Giả định và ràng buộc
- Hệ thống chạy trên trình duyệt web.
- Cơ sở dữ liệu sử dụng MySQL.
- Người dùng phải đăng nhập trước khi sử dụng chức năng.
- Mỗi tài khoản chỉ thuộc một vai trò tại một thời điểm.
- Đây là project demo/portfolio, chưa triển khai đầy đủ các tiêu chuẩn bảo mật production như audit log, phân quyền chi tiết theo chi nhánh, mã hóa nâng cao.

---

## 3. Yêu cầu chức năng

### FR-01: Đăng nhập hệ thống
**Actor:** Admin, Manager, Sales, Warehouse  
**Mô tả:** Người dùng đăng nhập bằng email và mật khẩu để truy cập hệ thống.

**Input:** Email, password.  
**Processing:** Hệ thống kiểm tra thông tin tài khoản trong bảng `users`.  
**Output:** Đăng nhập thành công và chuyển vào dashboard hoặc hiển thị thông báo lỗi.

**Acceptance Criteria:**
- Người dùng nhập đúng tài khoản thì đăng nhập thành công.
- Người dùng nhập sai email/mật khẩu thì hệ thống báo lỗi.
- Sau khi đăng nhập, menu hiển thị theo vai trò.

---

### FR-02: Quản lý sản phẩm
**Actor:** Admin  
**Mô tả:** Admin thêm, xem và quản lý danh mục sản phẩm.

**Dữ liệu chính:** Tên sản phẩm, giá bán, số lượng tồn kho.  
**Acceptance Criteria:**
- Admin thêm được sản phẩm mới.
- Sản phẩm hiển thị trong danh sách sản phẩm và màn hình tạo đơn.
- Tồn kho không được nhập giá trị âm.

---

### FR-03: Quản lý khách hàng
**Actor:** Admin, Sales  
**Mô tả:** Người dùng được phân quyền có thể thêm và xem thông tin khách hàng/đại lý.

**Dữ liệu chính:** Tên khách hàng, email, địa chỉ.  
**Acceptance Criteria:**
- Thêm khách hàng mới thành công khi email chưa tồn tại.
- Email khách hàng không được trùng.
- Khách hàng mới xuất hiện trong danh sách chọn khi tạo đơn.

---

### FR-04: Tạo đơn hàng
**Actor:** Sales, Admin  
**Mô tả:** Sales chọn khách hàng, chọn sản phẩm và nhập số lượng để tạo đơn hàng.

**Business Rules:**
- Đơn hàng mới có trạng thái mặc định là `pending`.
- Hệ thống kiểm tra số lượng đặt không được vượt quá tồn kho hiện tại.
- Tồn kho chưa bị trừ tại thời điểm tạo đơn.

**Acceptance Criteria:**
- Tạo được đơn với một hoặc nhiều sản phẩm.
- Tổng tiền được tính theo số lượng và đơn giá tại thời điểm tạo đơn.
- Không cho tạo đơn nếu số lượng vượt tồn kho.
- Đơn được lưu vào bảng `orders` và `order_items`.

---

### FR-05: Duyệt / từ chối đơn hàng
**Actor:** Manager, Admin  
**Mô tả:** Manager xem các đơn `pending` và quyết định duyệt hoặc từ chối.

**Business Rules:**
- Nếu duyệt, trạng thái chuyển thành `approved`.
- Khi đơn được duyệt, hệ thống trừ tồn kho để giữ hàng.
- Nếu từ chối, trạng thái chuyển thành `cancelled` và không trừ tồn kho.

**Acceptance Criteria:**
- Manager chỉ duyệt/từ chối được đơn ở trạng thái `pending`.
- Sau khi duyệt, tồn kho sản phẩm giảm đúng theo số lượng trong đơn.
- Sau khi từ chối, đơn không được tính vào doanh thu.

---

### FR-06: Xác nhận xuất hàng
**Actor:** Warehouse, Admin  
**Mô tả:** Warehouse xem đơn `approved` và xác nhận xuất hàng.

**Business Rules:**
- Warehouse chỉ xử lý đơn đã được duyệt.
- Khi xuất hàng thành công, trạng thái chuyển thành `delivered`.
- Tồn kho đã được giữ từ bước duyệt nên không trừ thêm ở bước giao hàng.

**Acceptance Criteria:**
- Warehouse chỉ thấy danh sách đơn `approved`.
- Bấm xuất hàng thì đơn chuyển sang `delivered`.
- Đơn `delivered` được tính vào báo cáo doanh thu.

---

### FR-07: Hủy đơn đã duyệt
**Actor:** Manager, Admin  
**Mô tả:** Manager có thể hủy đơn đã duyệt nếu chưa giao hàng.

**Business Rules:**
- Chỉ hoàn tồn kho nếu đơn đang ở trạng thái `approved`.
- Đơn sau khi hủy chuyển thành `cancelled`.

**Acceptance Criteria:**
- Hủy đơn approved thì tồn kho được cộng lại chính xác.
- Đơn cancelled không được tính vào doanh thu.

---

### FR-08: Dashboard và báo cáo
**Actor:** Admin, Manager  
**Mô tả:** Hệ thống hiển thị các chỉ số tổng quan và báo cáo doanh thu.

**Thông tin hiển thị:**
- Tổng doanh thu từ đơn `delivered`.
- Tổng số đơn hàng.
- Tổng tồn kho.
- Sản phẩm sắp hết hàng.

**Acceptance Criteria:**
- Dữ liệu thống kê lấy trực tiếp từ database.
- Đơn cancelled không tính vào doanh thu.
- Báo cáo phản ánh đúng trạng thái đơn hàng.

---

### FR-09: Import dữ liệu sản phẩm
**Actor:** Admin  
**Mô tả:** Admin import danh sách sản phẩm từ file CSV.

**Acceptance Criteria:**
- Hệ thống đọc file CSV có các cột: tên sản phẩm, giá, tồn kho.
- Bỏ qua hoặc báo lỗi dòng dữ liệu không hợp lệ.
- Sản phẩm hợp lệ được lưu vào database.

---

## 4. Yêu cầu phi chức năng

| Mã | Nhóm yêu cầu | Mô tả |
|---|---|---|
| NFR-01 | Usability | Giao diện đơn giản, dễ dùng cho người không chuyên kỹ thuật. |
| NFR-02 | Maintainability | Code tổ chức theo từng module chức năng: sản phẩm, khách hàng, đơn hàng, báo cáo. |
| NFR-03 | Portability | Có Docker Compose để chạy nhanh trên môi trường local. |
| NFR-04 | Performance | Các màn hình danh sách phản hồi tốt với dữ liệu demo. |
| NFR-05 | Security | Có đăng nhập và phân quyền theo vai trò; bản production cần thay MD5 bằng password_hash/password_verify. |
| NFR-06 | Data Integrity | Tồn kho thay đổi theo trạng thái đơn hàng, tránh bán vượt tồn kho. |

---

## 5. Ma trận phân quyền

| Chức năng | Admin | Manager | Sales | Warehouse |
|---|---:|---:|---:|---:|
| Đăng nhập | Có | Có | Có | Có |
| Xem dashboard | Có | Có | Có giới hạn | Có giới hạn |
| Quản lý sản phẩm | Có | Xem | Xem | Xem |
| Quản lý khách hàng | Có | Xem | Có | Không |
| Tạo đơn hàng | Có | Không | Có | Không |
| Duyệt/từ chối đơn | Có | Có | Không | Không |
| Xác nhận xuất hàng | Có | Không | Không | Có |
| Xem báo cáo | Có | Có | Không | Không |
| Import dữ liệu | Có | Không | Không | Không |

---

## 6. Dữ liệu và trạng thái

### 6.1 Trạng thái đơn hàng
| Trạng thái | Ý nghĩa | Người xử lý |
|---|---|---|
| `pending` | Đơn mới tạo, chờ duyệt | Sales tạo, Manager xử lý |
| `approved` | Đơn đã duyệt, hàng đã được giữ | Manager duyệt, Warehouse xử lý |
| `delivered` | Đơn đã xuất/giao thành công | Warehouse |
| `cancelled` | Đơn bị từ chối hoặc hủy | Manager/Admin |

### 6.2 Luồng trạng thái hợp lệ
`pending` → `approved` → `delivered`  
`pending` → `cancelled`  
`approved` → `cancelled`

---

## 7. Tiêu chí nghiệm thu tổng thể
- Người dùng đăng nhập được bằng tài khoản demo theo từng vai trò.
- Sales tạo được đơn hàng và hệ thống kiểm tra tồn kho.
- Manager duyệt/từ chối đơn và tồn kho cập nhật đúng.
- Warehouse chỉ xử lý đơn đã duyệt.
- Dashboard/báo cáo phản ánh đúng đơn hàng đã giao.
- Docker Compose chạy được hệ thống local bằng một lệnh `docker-compose up -d`.
