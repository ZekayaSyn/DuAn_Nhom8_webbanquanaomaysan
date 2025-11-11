<?php
require_once __DIR__ . '/../db.php';

class Supplier {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả nhà cung cấp
    public function getAll() {
        $sql = "SELECT * FROM suppliers ORDER BY supplier_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy nhà cung cấp theo ID
    public function getById($supplier_id) {
        $sql = "SELECT * FROM suppliers WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $supplier_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Thêm nhà cung cấp mới
    public function create($supplier_name, $contact_name, $phone, $email, $address, $note) {
        $sql = "INSERT INTO suppliers (supplier_name, contact_name, phone, email, address, note) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $supplier_name, $contact_name, $phone, $email, $address, $note);
        return $stmt->execute();
    }
    
    // Cập nhật nhà cung cấp
    public function update($supplier_id, $supplier_name, $contact_name, $phone, $email, $address, $note) {
        $sql = "UPDATE suppliers SET supplier_name = ?, contact_name = ?, phone = ?, email = ?, address = ?, note = ? WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssi", $supplier_name, $contact_name, $phone, $email, $address, $note, $supplier_id);
        return $stmt->execute();
    }
    
    // Xóa nhà cung cấp
    public function delete($supplier_id) {
        $sql = "DELETE FROM suppliers WHERE supplier_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $supplier_id);
        return $stmt->execute();
    }
    
    // Tìm kiếm nhà cung cấp theo tên
    public function search($keyword) {
        $sql = "SELECT * FROM suppliers WHERE supplier_name LIKE ? OR contact_name LIKE ? ORDER BY supplier_id";
        $stmt = $this->conn->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
