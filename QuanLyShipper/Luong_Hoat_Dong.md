# TÀI LIỆU LUỒNG HOẠT ĐỘNG CỦA HỆ THỐNG QUẢN LÝ SHIPPER

Tài liệu này trình bày chi tiết luồng luân chuyển dữ liệu và các kịch bản hoạt động của ứng dụng **QuanLyShipper**, giúp lập trình viên hiểu rõ cơ chế tương tác giữa Client (Trình duyệt) và Server (Mã nguồn PHP & Cơ sở dữ liệu MySQL).

---

## 📐 1. Mô hình Kiến trúc Luồng Dữ liệu
Hệ thống được phát triển theo mô hình tách biệt lớp dữ liệu và giao diện, cụ thể:
1.  **Frontend (Client)**: Trình duyệt hiển thị HTML/CSS và chạy mã JavaScript (sử dụng AJAX thông qua API `fetch`).
2.  **API (Controller - Server)**: Tiếp nhận yêu cầu HTTP POST, kiểm tra hành động (`action`) và dữ liệu đầu vào.
3.  **DAL (Data Access Layer - Server)**: Lớp trung gian thực thi các câu lệnh SQL an toàn thông qua PDO prepared statement.
4.  **Database (MySQL)**: Nơi lưu trữ thông tin thực tế của người dùng, shipper, đơn hàng, khách hàng và sản phẩm.

---

## 📊 2. Sơ đồ Luồng Hoạt Động Tổng Quát (Mermaid Diagram)

```mermaid
sequenceDiagram
    autonumber
    actor User as Người dùng
    participant Client as Trình duyệt (HTML/JS)
    participant API as Bộ xử lý API (PHP)
    participant DAL as Lớp dữ liệu DAL (PHP)
    participant DB as Cơ sở dữ liệu (MySQL)

    %% Luồng đăng nhập
    Note over User, DB: LUỒNG ĐĂNG NHẬP & BẢO MẬT
    User->>Client: Nhập tài khoản & Submit form
    Client->>API: Gửi POST AJAX (UserAPI.php?action=login)
    API->>DAL: Gọi hàm checkLogin($username, $password)
    DAL->>DB: Thực thi: SELECT * FROM users WHERE username = ?
    DB-->>DAL: Trả về bản ghi User
    DAL->>DAL: Kiểm tra mật khẩu (password_verify)
    DAL-->>API: Trả về kết quả xác thực (true/false)
    alt Đăng nhập thành công
        API->>API: Thiết lập $_SESSION cho User
        API-->>Client: Trả về JSON {status: "success", redirect: "shippers.php"}
        Client->>Client: Chuyển hướng sang trang shippers.php
    else Sai thông tin
        API-->>Client: Trả về JSON {status: "error", message: "..."}
        Client-->>User: Hiển thị thông báo lỗi (Alert)
    end

    %% Luồng hiển thị dashboard
    Note over User, DB: LUỒNG TẢI TRANG CHÍNH & THỐNG KÊ
    Client->>API: Tải trang shippers.php (yêu cầu session hợp lệ)
    API->>DAL: Khởi tạo ShipperDAL và gọi getShippers()
    DAL->>DB: Thực thi: SELECT * FROM shippers ORDER BY shipper_id DESC
    DB-->>DAL: Trả về danh sách shippers
    DAL-->>API: Trả về mảng dữ liệu shippers
    API->>API: Tính toán thống kê (Tổng số, rảnh, bận)
    API-->>Client: Trả về HTML chứa dữ liệu và các chỉ số thống kê
    Client-->>User: Hiển thị bảng danh sách Shipper và Thống kê trực quan
```

---

## 🔄 3. Chi Tiết Luồng Hoạt Động Của Từng Nghiệp Vụ

### Luồng 1: Đăng nhập & Đăng ký hệ thống
*   **Bước 1**: Người dùng truy cập `login.php`. Hệ thống kiểm tra xem có `session` đăng nhập cũ chưa. Nếu đã đăng nhập, tự động chuyển hướng sang `shippers.php`.
*   **Bước 2**: Người dùng điền thông tin đăng nhập/đăng ký rồi bấm nút gửi form.
*   **Bước 3**: Sự kiện `onsubmit` kích hoạt JavaScript chặn reload trang, đóng gói dữ liệu qua `FormData` và dùng `fetch()` gửi lên `API/UserAPI.php`.
*   **Bước 4**: `UserAPI.php` phân loại hành động:
    *   **Đăng ký (`register`)**: Gọi `UserDAL->addUser()`. `UserDAL` mã hóa mật khẩu bằng `password_hash` rồi chèn vào MySQL. API phản hồi lại JSON thành công. Trình duyệt nhận được phản hồi sẽ tự động chuyển khung nhìn (UI) về form đăng nhập.
    *   **Đăng nhập (`login`)**: Gọi `UserDAL->checkLogin()`. Nếu trùng khớp, thông tin nhân viên sẽ được gán vào `$_SESSION` và phản hồi JSON thành công kèm địa chỉ chuyển hướng. Trình duyệt nhận được phản hồi sẽ chuyển hướng người dùng sang `shippers.php`.

