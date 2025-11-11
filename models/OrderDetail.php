<?php
require_once __DIR__ . '/../db.php';

class OrderDetail {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả chi tiết đơn hàng
    public function getAll() {
        $sql = "SELECT od.*, o.order_date, p.product_name 
                FROM order_details od 
                LEFT JOIN orders o ON od.order_id = o.order_id 
                LEFT JOIN products p ON od.product_id = p.product_id 
                ORDER BY od.id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy chi tiết đơn hàng theo ID
    public function getById($id) {
        $sql = "SELECT od.*, p.product_name, p.size, p.color 
                FROM order_details od 
                LEFT JOIN products p ON od.product_id = p.product_id 
                WHERE od.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy chi tiết theo đơn hàng
    public function getByOrder($order_id) {
        $sql = "SELECT od.*, p.product_name, p.size, p.color 
                FROM order_details od 
                LEFT JOIN products p ON od.product_id = p.product_id 
                WHERE od.order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Thêm chi tiết đơn hàng
    public function create($order_id, $product_id, $quantity, $price) {
        $sql = "INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiid", $order_id, $product_id, $quantity, $price);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Cập nhật chi tiết đơn hàng
    public function update($id, $quantity, $price) {
        $sql = "UPDATE order_details SET quantity = ?, price = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idi", $quantity, $price, $id);
        return $stmt->execute();
    }
    
    // Xóa chi tiết đơn hàng
    public function delete($id) {
        $sql = "DELETE FROM order_details WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Xóa tất cả chi tiết của đơn hàng
    public function deleteByOrder($order_id) {
        $sql = "DELETE FROM order_details WHERE order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        return $stmt->execute();
    }
    
    // Tính tổng tiền của đơn hàng
    public function calculateOrderTotal($order_id) {
        $sql = "SELECT SUM(quantity * price) as total FROM order_details WHERE order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
    
    // Lấy sản phẩm bán chạy
    public function getBestSellers($limit = 10) {
        $sql = "SELECT p.product_id, p.product_name, SUM(od.quantity) as total_sold, 
                SUM(od.quantity * od.price) as revenue 
                FROM order_details od 
                LEFT JOIN products p ON od.product_id = p.product_id 
                LEFT JOIN orders o ON od.order_id = o.order_id 
                WHERE o.status = 'Đã thanh toán' 
                GROUP BY p.product_id, p.product_name 
                ORDER BY total_sold DESC 
                LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
