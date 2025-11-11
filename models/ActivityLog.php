<?php
require_once __DIR__ . '/../db.php';

class ActivityLog {
    private $conn;
    
    public function __construct() {
        global $conn;
        $this->conn = $conn;
    }
    
    // Lấy tất cả log hoạt động
    public function getAll($limit = 100) {
        $sql = "SELECT al.*, u.full_name as user_name, u.email 
                FROM activities_log al 
                LEFT JOIN users u ON al.user_id = u.user_id 
                ORDER BY al.action_time DESC 
                LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Lấy log theo ID
    public function getById($log_id) {
        $sql = "SELECT al.*, u.full_name as user_name, u.email 
                FROM activities_log al 
                LEFT JOIN users u ON al.user_id = u.user_id 
                WHERE al.log_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $log_id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
    
    // Lấy log theo user
    public function getByUser($user_id, $limit = 50) {
        $sql = "SELECT * FROM activities_log WHERE user_id = ? ORDER BY action_time DESC LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Thêm log mới
    public function create($user_id, $action) {
        $sql = "INSERT INTO activities_log (user_id, action) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $user_id, $action);
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        }
        return false;
    }
    
    // Xóa log
    public function delete($log_id) {
        $sql = "DELETE FROM activities_log WHERE log_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $log_id);
        return $stmt->execute();
    }
    
    // Xóa log theo user
    public function deleteByUser($user_id) {
        $sql = "DELETE FROM activities_log WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        return $stmt->execute();
    }
    
    // Lấy log theo khoảng thời gian
    public function getByDateRange($start_date, $end_date) {
        $sql = "SELECT al.*, u.full_name as user_name 
                FROM activities_log al 
                LEFT JOIN users u ON al.user_id = u.user_id 
                WHERE al.action_time BETWEEN ? AND ? 
                ORDER BY al.action_time DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Tìm kiếm log
    public function search($keyword, $limit = 50) {
        $sql = "SELECT al.*, u.full_name as user_name 
                FROM activities_log al 
                LEFT JOIN users u ON al.user_id = u.user_id 
                WHERE al.action LIKE ? 
                ORDER BY al.action_time DESC 
                LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->bind_param("si", $search, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    // Xóa log cũ (trước một ngày nhất định)
    public function deleteOldLogs($before_date) {
        $sql = "DELETE FROM activities_log WHERE action_time < ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $before_date);
        return $stmt->execute();
    }
    
    // Đếm số hoạt động của user
    public function countByUser($user_id) {
        $sql = "SELECT COUNT(*) as total FROM activities_log WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row['total'];
    }
    
    // Lấy hoạt động gần đây nhất
    public function getRecent($limit = 10) {
        $sql = "SELECT al.*, u.full_name as user_name 
                FROM activities_log al 
                LEFT JOIN users u ON al.user_id = u.user_id 
                ORDER BY al.action_time DESC 
                LIMIT ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}
?>
