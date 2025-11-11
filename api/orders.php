<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/Order.php';

$orderModel = new Order();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy order theo ID với details
                $result = $orderModel->getWithDetails($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['customer_id'])) {
                // Lấy orders theo khách hàng
                $result = $orderModel->getByCustomer($_GET['customer_id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['status'])) {
                // Lấy orders theo trạng thái
                $result = $orderModel->getByStatus($_GET['status']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['revenue'])) {
                // Thống kê doanh thu
                $start_date = $_GET['start_date'] ?? null;
                $end_date = $_GET['end_date'] ?? null;
                if ($start_date && $end_date) {
                    $result = $orderModel->getRevenueByDate($start_date, $end_date);
                    $total = $orderModel->getTotalRevenue($start_date, $end_date);
                } else {
                    $result = [];
                    $total = $orderModel->getTotalRevenue();
                }
                echo json_encode([
                    'success' => true,
                    'data' => $result,
                    'total_revenue' => $total
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả orders
                $result = $orderModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm order mới
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['customer_id']) && isset($data['user_id']) && isset($data['total_amount'])) {
                $result = $orderModel->create(
                    $data['customer_id'],
                    $data['user_id'],
                    $data['total_amount'],
                    $data['status'] ?? 'Đang xử lý'
                );
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm đơn hàng thành công',
                    'order_id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin: customer_id, user_id hoặc total_amount'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật order
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['order_id'])) {
                if (isset($data['status_only'])) {
                    // Chỉ cập nhật trạng thái
                    $result = $orderModel->updateStatus($data['order_id'], $data['status']);
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật trạng thái thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    // Cập nhật đầy đủ
                    $result = $orderModel->update(
                        $data['order_id'],
                        $data['customer_id'],
                        $data['total_amount'],
                        $data['status']
                    );
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật đơn hàng thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin order_id'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa order
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['order_id'])) {
                $result = $orderModel->delete($data['order_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa đơn hàng thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin order_id'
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