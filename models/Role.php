<?php
require_once __DIR__ . '/../db.php';

class Role {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả vai trò
    public function getAll() {
        $sql = "SELECT * FROM roles ORDER BY role_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy vai trò theo ID
    public function getById($role_id) {
        $sql = "SELECT * FROM roles WHERE role_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $role_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Thêm vai trò mới
    public function create($role_name) {
        $sql = "INSERT INTO roles (role_name) VALUES (?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $role_name);
        return $stmt->execute();
    }
    
    // Cập nhật vai trò
    public function update($role_id, $role_name) {
        $sql = "UPDATE roles SET role_name = ? WHERE role_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $role_name, $role_id);
        return $stmt->execute();
    }
    
    // Xóa vai trò
    public function delete($role_id) {
        $sql = "DELETE FROM roles WHERE role_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $role_id);
        return $stmt->execute();
    }
}
?>
