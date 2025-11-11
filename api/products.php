<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/Product.php';

$productModel = new Product();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy product theo ID với images
                $result = $productModel->getWithImages($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['category_id'])) {
                // Lấy products theo category
                $result = $productModel->getByCategory($_GET['category_id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['search'])) {
                // Tìm kiếm products
                $result = $productModel->search($_GET['search']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['active'])) {
                // Lấy products đang bán
                $result = $productModel->getActive();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả products
                $result = $productModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm product mới
            $data = json_decode(file_get_contents('php://input'), true);
            $required = ['category_id', 'product_name', 'import_price', 'retail_price'];
            $missing = [];
            foreach ($required as $field) {
                if (!isset($data[$field])) {
                    $missing[] = $field;
                }
            }
            
            if (empty($missing)) {
                $result = $productModel->create(
                    $data['category_id'],
                    $data['product_name'],
                    $data['size'] ?? null,
                    $data['color'] ?? null,
                    $data['material'] ?? null,
                    $data['unit'] ?? null,
                    $data['import_price'],
                    $data['retail_price'],
                    $data['description'] ?? null,
                    $data['status'] ?? 'Đang bán'
                );
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm sản phẩm thành công',
                    'product_id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin: ' . implode(', ', $missing)
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật product
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['product_id'])) {
                if (isset($data['status_only'])) {
                    // Chỉ cập nhật status
                    $result = $productModel->updateStatus($data['product_id'], $data['status']);
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật trạng thái thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    // Cập nhật đầy đủ
                    $result = $productModel->update(
                        $data['product_id'],
                        $data['category_id'],
                        $data['product_name'],
                        $data['size'] ?? null,
                        $data['color'] ?? null,
                        $data['material'] ?? null,
                        $data['unit'] ?? null,
                        $data['import_price'],
                        $data['retail_price'],
                        $data['description'] ?? null,
                        $data['status'] ?? 'Đang bán'
                    );
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật sản phẩm thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin product_id'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa product
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['product_id'])) {
                $result = $productModel->delete($data['product_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa sản phẩm thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin product_id'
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