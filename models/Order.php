<?php
require_once __DIR__ . '/../db.php';

class Order {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả đơn hàng
    public function getAll() {
        $sql = "SELECT o.*, c.full_name as customer_name, u.full_name as user_name 
                FROM orders o 
                LEFT JOIN customers c ON o.customer_id = c.customer_id 
                LEFT JOIN users u ON o.user_id = u.user_id 
                ORDER BY o.order_date DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy đơn hàng theo ID
    public function getById($order_id) {
        $sql = "SELECT o.*, c.full_name as customer_name, c.phone as customer_phone, 
                c.address as customer_address, u.full_name as user_name 
                FROM orders o 
                LEFT JOIN customers c ON o.customer_id = c.customer_id 
                LEFT JOIN users u ON o.user_id = u.user_id 
                WHERE o.order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy đơn hàng theo khách hàng
    public function getByCustomer($customer_id) {
        $sql = "SELECT o.*, u.full_name as user_name 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.user_id 
                WHERE o.customer_id = ? 
                ORDER BY o.order_date DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Thêm đơn hàng mới
    public function create($customer_id, $user_id, $total_amount, $status = 'Đang xử lý') {
        $sql = "INSERT INTO orders (customer_id, user_id, total_amount, status) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iids", $customer_id, $user_id, $total_amount, $status);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Cập nhật đơn hàng
    public function update($order_id, $customer_id, $total_amount, $status) {
        $sql = "UPDATE orders SET customer_id = ?, total_amount = ?, status = ? WHERE order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idsi", $customer_id, $total_amount, $status, $order_id);
        return $stmt->execute();
    }
    
    // Cập nhật trạng thái đơn hàng
    public function updateStatus($order_id, $status) {
        $sql = "UPDATE orders SET status = ? WHERE order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $order_id);
        return $stmt->execute();
    }
    
    // Xóa đơn hàng
    public function delete($order_id) {
        // Xóa chi tiết đơn hàng trước
        $sql = "DELETE FROM order_details WHERE order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        
        // Xóa đơn hàng
        $sql = "DELETE FROM orders WHERE order_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        return $stmt->execute();
    }
    
    // Lấy đơn hàng theo trạng thái
    public function getByStatus($status) {
        $sql = "SELECT o.*, c.full_name as customer_name, u.full_name as user_name 
                FROM orders o 
                LEFT JOIN customers c ON o.customer_id = c.customer_id 
                LEFT JOIN users u ON o.user_id = u.user_id 
                WHERE o.status = ? 
                ORDER BY o.order_date DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy đơn hàng với chi tiết
    public function getWithDetails($order_id) {
        $order = $this->getById($order_id);
        if ($order) {
            $sql = "SELECT od.*, p.product_name, p.size, p.color 
                    FROM order_details od 
                    LEFT JOIN products p ON od.product_id = p.product_id 
                    WHERE od.order_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $order['details'] = $result->fetch_all(MYSQLI_ASSOC);
        }
        return $order;
    }
    
    // Thống kê doanh thu theo ngày
    public function getRevenueByDate($start_date, $end_date) {
        $sql = "SELECT DATE(order_date) as date, SUM(total_amount) as revenue, COUNT(*) as order_count 
                FROM orders 
                WHERE status = 'Đã thanh toán' AND order_date BETWEEN ? AND ? 
                GROUP BY DATE(order_date) 
                ORDER BY date";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy tổng doanh thu
    public function getTotalRevenue($start_date = null, $end_date = null) {
        if ($start_date && $end_date) {
            $sql = "SELECT SUM(total_amount) as total FROM orders WHERE status = 'Đã thanh toán' AND order_date BETWEEN ? AND ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ss", $start_date, $end_date);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $sql = "SELECT SUM(total_amount) as total FROM orders WHERE status = 'Đã thanh toán'";
            $result = $this->conn->query($sql);
        }
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}
?>
