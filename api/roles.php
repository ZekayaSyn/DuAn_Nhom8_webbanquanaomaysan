<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/Role.php';

$roleModel = new Role();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy role theo ID
                $result = $roleModel->getById($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả roles
                $result = $roleModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm role mới
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['role_name'])) {
                $result = $roleModel->create($data['role_name']);
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm vai trò thành công',
                    'id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin role_name'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật role
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['role_id']) && isset($data['role_name'])) {
                $result = $roleModel->update($data['role_id'], $data['role_name']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Cập nhật vai trò thành công' : 'Cập nhật thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin role_id hoặc role_name'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa role
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['role_id'])) {
                $result = $roleModel->delete($data['role_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa vai trò thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin role_id'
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