<?php
class ShipperDAL
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Lấy danh sách toàn bộ shipper
    public function getShippers()
    {
        return $this->pdo->query("SELECT * FROM shippers ORDER BY shipper_id DESC")->fetchAll();
    }

    // Lấy thông tin shipper cụ thể bằng ID
    public function getShipperById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM shippers WHERE shipper_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Thêm shipper mới
    public function addShipper($name, $phone, $vehicle, $status, $area)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO shippers (shipper_name, phone, vehicle, status, area) 
            VALUES (?, ?, ?, ?, ?)
        ");
        return $stmt->execute([$name, $phone, $vehicle, $status, $area]);
    }

    // Cập nhật thông tin shipper
    public function updateShipper($id, $name, $phone, $vehicle, $status, $area)
    {
        $stmt = $this->pdo->prepare("
            UPDATE shippers 
            SET shipper_name = ?, phone = ?, vehicle = ?, status = ?, area = ? 
            WHERE shipper_id = ?
        ");
        return $stmt->execute([$name, $phone, $vehicle, $status, $area, $id]);
    }

    // Xóa shipper
    public function deleteShipper($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM shippers WHERE shipper_id = ?");
        return $stmt->execute([$id]);
    }

    // Lấy danh sách các đơn hàng đã giao (hoàn thành) của shipper kèm chi tiết sản phẩm và khách hàng
    public function getShipperDeliveredOrders($shipperId)
    {
        $stmt = $this->pdo->prepare("
            SELECT o.order_id, o.order_date, o.status,
                   c.customer_name, c.phone AS customer_phone, c.address AS customer_address,
                   od.quantity, od.unit_price, p.product_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.customer_id
            JOIN order_details od ON o.order_id = od.order_id
            JOIN products p ON od.product_id = p.product_id
            WHERE o.shipper_id = ? AND o.status = 'Đã hoàn thành'
            ORDER BY o.order_date DESC
        ");
        $stmt->execute([$shipperId]);
        $rows = $stmt->fetchAll();

        $orders = [];
        foreach ($rows as $row) {
            $orderId = $row['order_id'];
            if (!isset($orders[$orderId])) {
                $orders[$orderId] = [
                    'order_id' => $orderId,
                    'order_date' => $row['order_date'],
                    'status' => $row['status'],
                    'customer_name' => $row['customer_name'] ?? 'Khách vãng lai',
                    'customer_phone' => $row['customer_phone'] ?? '',
                    'customer_address' => $row['customer_address'] ?? 'Không rõ địa chỉ',
                    'total_amount' => 0,
                    'items' => []
                ];
            }
            $subtotal = $row['quantity'] * $row['unit_price'];
            $orders[$orderId]['items'][] = [
                'product_name' => $row['product_name'],
                'quantity' => $row['quantity'],
                'unit_price' => (float)$row['unit_price'],
                'subtotal' => (float)$subtotal
            ];
            $orders[$orderId]['total_amount'] += $subtotal;
        }
        return array_values($orders);
    }
}
?>
