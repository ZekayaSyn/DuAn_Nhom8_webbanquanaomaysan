<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/ProductImage.php';

$productImageModel = new ProductImage();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['product_id'])) {
                // Lấy ảnh theo sản phẩm
                $result = $productImageModel->getByProduct($_GET['product_id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['id'])) {
                // Lấy ảnh theo ID
                $result = $productImageModel->getById($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả ảnh
                $result = $productImageModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm ảnh mới
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (isset($data['product_id']) && isset($data['image_url'])) {
                // Kiểm tra xem sản phẩm đã có ảnh chưa
                $existing = $productImageModel->getByProduct($data['product_id']);
                
                if (count($existing) > 0) {
                    // Nếu đã có ảnh, cập nhật ảnh đầu tiên
                    $result = $productImageModel->update($existing[0]['image_id'], $data['image_url']);
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật ảnh sản phẩm thành công' : 'Cập nhật ảnh thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    // Nếu chưa có ảnh, thêm mới
                    $result = $productImageModel->create($data['product_id'], $data['image_url']);
                    echo json_encode([
                        'success' => true,
                        'message' => 'Thêm ảnh sản phẩm thành công',
                        'image_id' => $result
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin product_id hoặc image_url'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật ảnh
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (isset($data['image_id']) && isset($data['image_url'])) {
                $result = $productImageModel->update($data['image_id'], $data['image_url']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Cập nhật ảnh thành công' : 'Cập nhật ảnh thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin image_id hoặc image_url'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa ảnh
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (isset($data['image_id'])) {
                $result = $productImageModel->delete($data['image_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa ảnh thành công' : 'Xóa ảnh thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($data['product_id'])) {
                // Xóa tất cả ảnh của sản phẩm
                $result = $productImageModel->deleteByProduct($data['product_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa ảnh sản phẩm thành công' : 'Xóa ảnh thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin image_id hoặc product_id'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        default:
            echo json_encode([
                'success' => false,
                'message' => 'Phương thức không được hỗ trợ'
            ], JSON_UNESCAPED_UNICODE);
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Lỗi: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>