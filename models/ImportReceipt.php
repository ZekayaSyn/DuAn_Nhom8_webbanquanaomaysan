<?php
require_once __DIR__ . '/../db.php';

class ImportReceipt {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả phiếu nhập
    public function getAll() {
        $sql = "SELECT ir.*, s.supplier_name 
                FROM import_receipts ir 
                LEFT JOIN suppliers s ON ir.supplier_id = s.supplier_id 
                ORDER BY ir.import_date DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy phiếu nhập theo ID
    public function getById($receipt_id) {
        $sql = "SELECT ir.*, s.supplier_name, s.phone, s.address 
                FROM import_receipts ir 
                LEFT JOIN suppliers s ON ir.supplier_id = s.supplier_id 
                WHERE ir.receipt_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $receipt_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy phiếu nhập theo nhà cung cấp
    public function getBySupplier($supplier_id) {
        $sql = "SELECT * FROM import_receipts WHERE supplier_id = ? ORDER BY import_date DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $supplier_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Thêm phiếu nhập mới
    public function create($supplier_id, $total_amount, $note) {
        $sql = "INSERT INTO import_receipts (supplier_id, total_amount, note) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ids", $supplier_id, $total_amount, $note);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Cập nhật phiếu nhập
    public function update($receipt_id, $supplier_id, $total_amount, $note) {
        $sql = "UPDATE import_receipts SET supplier_id = ?, total_amount = ?, note = ? WHERE receipt_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("idsi", $supplier_id, $total_amount, $note, $receipt_id);
        return $stmt->execute();
    }
    
    // Xóa phiếu nhập
    public function delete($receipt_id) {
        // Xóa chi tiết phiếu nhập trước
        $sql = "DELETE FROM import_receipt_details WHERE receipt_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $receipt_id);
        $stmt->execute();
        
        // Xóa phiếu nhập
        $sql = "DELETE FROM import_receipts WHERE receipt_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $receipt_id);
        return $stmt->execute();
    }
    
    // Lấy phiếu nhập với chi tiết
    public function getWithDetails($receipt_id) {
        $receipt = $this->getById($receipt_id);
        if ($receipt) {
            $sql = "SELECT ird.*, p.product_name, p.size, p.color 
                    FROM import_receipt_details ird 
                    LEFT JOIN products p ON ird.product_id = p.product_id 
                    WHERE ird.receipt_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $receipt_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $receipt['details'] = $result->fetch_all(MYSQLI_ASSOC);
        }
        return $receipt;
    }
    
    // Thống kê nhập hàng theo ngày
    public function getImportByDate($start_date, $end_date) {
        $sql = "SELECT DATE(import_date) as date, SUM(total_amount) as total, COUNT(*) as receipt_count 
                FROM import_receipts 
                WHERE import_date BETWEEN ? AND ? 
                GROUP BY DATE(import_date) 
                ORDER BY date";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy tổng giá trị nhập hàng
    public function getTotalImport($start_date = null, $end_date = null) {
        if ($start_date && $end_date) {
            $sql = "SELECT SUM(total_amount) as total FROM import_receipts WHERE import_date BETWEEN ? AND ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ss", $start_date, $end_date);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $sql = "SELECT SUM(total_amount) as total FROM import_receipts";
            $result = $this->conn->query($sql);
        }
        $row = $result->fetch_assoc();
        return $row['total'] ?? 0;
    }
}
?>
