# Hướng Dẫn Cấu Hình Và Chạy Ứng Dụng Trên Trường (Dùng XAMPP)

Tài liệu này hướng dẫn bạn các bước để thiết lập và chạy ứng dụng Quản lý Shipper bằng **XAMPP** khi lên phòng thực hành ở trường.

---

## 🛠️ Bước 1: Khởi động các dịch vụ trên XAMPP
1. Mở phần mềm **XAMPP Control Panel** trên máy tính ở trường.
2. Nhấn nút **Start** ở dòng **Apache** và **MySQL** để kích hoạt máy chủ Web và Cơ sở dữ liệu.
   *(Đảm bảo cả hai chữ Apache và MySQL đều chuyển sang màu xanh lá cây).*

---

## 💾 Bước 2: Import Cơ sở dữ liệu
1. Mở trình duyệt web bất kỳ, truy cập đường dẫn:
   ```text
   http://localhost/phpmyadmin/
   ```
2. Nhấn chọn thẻ **Import** (hoặc **Nhập**) ở menu ngang phía trên cùng.
3. Tại mục **File to import**, chọn **Choose File** (Chọn tệp) và tìm đến tệp tin sau trong thư mục dự án của bạn:
   ```text
   D:\QuanLyShipper\init_db.sql
   ```
4. Kéo xuống cuối trang và nhấn nút **Import** (hoặc **Thực hiện**). 
   *(Hệ thống sẽ tự động xóa CSDL cũ trùng tên nếu có, tạo mới CSDL `quanlysanpham` và import đầy đủ dữ liệu người dùng/shipper/đơn hàng cho bạn).*

---

## ✏️ Bước 3: Cấu hình kết nối CSDL (Đổi mật khẩu trống)
Do XAMPP mặc định sử dụng tài khoản MySQL là `root` với **mật khẩu trống** (trong khi trên máy cá nhân của bạn đang dùng mật khẩu `123456`), bạn cần cập nhật cấu hình kết nối CSDL:

1. Mở tệp tin `CONFIG/db.php` trong thư mục dự án:
   ```text
   D:\QuanLyShipper\CONFIG\db.php
   ```
2. Sửa dòng cấu hình mật khẩu ở dòng số 7:
   * **Trước khi sửa:**
     ```php
     $password = '123456';
     ```
   * **Sau khi sửa (đổi thành mật khẩu trống):**
     ```php
     $password = '';
     ```
3. Nhấn **Ctrl + S** để lưu lại file.

---

## 🚀 Bước 4: Truy cập ứng dụng trên trình duyệt
1. Copy toàn bộ thư mục `QuanLyShipper` đặt vào thư mục `htdocs` của XAMPP (thông thường là `C:\xampp\htdocs\QuanLyShipper`).
2. Mở trình duyệt và truy cập theo đường dẫn sau để bắt đầu sử dụng:
   ```text
   http://localhost/QuanLyShipper/frontend/login.php
   ```
3. Đăng nhập bằng một trong hai tài khoản quản trị/nhân viên có sẵn:
   * **Tài khoản Admin:**
     - Tên đăng nhập: `admin`
     - Mật khẩu: `admin`
   * **Tài khoản Nhân viên:**
     - Tên đăng nhập: `employee`
     - Mật khẩu: `123456`
