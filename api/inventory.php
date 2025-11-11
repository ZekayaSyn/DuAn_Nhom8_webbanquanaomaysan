<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/Inventory.php';

$inventoryModel = new Inventory();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy inventory theo ID
                $result = $inventoryModel->getById($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['product_id'])) {
                // Lấy inventory theo sản phẩm
                $result = $inventoryModel->getByProduct($_GET['product_id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['low_stock'])) {
                // Lấy sản phẩm sắp hết hàng
                $result = $inventoryModel->getLowStock();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['total_value'])) {
                // Lấy tổng giá trị tồn kho
                $result = $inventoryModel->getTotalValue();
                echo json_encode([
                    'success' => true,
                    'total_value' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['check_availability'])) {
                // Kiểm tra tồn kho có đủ không
                $product_id = $_GET['product_id'];
                $size = $_GET['size'];
                $color = $_GET['color'];
                $quantity = $_GET['quantity'];
                $result = $inventoryModel->checkAvailability($product_id, $size, $color, $quantity);
                echo json_encode([
                    'success' => true,
                    'available' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả inventory
                $result = $inventoryModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm inventory mới
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['product_id']) && isset($data['size']) && isset($data['color']) && isset($data['quantity'])) {
                $result = $inventoryModel->create(
                    $data['product_id'],
                    $data['size'],
                    $data['color'],
                    $data['quantity'],
                    $data['min_threshold'] ?? 5
                );
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm tồn kho thành công',
                    'id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin: product_id, size, color hoặc quantity'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật inventory
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['inventory_id'])) {
                if (isset($data['quantity_change'])) {
                    // Cập nhật số lượng (tăng/giảm)
                    $result = $inventoryModel->updateQuantity($data['inventory_id'], $data['quantity_change']);
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật số lượng thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    // Cập nhật đầy đủ
                    $result = $inventoryModel->update(
                        $data['inventory_id'],
                        $data['quantity'],
                        $data['min_threshold'] ?? 5
                    );
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật tồn kho thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin inventory_id'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa inventory
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['inventory_id'])) {
                $result = $inventoryModel->delete($data['inventory_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa tồn kho thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin inventory_id'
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