---

### Luồng 2: Hiển thị Trang Quản lý & Tính toán Thống kê
*   **Bước 1**: Người dùng truy cập `shippers.php`.
*   **Bước 2**: Mã PHP chạy trên server kiểm tra quyền truy cập thông qua biến session `$_SESSION['user_id']`. Nếu chưa đăng nhập, lập tức chuyển hướng về `login.php` bằng câu lệnh điều hướng header.
*   **Bước 3**: Server khởi tạo `ShipperDAL` và gọi phương thức `getShippers()`.
*   **Bước 4**: Cơ sở dữ liệu trả về mảng dữ liệu chứa toàn bộ các shippers.
*   **Bước 5**: PHP duyệt qua mảng dữ liệu này, thực hiện đếm tổng số shipper, đếm số shipper có trạng thái hoạt động rảnh (`active`) và bận giao hàng (`busy`).
*   **Bước 6**: Server kết xuất dữ liệu này vào mã nguồn HTML (đặt vào các thẻ thống kê và các hàng của bảng) rồi phản hồi về cho trình duyệt hiển thị tới người dùng.

---

### Luồng 3: Tìm kiếm Shipper thời gian thực (Real-time Filter)
*   **Bước 1**: Người dùng nhập tên shipper cần tìm vào ô tìm kiếm.
*   **Bước 2**: Mỗi ký tự nhập vào sẽ kích hoạt sự kiện `oninput` và gọi hàm JavaScript `filterShippers()`.
*   **Bước 3**: Hàm JavaScript tiến hành đọc giá trị trong ô tìm kiếm, chuyển đổi về chữ thường, sau đó duyệt qua toàn bộ các hàng của bảng (`#shipperTableBody tr.category-row`).
*   **Bước 4**: JavaScript trích xuất chuỗi họ tên trong cột "Họ và tên" của từng hàng:
    *   Nếu họ tên chứa từ khóa tìm kiếm: Giữ nguyên hiển thị (`row.style.display = ''`).
    *   Nếu không chứa từ khóa: Ẩn hàng đó đi (`row.style.display = 'none'`).
*   **Bước 5**: Nếu duyệt qua toàn bộ bảng mà không có hàng nào thỏa mãn, JavaScript sẽ tự động chèn thêm một hàng thông báo "Không tìm thấy shipper nào trùng khớp" để phản hồi trực quan cho người dùng.

---

### Luồng 4: Thêm Shipper mới
*   **Bước 1**: Người dùng bấm nút "Thêm Shipper Mới".
*   **Bước 2**: JavaScript mở hộp thoại Modal `addModal`, xóa trắng các trường thông tin cũ và tự động focus con trỏ vào ô nhập họ tên.
*   **Bước 3**: Người dùng điền thông tin và bấm nút "Thêm Shipper".
*   **Bước 4**: JavaScript xác thực nhanh dữ liệu (không được để trống tên và số điện thoại), sau đó tạo yêu cầu HTTP POST AJAX gửi đến `API/ShipperAPI.php` với tham số `action = 'add'`.
*   **Bước 5**: `ShipperAPI.php` tiếp nhận dữ liệu, gọi `ShipperDAL->addShipper()` để chạy câu lệnh INSERT vào CSDL.
*   **Bước 6**: MySQL lưu trữ dữ liệu và API phản hồi kết quả JSON về client.
*   **Bước 7**: Trình duyệt nhận phản hồi, hiển thị thông báo thành công (Alert), đóng Modal và thực thi `location.reload()` để cập nhật danh sách và các chỉ số thống kê mới.

---

### Luồng 5: Chỉnh sửa thông tin Shipper trực tiếp (Inline-editing)
*   **Bước 1**: Người dùng bấm vào biểu tượng bút chì (Sửa) trên một dòng shipper.
*   **Bước 2**: JavaScript kích hoạt hàm `startEdit(id, ...)` thực hiện:
    *   Tự động tắt chế độ sửa của các dòng khác nếu có (đảm bảo tại một thời điểm chỉ sửa một dòng).
    *   Ẩn các thẻ chứa văn bản thông thường (`display-cell`).
    *   Hiển thị các thẻ input/select chứa dữ liệu hiện tại (`edit-cell`).
