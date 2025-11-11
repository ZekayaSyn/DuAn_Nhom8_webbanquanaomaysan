<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/Category.php';

$categoryModel = new Category();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy category theo ID
                $result = $categoryModel->getById($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả categories
                $result = $categoryModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm category mới
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['category_name'])) {
                $result = $categoryModel->create(
                    $data['category_name'],
                    $data['description'] ?? null
                );
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm danh mục thành công',
                    'id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin category_name'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật category
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['category_id']) && isset($data['category_name'])) {
                $result = $categoryModel->update(
                    $data['category_id'],
                    $data['category_name'],
                    $data['description'] ?? null
                );
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Cập nhật danh mục thành công' : 'Cập nhật thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin category_id hoặc category_name'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa category
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['category_id'])) {
                $result = $categoryModel->delete($data['category_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa danh mục thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin category_id'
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