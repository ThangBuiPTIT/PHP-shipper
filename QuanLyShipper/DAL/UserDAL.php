<?php
class UserDAL {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Thêm nhân viên mới
    public function addUser($username, $email, $password, $fullname = null, $role = 'employee') {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->pdo->prepare("
            INSERT INTO users (username, email, password, full_name, role) 
            VALUES (?, ?, ?, ?, ?)
        ");
        
        return $stmt->execute([$username, $email, $hashedPassword, $fullname, $role]);
    }

    // Xác thực tài khoản đăng nhập
    public function checkLogin($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            // Hỗ trợ cả mật khẩu chưa mã hóa (nếu DB mẫu dùng text thô) và mật khẩu đã băm
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                return $user; 
            }
        }
        return false; 
    }
}
?>
