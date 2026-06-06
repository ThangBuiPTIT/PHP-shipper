# Hướng Dẫn Cấu Hình Và Chạy Ứng Dụng Quản Lý Shipper

Thư mục `QuanLyShipper` chứa đầy đủ mã nguồn cho phân hệ quản lý người vận chuyển độc lập nhưng đồng bộ thiết kế với ứng dụng mẫu của bạn. Dưới đây là hướng dẫn cài đặt và sử dụng:

---

## 🛠️ Bước 1: Khởi tạo Cơ sở dữ liệu
1. Mở công cụ quản trị CSDL của bạn (ví dụ: **phpMyAdmin**).
2. Chọn cơ sở dữ liệu `quanlysanpham` (hoặc tạo mới CSDL này nếu chưa có).
3. Import nội dung file [init_db.sql](file:///d:/QuanLyShipper/init_db.sql) vào CSDL này để khởi tạo bảng `shippers` và thêm dữ liệu mẫu.

*Nếu bạn sử dụng dòng lệnh MySQL CLI, hãy chạy:*
```bash
mysql -u root -p quanlysanpham < init_db.sql
```

---

## 📂 Kiến Trúc Thư Mục
Ứng dụng tuân thủ chính xác kiến trúc tách biệt lớp truy cập dữ liệu của bạn:
* `CONFIG/db.php`: Thiết lập kết nối cơ sở dữ liệu PDO và phiên làm việc (Session).
* `DAL/ShipperDAL.php`: Chứa lớp `ShipperDAL` bao gói toàn bộ các câu lệnh SQL CRUD (Select, Insert, Update, Delete) sử dụng Prepared Statement chống lỗi SQL Injection.
* `DAL/UserDAL.php`: Xử lý xác thực tài khoản nhân viên / quản trị viên.
* `API/ShipperAPI.php`: Nhận dữ liệu POST dạng AJAX, gọi các hàm DAL tương ứng và phản hồi dạng JSON.
* `frontend/shippers.php`: Giao diện hiển thị bảng danh sách, các thẻ thống kê trực quan, tích hợp JavaScript AJAX gửi và nhận phản hồi trực tiếp không tải lại trang.
* `frontend/login.php` & `logout.php`: Phục vụ đăng nhập và đăng xuất bảo mật.

---

## 🚀 Bước 2: Chạy Ứng Dụng
1. Đảm bảo dịch vụ Web Server (Apache) và MySQL (trong Laragon, XAMPP, v.v.) đang hoạt động.
2. Truy cập vào trình duyệt theo một trong các đường dẫn sau:
   - **Cách 1 (Sử dụng cổng localhost trực tiếp):**
     ```text
     http://localhost/QuanLyShipper/frontend/login.php
     ```
   - **Cách 2 (Sử dụng tên miền ảo của Laragon):**
     ```text
     http://quanlyshipper.test/frontend/login.php
     ```
3. Đăng nhập bằng tài khoản nhân viên/quản trị viên hiện có trong bảng `users` của bạn.
4. Trình duyệt sẽ chuyển hướng đến trang quản lý: `shippers.php` để bạn trải nghiệm các tính năng Thêm, Sửa trực tiếp (Inline-editing) và Xóa.
