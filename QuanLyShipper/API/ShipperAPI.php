<?php
require_once __DIR__ . '/../CONFIG/db.php';
require_once __DIR__ . '/../DAL/ShipperDAL.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $dal = new ShipperDAL($pdo);

    try {
        if ($action === 'add') {
            $name = $_POST['shipper_name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $vehicle = $_POST['vehicle'] ?? 'Xe máy';
            $status = $_POST['status'] ?? 'active';
            $area = $_POST['area'] ?? '';

            if (empty($name) || empty($phone)) {
                echo json_encode(["status" => "error", "message" => "Vui lòng nhập đầy đủ tên và số điện thoại!"]);
                exit;
            }

            $result = $dal->addShipper($name, $phone, $vehicle, $status, $area);
            if ($result) {
                echo json_encode(["status" => "success", "message" => "Thêm người vận chuyển thành công!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Không thể thêm dữ liệu."]);
            }
            exit;
        } elseif ($action === 'update') {
            $id = $_POST['shipper_id'] ?? '';
            $name = $_POST['shipper_name'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $vehicle = $_POST['vehicle'] ?? 'Xe máy';
            $status = $_POST['status'] ?? 'active';
            $area = $_POST['area'] ?? '';

            if (empty($id) || empty($name) || empty($phone)) {
                echo json_encode(["status" => "error", "message" => "Thiếu thông tin để cập nhật!"]);
                exit;
            }

            $result = $dal->updateShipper($id, $name, $phone, $vehicle, $status, $area);
            if ($result) {
                echo json_encode(["status" => "success", "message" => "Cập nhật thông tin shipper thành công!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Cập nhật dữ liệu thất bại."]);
            }
            exit;
        } elseif ($action === 'delete') {
            $id = $_POST['shipper_id'] ?? '';
            if (empty($id)) {
                echo json_encode(["status" => "error", "message" => "Thiếu ID người vận chuyển cần xóa!"]);
                exit;
            }

            $result = $dal->deleteShipper($id);
            if ($result) {
                echo json_encode(["status" => "success", "message" => "Xóa người vận chuyển thành công!"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Xóa dữ liệu thất bại."]);
            }
            exit;
        } elseif ($action === 'get_delivered_orders') {
            $id = $_POST['shipper_id'] ?? '';
            if (empty($id)) {
                echo json_encode(["status" => "error", "message" => "Thiếu ID người vận chuyển!"]);
                exit;
            }

            $orders = $dal->getShipperDeliveredOrders($id);
            echo json_encode(["status" => "success", "orders" => $orders]);
            exit;
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Lỗi hệ thống: " . $e->getMessage()]);
        exit;
    }
}
?>
