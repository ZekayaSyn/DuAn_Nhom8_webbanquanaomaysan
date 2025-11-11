<?php
require_once __DIR__ . '/../db.php';

class Product {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả sản phẩm
    public function getAll() {
        $sql = "SELECT p.*, c.category_name, pi.image_url FROM products p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN product_images pi ON p.product_id = pi.product_id
                GROUP BY p.product_id
                ORDER BY p.product_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy sản phẩm theo ID
    public function getById($product_id) {
        $sql = "SELECT p.*, c.category_name FROM products p 
                LEFT JOIN categories c ON p.category_id = c.category_id 
                WHERE p.product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy sản phẩm theo danh mục
    public function getByCategory($category_id) {
        $sql = "SELECT p.*, c.category_name, pi.image_url FROM products p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN product_images pi ON p.product_id = pi.product_id
                WHERE p.category_id = ?
                GROUP BY p.product_id
                ORDER BY p.product_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $category_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Thêm sản phẩm mới
    public function create($category_id, $product_name, $size, $color, $material, $unit, $import_price, $retail_price, $description, $status = 'Đang bán') {
        $sql = "INSERT INTO products (category_id, product_name, size, color, material, unit, import_price, retail_price, description, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssssddss", $category_id, $product_name, $size, $color, $material, $unit, $import_price, $retail_price, $description, $status);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Cập nhật sản phẩm
    public function update($product_id, $category_id, $product_name, $size, $color, $material, $unit, $import_price, $retail_price, $description, $status) {
        $sql = "UPDATE products SET category_id = ?, product_name = ?, size = ?, color = ?, material = ?, unit = ?,
                import_price = ?, retail_price = ?, description = ?, status = ?
                WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssssddssi", $category_id, $product_name, $size, $color, $material, $unit, $import_price, $retail_price, $description, $status, $product_id);
        return $stmt->execute();
    }
    
    // Cập nhật trạng thái sản phẩm
    public function updateStatus($product_id, $status) {
        $sql = "UPDATE products SET status = ? WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $status, $product_id);
        return $stmt->execute();
    }
    
    // Xóa sản phẩm
    public function delete($product_id) {
        $sql = "DELETE FROM products WHERE product_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $product_id);
        return $stmt->execute();
    }
    
    // Tìm kiếm sản phẩm
    public function search($keyword) {
        $sql = "SELECT p.*, c.category_name, pi.image_url FROM products p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN product_images pi ON p.product_id = pi.product_id
                WHERE p.product_name LIKE ? OR p.color LIKE ? OR p.material LIKE ?
                GROUP BY p.product_id
                ORDER BY p.product_id";
        $stmt = $this->conn->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->bind_param("sss", $search, $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy sản phẩm đang bán
    public function getActive() {
        $sql = "SELECT p.*, c.category_name, pi.image_url FROM products p
                LEFT JOIN categories c ON p.category_id = c.category_id
                LEFT JOIN product_images pi ON p.product_id = pi.product_id
                WHERE p.status = 'Đang bán'
                GROUP BY p.product_id
                ORDER BY p.product_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy sản phẩm với hình ảnh
    public function getWithImages($product_id) {
        $product = $this->getById($product_id);
        if ($product) {
            $sql = "SELECT * FROM product_images WHERE product_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $product['images'] = $result->fetch_all(MYSQLI_ASSOC);
        }
        return $product;
    }
}
?>
