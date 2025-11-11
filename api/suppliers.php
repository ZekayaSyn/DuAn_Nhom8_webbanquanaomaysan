<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/Supplier.php';

$supplierModel = new Supplier();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy supplier theo ID
                $result = $supplierModel->getById($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['search'])) {
                // Tìm kiếm suppliers
                $result = $supplierModel->search($_GET['search']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả suppliers
                $result = $supplierModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm supplier mới
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['supplier_name'])) {
                $result = $supplierModel->create(
                    $data['supplier_name'],
                    $data['contact_name'] ?? null,
                    $data['phone'] ?? null,
                    $data['email'] ?? null,
                    $data['address'] ?? null,
                    $data['note'] ?? null
                );
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm nhà cung cấp thành công',
                    'id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin supplier_name'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật supplier
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['supplier_id']) && isset($data['supplier_name'])) {
                $result = $supplierModel->update(
                    $data['supplier_id'],
                    $data['supplier_name'],
                    $data['contact_name'] ?? null,
                    $data['phone'] ?? null,
                    $data['email'] ?? null,
                    $data['address'] ?? null,
                    $data['note'] ?? null
                );
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Cập nhật nhà cung cấp thành công' : 'Cập nhật thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin supplier_id hoặc supplier_name'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa supplier
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['supplier_id'])) {
                $result = $supplierModel->delete($data['supplier_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa nhà cung cấp thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin supplier_id'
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