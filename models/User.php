<?php
require_once __DIR__ . '/../db.php';

class User {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả người dùng
    public function getAll() {
        $sql = "SELECT u.*, r.role_name FROM users u 
                LEFT JOIN roles r ON u.role_id = r.role_id 
                ORDER BY u.user_id";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy người dùng theo ID
    public function getById($user_id) {
        $sql = "SELECT u.*, r.role_name FROM users u 
                LEFT JOIN roles r ON u.role_id = r.role_id 
                WHERE u.user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy người dùng theo email
    public function getByEmail($email) {
        $sql = "SELECT u.*, r.role_name FROM users u 
                LEFT JOIN roles r ON u.role_id = r.role_id 
                WHERE u.email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Thêm người dùng mới
    public function create($full_name, $email, $phone, $password, $role_id) {
        $password_hash = md5($password); // Trong thực tế nên dùng password_hash()
        $sql = "INSERT INTO users (full_name, email, phone, password_hash, role_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $full_name, $email, $phone, $password_hash, $role_id);
        return $stmt->execute();
    }
    
    // Cập nhật người dùng
    public function update($user_id, $full_name, $email, $phone, $role_id) {
        $sql = "UPDATE users SET full_name = ?, email = ?, phone = ?, role_id = ? WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssii", $full_name, $email, $phone, $role_id, $user_id);
        return $stmt->execute();
    }
    
    // Cập nhật mật khẩu
    public function updatePassword($user_id, $new_password) {
        $password_hash = md5($new_password); // Trong thực tế nên dùng password_hash()
        $sql = "UPDATE users SET password_hash = ? WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $password_hash, $user_id);
        return $stmt->execute();
    }
    
    // Xóa người dùng
    public function delete($user_id) {
        $sql = "DELETE FROM users WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        return $stmt->execute();
    }
    
    // Đăng nhập
    public function login($email, $password) {
        $password_hash = md5($password);
        $sql = "SELECT u.*, r.role_name FROM users u 
                LEFT JOIN roles r ON u.role_id = r.role_id 
                WHERE u.email = ? AND u.password_hash = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $email, $password_hash);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Tìm kiếm người dùng
    public function search($keyword) {
        $sql = "SELECT u.*, r.role_name FROM users u 
                LEFT JOIN roles r ON u.role_id = r.role_id 
                WHERE u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?
                ORDER BY u.user_id";
        $stmt = $this->conn->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->bind_param("sss", $search, $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
