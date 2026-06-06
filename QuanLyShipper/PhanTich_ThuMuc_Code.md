# PHÂN TÍCH CHI TIẾT CẤU TRÚC VÀ MÃ NGUỒN DỰ ÁN QUẢN LÝ SHIPPER

Tài liệu này cung cấp cái nhìn chi tiết về sơ đồ thư mục, tác dụng của từng file và phân tích dòng code (logic lập trình) của dự án **QuanLyShipper**.

---

## 📂 Sơ đồ Cấu trúc Thư mục

```text
QuanLyShipper/
├── CONFIG/
│   └── db.php                  # Cấu hình kết nối Cơ sở dữ liệu và session
├── DAL/
│   ├── ShipperDAL.php          # Lớp truy cập cơ sở dữ liệu đối với bảng Shippers
│   └── UserDAL.php             # Lớp truy cập cơ sở dữ liệu đối với bảng Users (Đăng nhập/Đăng ký)
├── API/
│   ├── ShipperAPI.php          # API xử lý yêu cầu AJAX cho nghiệp vụ Shipper
│   └── UserAPI.php             # API xử lý yêu cầu AJAX cho nghiệp vụ Đăng nhập/Đăng ký
├── frontend/
│   ├── login.php               # Giao diện Đăng nhập & Đăng ký (sử dụng AJAX)
│   ├── logout.php              # Xóa phiên làm việc (session) và đăng xuất
│   └── shippers.php            # Giao diện chính Quản lý Shipper (Bảng, Thống kê, Modals)
├── init_db.sql                 # File SQL khởi tạo cơ sở dữ liệu và dữ liệu mẫu
├── style.css                   # File định nghĩa giao diện (CSS) chung cho ứng dụng
└── HuongDan_Setup.md           # Hướng dẫn thiết lập hệ thống ban đầu
```

---

## 🔍 Chi tiết Phân tích Từng File

### 1. `CONFIG/db.php`
*   **Tác dụng**: Cấu hình kết nối Cơ sở dữ liệu và quản lý phiên làm việc. Tất cả các file trong hệ thống cần truy vấn dữ liệu hoặc kiểm tra quyền đăng nhập đều phải nhúng file này vào đầu trang.
*   **Phân tích mã nguồn**:
    *   `session_start();`: Khởi chạy session cho phép lưu trữ thông tin đăng nhập của người dùng (`user_id`, `role`, `username`) xuyên suốt các trang.
    *   Sử dụng lớp **PDO (PHP Data Objects)** để kết nối MySQL:
        *   `$pdo = new PDO(...)`: Khởi tạo đối tượng PDO với chuỗi kết nối sử dụng bảng mã `utf8mb4` nhằm hiển thị tiếng Việt chính xác.
        *   `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION`: Thiết lập chế độ báo lỗi bằng Ngoại lệ (Exception), giúp lập trình viên dễ phát hiện lỗi SQL.
        *   `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`: Mặc định kết quả trả về dưới dạng mảng kết hợp (Associative Array) với khóa là tên cột của bảng trong Database.
    *   Khối `try - catch`: Giúp bắt lỗi kết nối CSDL và hiển thị thông báo thân thiện thay vì làm lộ cấu trúc hệ thống.

---

### 2. `DAL/UserDAL.php`
*   **Tác dụng**: Đóng vai trò là lớp Data Access Layer (DAL) xử lý các truy vấn liên quan đến thực thể người dùng (nhân viên/quản trị viên).
*   **Phân tích mã nguồn**:
    *   Nhận đối tượng kết nối `$pdo` thông qua phương thức khởi tạo (`__construct`).
    *   **Hàm `addUser(...)`**:
        *   Sử dụng cơ chế băm mật khẩu `password_hash($password, PASSWORD_DEFAULT)` bảo mật thông tin người dùng trước khi đưa vào Database.
        *   Sử dụng **Prepared Statement** (`$this->pdo->prepare(...)`) với các tham số ẩn danh `?` để ngăn chặn triệt để tấn công **SQL Injection**.
    *   **Hàm `checkLogin(...)`**:
        *   Tìm kiếm người dùng qua `username`.
        *   Sử dụng hàm `password_verify(...)` kiểm tra xem mật khẩu người dùng nhập có khớp với chuỗi mã hóa trong Database hay không.
        *   Hỗ trợ cơ chế so sánh trực tiếp thô (`$password === $user['password']`) cho phép tương thích với cơ sở dữ liệu cũ/mẫu chưa băm.

---

