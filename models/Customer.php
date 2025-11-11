<?php
require_once __DIR__ . '/../db.php';

class Customer {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả khách hàng
    public function getAll() {
        $sql = "SELECT * FROM customers ORDER BY customer_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy khách hàng theo ID
    public function getById($customer_id) {
        $sql = "SELECT * FROM customers WHERE customer_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy khách hàng theo số điện thoại
    public function getByPhone($phone) {
        $sql = "SELECT * FROM customers WHERE phone = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Thêm khách hàng mới
    public function create($full_name, $phone, $email, $address) {
        $sql = "INSERT INTO customers (full_name, phone, email, address, points) VALUES (?, ?, ?, ?, 0)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $full_name, $phone, $email, $address);
        return $stmt->execute();
    }
    
    // Cập nhật khách hàng
    public function update($customer_id, $full_name, $phone, $email, $address) {
        $sql = "UPDATE customers SET full_name = ?, phone = ?, email = ?, address = ? WHERE customer_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $full_name, $phone, $email, $address, $customer_id);
        return $stmt->execute();
    }
    
    // Cập nhật điểm tích lũy
    public function updatePoints($customer_id, $points) {
        $sql = "UPDATE customers SET points = points + ? WHERE customer_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $points, $customer_id);
        return $stmt->execute();
    }
    
    // Xóa khách hàng
    public function delete($customer_id) {
        $sql = "DELETE FROM customers WHERE customer_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $customer_id);
        return $stmt->execute();
    }
    
    // Tìm kiếm khách hàng
    public function search($keyword) {
        $sql = "SELECT * FROM customers WHERE full_name LIKE ? OR phone LIKE ? OR email LIKE ? ORDER BY customer_id";
        $stmt = $this->conn->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->bind_param("sss", $search, $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy top khách hàng theo điểm
    public function getTopByPoints($limit = 10) {
        $sql = "SELECT * FROM customers ORDER BY points DESC LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
