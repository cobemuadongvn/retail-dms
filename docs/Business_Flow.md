# Business Flow / Workflow (Quy trình nghiệp vụ)

Tài liệu này mô tả các luồng quy trình nghiệp vụ (Business Processes) cốt lõi trong hệ thống Retail-DMS.

## Flow 1: Quy trình Bán hàng và Xử lý Đơn hàng (End-to-End Sales Process)

Đây là quy trình chính của hệ thống, bao quát từ lúc Nhân viên Sales tạo đơn cho đến khi Quản lý duyệt đơn và cập nhật Doanh thu.

```mermaid
flowchart TD
    %% Roles
    Sales((Nhân viên Sales))
    Manager((Quản lý / Admin))
    Warehouse((Thủ kho))
    System{Hệ thống DMS}

    %% Steps
    A[Đăng nhập hệ thống] --> B[Kiểm tra danh mục Sản phẩm & Tồn kho]
    B --> C{Khách hàng đã có trên HT?}
    C -->|Chưa có| D[Tạo mới Khách hàng]
    C -->|Đã có| E
    D --> E[Tạo Đơn hàng mới]
    
    Sales -.-> A
    Sales -.-> B
    Sales -.-> D
    Sales -.-> E

    E --> F{Hệ thống kiểm tra: Số lượng <= Tồn kho?}
    F -->|Không hợp lệ| G[Báo lỗi vượt quá tồn kho]
    F -->|Hợp lệ| H[Lưu đơn hàng: Trạng thái 'Pending']
    
    H --> I[Quản lý xem xét Đơn hàng]
    Manager -.-> I
    
    I --> J{Quyết định duyệt?}
    J -->|Từ chối| K[Cập nhật trạng thái 'Cancelled']
    J -->|Đồng ý| L[Cập nhật trạng thái 'Approved']
    
    L --> M[Hệ thống TRỪ TỒN KHO thực tế]
    System -.-> M
    
    M --> N[Thủ kho nhận yêu cầu xuất hàng]
    Warehouse -.-> N
    
    N --> O[Cập nhật trạng thái 'Delivered']
    O --> P[Ghi nhận Báo cáo doanh thu]
    System -.-> P
```

> **Ghi chú về Xử lý Tồn kho (Inventory Management) trong Hệ thống:**
> - **Kiểm tra khi tạo đơn:** Hệ thống (ở giao diện Tạo Đơn Hàng) chỉ *kiểm tra (validate)* xem số lượng khách đặt có nhỏ hơn hoặc bằng số lượng tồn kho hiện tại hay không để ngăn chặn lỗi nhập liệu.
> - **Thời điểm Trừ Tồn Kho (Deduction):** Tồn kho KHÔNG bị trừ ngay khi nhân viên Sale vừa tạo đơn (đơn ở trạng thái `Pending`). Tồn kho chỉ chính thức bị trừ khi Quản lý (Manager) **Duyệt đơn (Approve)**. Thiết kế này (thay vì trừ realtime lúc đặt đơn) giúp doanh nghiệp tránh tình trạng bị "giam hàng" do các đơn hàng rác/ảo chưa được kiểm chứng.
> - **Hoàn Tồn Kho (Restoration):** Nếu một đơn hàng đang ở trạng thái `Approved` bị Hủy (Cancel), hệ thống sẽ tự động cộng lại (hoàn trả) số lượng hàng vào kho để đảm bảo không thất thoát dữ liệu.

## Flow 2: Quy trình Import Dữ liệu ban đầu (Data Migration Flow)

Quy trình áp dụng khi triển khai hệ thống (Implementation) nhằm đẩy dữ liệu Master (Khách hàng, Sản phẩm) vào database.

```mermaid
flowchart TD
    A[Chuẩn bị file Excel/CSV theo Template] --> B[Upload file lên hệ thống]
    B --> C[Hệ thống kiểm tra định dạng file]
    C -->|Sai định dạng| D[Báo lỗi định dạng]
    C -->|Đúng định dạng| E[Validate tính hợp lệ của Dữ liệu]
    
    E --> F{Dữ liệu hợp lệ?}
    F -->|Có lỗi| G[Hiển thị danh sách dòng lỗi để người dùng sửa]
    F -->|Hợp lệ toàn bộ| H[Insert/Lưu dữ liệu vào Database]
    
    H --> I[Hiển thị thông báo Import thành công]
```