### 3. `DAL/ShipperDAL.php`
*   **Tác dụng**: Lớp truy cập cơ sở dữ liệu tập trung toàn bộ các câu lệnh SQL liên quan đến nghiệp vụ quản lý người giao hàng (Shipper).
*   **Phân tích mã nguồn**:
    *   **Hàm `getShippers()`**: Truy vấn toàn bộ danh sách shipper, sắp xếp theo ID giảm dần (mới thêm hiển thị lên trước) bằng phương thức `fetchAll()`.
    *   **Hàm `getShipperById($id)`**: Trả về thông tin của 1 shipper cụ thể (sử dụng trong hiển thị hoặc sửa đổi).
    *   **Hàm `addShipper(...)`**: Thêm một bản ghi shipper mới với các thông tin: tên, điện thoại, phương tiện, khu vực, trạng thái.
    *   **Hàm `updateShipper(...)`**: Thực hiện cập nhật thông tin của shipper dựa trên `shipper_id`.
    *   **Hàm `deleteShipper($id)`**: Xóa shipper khỏi Database.
    *   **Hàm `getShipperDeliveredOrders($shipperId)`** (Hàm đặc biệt quan trọng):
        *   Truy vấn danh sách đơn hàng mà shipper đó đã hoàn thành (`status = 'Đã hoàn thành'`).
        *   Sử dụng phép kết nối bảng **`LEFT JOIN customers`** để lấy thông tin khách nhận hàng và **`JOIN order_details`**, **`JOIN products`** lấy danh sách sản phẩm và đơn giá tương ứng trong đơn hàng đó.
        *   Duyệt qua vòng lặp bằng PHP để nhóm dữ liệu: Một đơn hàng có thể có nhiều sản phẩm. Hàm sẽ gộp các sản phẩm có cùng `order_id` vào trong một mảng con `items` và tự động cộng dồn doanh số bằng biến `total_amount`.

---

### 4. `API/UserAPI.php`
*   **Tác dụng**: Đóng vai trò là controller nhận yêu cầu AJAX từ frontend (đăng ký/đăng nhập), xử lý nghiệp vụ thông qua `UserDAL` và trả về kết quả dưới định dạng JSON.
*   **Phân tích mã nguồn**:
    *   `header('Content-Type: application/json')`: Thiết lập kiểu phản hồi của trang luôn là dữ liệu JSON.
    *   Kiểm tra phương thức gửi lên phải là `POST`.
    *   Phân chia hành động dựa trên tham số `action`:
        *   **`action === 'login'`**: Gọi `checkLogin()`. Nếu thành công, tiến hành lưu trữ thông tin đăng nhập vào `$_SESSION` (`user_id`, `username`, `full_name`, `role`) để xác thực trạng thái đăng nhập của client, trả về JSON thành công kèm đường dẫn chuyển hướng (`shippers.php`). Nếu sai, trả về thông báo lỗi.
        *   **`action === 'register'`**: Kiểm tra khớp mật khẩu xác nhận. Gọi phương thức `addUser()` để thêm tài khoản mới. Trả về thông báo thành công hoặc bắt ngoại lệ lỗi (ví dụ: trùng lặp tên tài khoản/email).

---

### 5. `API/ShipperAPI.php`
*   **Tác dụng**: Cung cấp API endpoint để xử lý tất cả các yêu cầu sửa đổi dữ liệu shipper (Thêm, Sửa inline, Xóa, Lấy lịch sử giao hàng).
*   **Phân tích mã nguồn**:
    *   Được thiết kế để chỉ nhận phương thức `POST` và tương tác hoàn toàn bằng AJAX.
    *   Phân loại hành động bằng biến `action`:
        *   **`add`**: Nhận dữ liệu nhập từ form thêm mới, xác thực dữ liệu thô đầu vào (không rỗng tên và điện thoại) và gọi `ShipperDAL->addShipper()`.
        *   **`update`**: Nhận dữ liệu cập nhật từ tính năng sửa trực tiếp (inline) và gọi `ShipperDAL->updateShipper()`.
        *   **`delete`**: Xóa shipper dựa trên `shipper_id` thông qua `ShipperDAL->deleteShipper()`.
        *   **`get_delivered_orders`**: Nhận `shipper_id` từ client, gọi `ShipperDAL->getShipperDeliveredOrders($id)` thu về mảng danh sách đơn hàng đã gộp và trả về cho client hiển thị lên hộp thoại chi tiết.

---

### 6. `frontend/login.php`
*   **Tác dụng**: Trang giao diện đăng nhập và đăng ký tích hợp 2-trong-1 có thiết kế hiện đại, mượt mà và giao tiếp bất đồng bộ (AJAX).
*   **Phân tích mã nguồn**:
    *   **PHP kiểm tra phiên trước**: Nếu tồn tại `$_SESSION['user_id']`, chứng tỏ người dùng đã đăng nhập, hệ thống lập tức chuyển hướng sang `shippers.php` qua lệnh `header("Location: shippers.php");`.
    *   **Giao diện HTML/CSS**: Sử dụng CDN Bootstrap 5, FontAwesome 6, Google Font Inter. CSS tùy biến tạo hiệu ứng chuyển động trượt mượt mà (slide transition) giữa Form Đăng nhập và Form Đăng ký thông qua hàm Javascript `toggleAuth(type)`.
    *   **Hàm Javascript `submitAjaxForm(event, formId)`**:
        *   Sử dụng `event.preventDefault()` để ngăn trình duyệt reload lại toàn bộ trang khi submit form.
        *   Dùng đối tượng `FormData` để tự động đóng gói toàn bộ dữ liệu trong form.
        *   Sử dụng API `fetch()` gửi yêu cầu bất đồng bộ đến `../API/UserAPI.php`.
        *   Nhận kết quả JSON trả về. Nếu thành công sẽ báo Alert và điều hướng trang (đăng nhập) hoặc tự động chuyển form về dạng đăng nhập (đăng ký).

