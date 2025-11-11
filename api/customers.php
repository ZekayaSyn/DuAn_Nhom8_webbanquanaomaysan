<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/Customer.php';

$customerModel = new Customer();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy customer theo ID
                $result = $customerModel->getById($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['phone'])) {
                // Lấy customer theo số điện thoại
                $result = $customerModel->getByPhone($_GET['phone']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['search'])) {
                // Tìm kiếm customers
                $result = $customerModel->search($_GET['search']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['top'])) {
                // Lấy top khách hàng theo điểm
                $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
                $result = $customerModel->getTopByPoints($limit);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả customers
                $result = $customerModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm customer mới
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['full_name']) && isset($data['phone'])) {
                $result = $customerModel->create(
                    $data['full_name'],
                    $data['phone'],
                    $data['email'] ?? null,
                    $data['address'] ?? null
                );
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm khách hàng thành công',
                    'id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin full_name hoặc phone'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật customer
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['customer_id'])) {
                if (isset($data['points_only'])) {
                    // Chỉ cập nhật điểm
                    $result = $customerModel->updatePoints($data['customer_id'], $data['points']);
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật điểm thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    // Cập nhật đầy đủ
                    $result = $customerModel->update(
                        $data['customer_id'],
                        $data['full_name'],
                        $data['phone'],
                        $data['email'] ?? null,
                        $data['address'] ?? null
                    );
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật khách hàng thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin customer_id'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa customer
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['customer_id'])) {
                $result = $customerModel->delete($data['customer_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa khách hàng thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin customer_id'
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