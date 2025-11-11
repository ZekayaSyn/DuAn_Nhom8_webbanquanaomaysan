<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/ImportReceipt.php';

$importReceiptModel = new ImportReceipt();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy import receipt theo ID với details
                $result = $importReceiptModel->getWithDetails($_GET['id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['supplier_id'])) {
                // Lấy import receipts theo nhà cung cấp
                $result = $importReceiptModel->getBySupplier($_GET['supplier_id']);
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['statistics'])) {
                // Thống kê nhập hàng
                $start_date = $_GET['start_date'] ?? null;
                $end_date = $_GET['end_date'] ?? null;
                if ($start_date && $end_date) {
                    $result = $importReceiptModel->getImportByDate($start_date, $end_date);
                    $total = $importReceiptModel->getTotalImport($start_date, $end_date);
                } else {
                    $result = [];
                    $total = $importReceiptModel->getTotalImport();
                }
                echo json_encode([
                    'success' => true,
                    'data' => $result,
                    'total_import' => $total
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả import receipts
                $result = $importReceiptModel->getAll();
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            // Thêm import receipt mới
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['supplier_id']) && isset($data['total_amount'])) {
                $result = $importReceiptModel->create(
                    $data['supplier_id'],
                    $data['total_amount'],
                    $data['note'] ?? null
                );
                echo json_encode([
                    'success' => true,
                    'message' => 'Thêm phiếu nhập thành công',
                    'receipt_id' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin: supplier_id hoặc total_amount'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'PUT':
            // Cập nhật import receipt
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['receipt_id'])) {
                $result = $importReceiptModel->update(
                    $data['receipt_id'],
                    $data['supplier_id'],
                    $data['total_amount'],
                    $data['note'] ?? null
                );
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Cập nhật phiếu nhập thành công' : 'Cập nhật thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin receipt_id'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa import receipt
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['receipt_id'])) {
                $result = $importReceiptModel->delete($data['receipt_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa phiếu nhập thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin receipt_id'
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