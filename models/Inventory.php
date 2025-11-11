<?php
require_once __DIR__ . '/../db.php';

class Inventory {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả tồn kho
    public function getAll() {
        $sql = "SELECT i.*, p.product_name, p.retail_price FROM inventory i 
                LEFT JOIN products p ON i.product_id = p.product_id 
                ORDER BY i.inventory_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy tồn kho theo ID
    public function getById($inventory_id) {
        $sql = "SELECT i.*, p.product_name FROM inventory i 
                LEFT JOIN products p ON i.product_id = p.product_id 
                WHERE i.inventory_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $inventory_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy tồn kho theo sản phẩm
    public function getByProduct($product_id) {
        $sql = "SELECT * FROM inventory WHERE product_id = ? ORDER BY size, color";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy tồn kho theo sản phẩm, size và màu
    public function getByProductSizeColor($product_id, $size, $color) {
        $sql = "SELECT * FROM inventory WHERE product_id = ? AND size = ? AND color = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $product_id, $size, $color);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Thêm tồn kho mới
    public function create($product_id, $size, $color, $quantity, $min_threshold = 5) {
        $sql = "INSERT INTO inventory (product_id, size, color, quantity, min_threshold) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issii", $product_id, $size, $color, $quantity, $min_threshold);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Cập nhật tồn kho
    public function update($inventory_id, $quantity, $min_threshold) {
        $sql = "UPDATE inventory SET quantity = ?, min_threshold = ? WHERE inventory_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iii", $quantity, $min_threshold, $inventory_id);
        return $stmt->execute();
    }
    
    // Cập nhật số lượng tồn kho (tăng/giảm)
    public function updateQuantity($inventory_id, $quantity_change) {
        $sql = "UPDATE inventory SET quantity = quantity + ? WHERE inventory_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $quantity_change, $inventory_id);
        return $stmt->execute();
    }
    
    // Xóa tồn kho
    public function delete($inventory_id) {
        $sql = "DELETE FROM inventory WHERE inventory_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $inventory_id);
        return $stmt->execute();
    }
    
    // Lấy sản phẩm sắp hết hàng
    public function getLowStock() {
        $sql = "SELECT i.*, p.product_name FROM inventory i 
                LEFT JOIN products p ON i.product_id = p.product_id 
                WHERE i.quantity <= i.min_threshold 
                ORDER BY i.quantity ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Kiểm tra tồn kho có đủ không
    public function checkAvailability($product_id, $size, $color, $required_quantity) {
        $inventory = $this->getByProductSizeColor($product_id, $size, $color);
        if ($inventory && $inventory['quantity'] >= $required_quantity) {
            return true;
        }
        return false;
    }
    
    // Lấy tổng giá trị tồn kho
    public function getTotalValue() {
        $sql = "SELECT SUM(i.quantity * p.import_price) as total_value 
                FROM inventory i 
                LEFT JOIN products p ON i.product_id = p.product_id";
        $result = $this->conn->query($sql);
        $row = $result->fetch_assoc();
        return $row['total_value'] ?? 0;
    }
}
?>
