<?php
require_once __DIR__ . '/../db.php';

class Category {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả danh mục
    public function getAll() {
        $sql = "SELECT * FROM categories ORDER BY category_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy danh mục theo ID
    public function getById($category_id) {
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Thêm danh mục mới
    public function create($category_name, $description) {
        $sql = "INSERT INTO categories (category_name, description) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $category_name, $description);
        return $stmt->execute();
    }
    
    // Cập nhật danh mục
    public function update($category_id, $category_name, $description) {
        $sql = "UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $category_name, $description, $category_id);
        return $stmt->execute();
    }
    
    // Xóa danh mục
    public function delete($category_id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $category_id);
        return $stmt->execute();
    }
    
    // Đếm số sản phẩm trong danh mục
    public function countProducts($category_id) {
        $sql = "SELECT COUNT(*) as total FROM products WHERE category_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'];
    }
}
?>
