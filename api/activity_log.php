<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/ActivityLog.php';

$activityLogModel = new ActivityLog();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy log theo ID
                $result = $activityLogModel->getById($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['user_id'])) {
                // Lấy log theo user
                $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
                $result = $activityLogModel->getByUser($_GET['user_id'], $limit);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['search'])) {
                // Tìm kiếm log
                $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
                $result = $activityLogModel->search($_GET['search'], $limit);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['date_range'])) {
                // Lấy log theo khoảng thời gian
                $result = $activityLogModel->getByDateRange($_GET['start_date'], $_GET['end_date']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['recent'])) {
                // Lấy hoạt động gần đây
                $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
                $result = $activityLogModel->getRecent($limit);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả logs (giới hạn 100)
                $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 100;
                $result = $activityLogModel->getAll($limit);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm log mới
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['user_id']) && isset($data['action'])) {
                $result = $activityLogModel->create($data['user_id'], $data['action']);
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm log thành công',
                    'log_id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin: user_id hoặc action'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (isset($data['user_id'])) {
                // Xóa tất cả log của user
                $result = $activityLogModel->deleteByUser($data['user_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa log của user thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($data['before_date'])) {
                // Xóa log cũ
                $result = $activityLogModel->deleteOldLogs($data['before_date']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa log cũ thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($data['log_id'])) {
                // Xóa log theo ID
                $result = $activityLogModel->delete($data['log_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa log thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin: log_id, user_id hoặc before_date'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        default:
            echo json_encode([
                'success' => false,
                'message' => 'Phương thức không được hỗ trợ'
            ], JSON_UNESCAPED_UNICODE);
            break;
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>