---

### 7. `frontend/shippers.php`
*   **Tác dụng**: Giao diện trang quản trị chính của phân hệ Shipper. Cho phép tìm kiếm, hiển thị số liệu thống kê, xem chi tiết lịch sử giao hàng, và thao tác thêm/sửa/xóa trực tiếp.
*   **Phân tích mã nguồn**:
    *   **Phần kiểm tra đăng nhập (PHP)**: Kiểm tra sự tồn tại của `$_SESSION['user_id']`. Nếu chưa đăng nhập, bắt buộc người dùng quay lại trang `login.php`.
    *   **Tính toán thống kê trực tiếp**: Dùng PHP duyệt qua mảng danh sách `$shippers` để tính toán Tổng số shipper, Số lượng shipper đang rảnh (`active`) và Số lượng đang đi giao hàng (`busy`).
    *   **Phân quyền Quản trị (Admin)**: Chỉ hiển thị nút "Xóa" (`deleteShipper`) đối với những tài khoản đăng nhập có quyền `$_SESSION['role'] === 'admin'`.
    *   **Chế độ Chỉnh sửa Inline (Trực tiếp trên hàng)**:
        *   Mỗi hàng (`<tr>`) được chia làm 2 lớp cột: lớp hiển thị (`display-cell`) và lớp chỉnh sửa (`edit-cell`).
        *   Hàm Javascript `startEdit(id, ...)` sẽ ẩn lớp hiển thị và hiện lớp chỉnh sửa (bao gồm các thẻ `<input>` và `<select>`) của dòng được chọn.
        *   Hàm `saveEdit(id)` thu thập thông tin từ các input trên dòng đó rồi gửi POST AJAX lên `ShipperAPI.php` để lưu trực tiếp mà không làm mất trạng thái của trang.
    *   **Hàm AJAX `fetchDeliveredOrders(shipperId)`**: Gửi yêu cầu lấy lịch sử đơn hàng của shipper. Sau khi nhận kết quả sẽ dựng giao diện động (HTML Template literals) lồng ghép bảng chi tiết sản phẩm của từng đơn hàng đã giao và đưa vào modal xem chi tiết.
    *   **Tìm kiếm thời gian thực (Real-time Filtering)**: Hàm JavaScript `filterShippers()` bắt sự kiện nhập chữ của người dùng, thực hiện ẩn/hiện trực tiếp các dòng trong thẻ `<tbody>` thông qua thuộc tính CSS `display = 'none'` mà không cần gọi lại cơ sở dữ liệu, giúp tăng tốc độ phản hồi.

---

### 8. `frontend/logout.php`
*   **Tác dụng**: Kết thúc phiên làm việc của người dùng hiện tại một cách an toàn.
*   **Phân tích mã nguồn**:
    *   `session_destroy()`: Hủy bỏ hoàn toàn các thông tin liên quan đến Session hiện tại trên máy chủ.
    *   `header('Location: login.php')`: Điều hướng trình duyệt của người dùng trở về trang đăng nhập.

---

### 9. `init_db.sql`
*   **Tác dụng**: Kịch bản khởi tạo cơ sở dữ liệu. Thiết lập cấu trúc bảng `shippers` và chèn các dòng dữ liệu mô phỏng ban đầu nhằm kiểm thử hệ thống.
*   **Phân tích mã nguồn**:
    *   Sử dụng lệnh `CREATE TABLE IF NOT EXISTS` để đảm bảo không ghi đè cấu trúc cũ nếu bảng đã tồn tại.
    *   Thuộc tính `status` được ràng buộc bình luận rõ ràng để lập trình viên hiểu (`active`: hoạt động/rảnh, `busy`: đang đi giao hàng, `inactive`: ngoại tuyến).

---

### 10. `style.css`
*   **Tác dụng**: Định nghĩa hệ màu sắc chuẩn (CSS Variables), kiểu chữ, bố cục của hệ thống (sidebar bên trái, nội dung chính bên phải), kiểu hiển thị bảng, nhãn trạng thái (badges), và hiệu ứng chuyển động mượt mà của các hộp thoại (modal overlays).
