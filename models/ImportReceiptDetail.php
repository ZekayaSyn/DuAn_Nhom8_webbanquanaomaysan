<?php
require_once __DIR__ . '/../db.php';

class ImportReceiptDetail {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả chi tiết phiếu nhập
    public function getAll() {
        $sql = "SELECT ird.*, ir.import_date, p.product_name 
                FROM import_receipt_details ird 
                LEFT JOIN import_receipts ir ON ird.receipt_id = ir.receipt_id 
                LEFT JOIN products p ON ird.product_id = p.product_id 
                ORDER BY ird.id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy chi tiết phiếu nhập theo ID
    public function getById($id) {
        $sql = "SELECT ird.*, p.product_name, p.size, p.color 
                FROM import_receipt_details ird 
                LEFT JOIN products p ON ird.product_id = p.product_id 
                WHERE ird.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy chi tiết theo phiếu nhập
    public function getByReceipt($receipt_id) {
        $sql = "SELECT ird.*, p.product_name, p.size, p.color 
                FROM import_receipt_details ird 
                LEFT JOIN products p ON ird.product_id = p.product_id 
                WHERE ird.receipt_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $receipt_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Thêm chi tiết phiếu nhập
    public function create($receipt_id, $product_id, $quantity, $import_price) {
        $sql = "INSERT INTO import_receipt_details (receipt_id, product_id, quantity, import_price) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiid", $receipt_id, $product_id, $quantity, $import_price);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Cập nhật chi tiết phiếu nhập
    public function update($id, $quantity, $import_price) {
        $sql = "UPDATE import_receipt_details SET quantity = ?, import_price = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idi", $quantity, $import_price, $id);
        return $stmt->execute();
    }
    
    // Xóa chi tiết phiếu nhập
    public function delete($id) {
        $sql = "DELETE FROM import_receipt_details WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
    
    // Xóa tất cả chi tiết của phiếu nhập
    public function deleteByReceipt($receipt_id) {
        $sql = "DELETE FROM import_receipt_details WHERE receipt_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $receipt_id);
        return $stmt->execute();
    }
    
    // Tính tổng tiền của phiếu nhập
    public function calculateReceiptTotal($receipt_id) {
        $sql = "SELECT SUM(quantity * import_price) as total FROM import_receipt_details WHERE receipt_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $receipt_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
    
    // Lấy sản phẩm nhập nhiều nhất
    public function getMostImported($limit = 10) {
        $sql = "SELECT p.product_id, p.product_name, SUM(ird.quantity) as total_imported, 
                SUM(ird.quantity * ird.import_price) as total_cost 
                FROM import_receipt_details ird 
                LEFT JOIN products p ON ird.product_id = p.product_id 
                GROUP BY p.product_id, p.product_name 
                ORDER BY total_imported DESC 
                LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
