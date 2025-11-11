<?php
require_once __DIR__ . '/../db.php';

class ProductImage {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả hình ảnh
    public function getAll() {
        $sql = "SELECT pi.*, p.product_name FROM product_images pi 
                LEFT JOIN products p ON pi.product_id = p.product_id 
                ORDER BY pi.image_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy hình ảnh theo ID
    public function getById($image_id) {
        $sql = "SELECT * FROM product_images WHERE image_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $image_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy hình ảnh theo sản phẩm
    public function getByProduct($product_id) {
        $sql = "SELECT * FROM product_images WHERE product_id = ? ORDER BY image_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Thêm hình ảnh mới
    public function create($product_id, $image_url) {
        $sql = "INSERT INTO product_images (product_id, image_url) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $product_id, $image_url);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Cập nhật hình ảnh
    public function update($image_id, $image_url) {
        $sql = "UPDATE product_images SET image_url = ? WHERE image_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $image_url, $image_id);
        return $stmt->execute();
    }
    
    // Xóa hình ảnh
    public function delete($image_id) {
        $sql = "DELETE FROM product_images WHERE image_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $image_id);
        return $stmt->execute();
    }
    
    // Xóa tất cả hình ảnh của sản phẩm
    public function deleteByProduct($product_id) {
        $sql = "DELETE FROM product_images WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        return $stmt->execute();
    }
}
?>
