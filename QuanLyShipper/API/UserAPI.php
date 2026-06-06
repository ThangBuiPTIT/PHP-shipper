<?php
require_once __DIR__ . '/../CONFIG/db.php';
require_once __DIR__ . '/../DAL/UserDAL.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST'){
    $action = $_POST['action'] ?? '';
    $dal = new UserDAL($pdo);

    try{
        if ($action === 'login') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            $user = $dal->checkLogin($username, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Đăng nhập thành công!',
                    'redirect' => 'shippers.php'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Sai tên đăng nhập hoặc mật khẩu!'
                ]);
            }
            exit;
        }
        elseif ($action === 'register') {
            $username = $_POST['username'] ?? '';
            $fullname = $_POST['fullname'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm'] ?? '';

            if ($password !== $confirm) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Mật khẩu xác nhận không khớp!'
                ]);
                exit;
            }

            try {
                $result = $dal->addUser($username, $email, $password, $fullname, 'employee');
                if ($result) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Đăng ký thành công! Vui lòng đăng nhập.'
                    ]);
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'Đăng ký thất bại. Vui lòng thử lại sau.'
                    ]);
                }
            } catch (Exception $e) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Tên đăng nhập hoặc Email có thể đã tồn tại!'
                ]);
            }
            exit;
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Lỗi: " . $e->getMessage()]);
        exit;
    }
}
?>