*   **Bước 3**: Người dùng thay đổi thông tin (ví dụ: đổi trạng thái sang "Đang bận" hoặc đổi khu vực hoạt động).
*   **Bước 4**: Người dùng bấm nút "Lưu" trên dòng đó.
*   **Bước 5**: JavaScript gọi hàm `saveEdit(id)`, thu thập dữ liệu mới từ các ô input trên dòng đó, kiểm tra tính hợp lệ rồi gửi POST AJAX lên `API/ShipperAPI.php` với tham số `action = 'update'`.
*   **Bước 6**: API gọi `ShipperDAL->updateShipper()` cập nhật dữ liệu vào CSDL và trả về kết quả JSON.
*   **Bước 7**: Trình duyệt nhận JSON thành công, hiển thị thông báo và tải lại trang để hiển thị thông tin mới nhất. (Nếu người dùng bấm "Hủy", JavaScript gọi hàm `cancelEdit(id)` để phục hồi lại trạng thái hiển thị ban đầu mà không có thay đổi nào được lưu).

---

### Luồng 6: Xóa Shipper (Chỉ dành cho Admin)
*   **Bước 1**: Người dùng (với quyền Quản trị viên) bấm vào nút biểu tượng thùng rác (Xóa) trên dòng shipper. (Nút này được ẩn hoàn toàn đối với tài khoản nhân viên thông thường nhờ phân quyền PHP Session).
*   **Bước 2**: Trình duyệt hiển thị hộp thoại xác nhận xác thực `confirm()`.
*   **Bước 3**: Nếu đồng ý, JavaScript gửi yêu cầu POST AJAX lên `API/ShipperAPI.php` với tham số `action = 'delete'` và kèm theo `shipper_id`.
*   **Bước 4**: API tiếp nhận, gọi `ShipperDAL->deleteShipper()` để chạy lệnh SQL DELETE.
*   **Bước 5**: Database thực thi xóa bản ghi. API trả về JSON thành công, trình duyệt hiển thị thông báo và tự động tải lại trang.

---

### Luồng 7: Xem chi tiết và Lịch sử đơn hàng đã giao thành công
Đây là luồng phức tạp nhất trong hệ thống do phải tổng hợp dữ liệu từ nhiều bảng:
*   **Bước 1**: Người dùng bấm biểu tượng mắt (Xem chi tiết) trên dòng của một shipper.
*   **Bước 2**: JavaScript mở hộp thoại Modal `detailsModal`, gắn thông tin cá nhân của shipper lên tiêu đề, hiển thị trạng thái xoay chờ tải dữ liệu (Spinner) và kích hoạt hàm `fetchDeliveredOrders(shipperId)`.
*   **Bước 3**: JavaScript gửi yêu cầu POST AJAX lên `API/ShipperAPI.php` với tham số `action = 'get_delivered_orders'`.
*   **Bước 4**: `ShipperAPI.php` gọi `ShipperDAL->getShipperDeliveredOrders($id)`.
*   **Bước 5**: Lớp DAL thực hiện truy vấn SQL liên kết nhiều bảng (`orders`, `customers`, `order_details`, `products`) để lọc ra các đơn hàng mà shipper này đã giao thành công (`status = 'Đã hoàn thành'`).
*   **Bước 6**: DAL xử lý gộp dữ liệu trùng lặp (nếu đơn hàng chứa nhiều sản phẩm) thành cấu trúc cây phân cấp (mỗi đơn hàng chứa mảng các sản phẩm `items` và tổng tiền `total_amount`), sau đó trả về mảng kết quả cho API để API phản hồi JSON cho trình duyệt.
*   **Bước 7**: Hàm Javascript `renderDeliveredOrders(orders)` tiếp nhận kết quả:
    *   Nếu không có đơn hàng nào: Hiển thị thông báo shipper chưa có lịch sử giao hàng.
    *   Nếu có đơn hàng: Sử dụng vòng lặp xây dựng mã HTML động hiển thị mã đơn hàng, ngày giao, thông tin khách hàng nhận, và một bảng chi tiết danh sách sản phẩm (tên sản phẩm, số lượng, đơn giá, thành tiền).
    *   Tự động cộng dồn doanh thu của tất cả các đơn hàng để tính toán chỉ số "Tổng tiền đã giao" hiển thị trên góc phải của modal.
    *   Chèn toàn bộ HTML này vào khu vực nội dung hiển thị của Modal.

---

### Luồng 8: Đăng xuất
*   **Bước 1**: Người dùng bấm vào nút "Đăng xuất" ở thanh menu bên trái.
*   **Bước 2**: Trình duyệt điều hướng đến trang `logout.php`.
*   **Bước 3**: Server thực hiện hàm `session_destroy()` để xóa sạch toàn bộ thông tin đăng nhập trong phiên làm việc hiện tại của máy chủ.
*   **Bước 4**: Server gửi lệnh chuyển hướng trình duyệt của người dùng quay trở lại trang đăng nhập `login.php`.
