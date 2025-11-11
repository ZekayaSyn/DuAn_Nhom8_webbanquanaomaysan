<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../models/User.php';

$userModel = new User();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                // Lấy user theo ID
                $result = $userModel->getById($_GET['id']);
                // Không trả về password
                if ($result) {
                    unset($result['password_hash']);
                }
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['email'])) {
                // Lấy user theo email
                $result = $userModel->getByEmail($_GET['email']);
                if ($result) {
                    unset($result['password_hash']);
                }
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else if (isset($_GET['search'])) {
                // Tìm kiếm users
                $result = $userModel->search($_GET['search']);
                // Không trả về password
                foreach ($result as &$user) {
                    unset($user['password_hash']);
                }
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            } else {
                // Lấy tất cả users
                $result = $userModel->getAll();
                // Không trả về password
                foreach ($result as &$user) {
                    unset($user['password_hash']);
                }
                echo json_encode([
                    'success' => true,
                    'data' => $result
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'POST':
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Đăng nhập
            if (isset($data['action']) && $data['action'] === 'login') {
                if (isset($data['email']) && isset($data['password'])) {
                    $result = $userModel->login($data['email'], $data['password']);
                    if ($result) {
                        unset($result['password_hash']);
                        echo json_encode([
                            'success' => true,
                            'message' => 'Đăng nhập thành công',
                            'data' => $result
                        ], JSON_UNESCAPED_UNICODE);
                    } else {
                        echo json_encode([
                            'success' => false,
                            'message' => 'Email hoặc mật khẩu không đúng'
                        ], JSON_UNESCAPED_UNICODE);
                    }
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Thiếu thông tin email hoặc password'
                    ], JSON_UNESCAPED_UNICODE);
                }
            } 
            // Thêm user mới
            else {
                if (isset($data['full_name']) && isset($data['email']) && isset($data['password']) && isset($data['role_id'])) {
                    $result = $userModel->create(
                        $data['full_name'],
                        $data['email'],
                        $data['phone'] ?? null,
                        $data['password'],
                        $data['role_id']
                    );
                    echo json_encode([
                        'success' => true,
                        'message' => 'Thêm người dùng thành công',
                        'id' => $result
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Thiếu thông tin: full_name, email, password hoặc role_id'
                    ], JSON_UNESCAPED_UNICODE);
                }
            }
            break;
            
        case 'PUT':
            // Cập nhật user
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['user_id'])) {
                if (isset($data['password_only'])) {
                    // Chỉ cập nhật mật khẩu
                    $result = $userModel->updatePassword($data['user_id'], $data['new_password']);
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật mật khẩu thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                } else {
                    // Cập nhật thông tin
                    $result = $userModel->update(
                        $data['user_id'],
                        $data['full_name'],
                        $data['email'],
                        $data['phone'] ?? null,
                        $data['role_id']
                    );
                    echo json_encode([
                        'success' => $result,
                        'message' => $result ? 'Cập nhật người dùng thành công' : 'Cập nhật thất bại'
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin user_id'
                ], JSON_UNESCAPED_UNICODE);
            }
            break;
            
        case 'DELETE':
            // Xóa user
            $data = json_decode(file_get_contents('php://input'), true);
            if (isset($data['user_id'])) {
                $result = $userModel->delete($data['user_id']);
                echo json_encode([
                    'success' => $result,
                    'message' => $result ? 'Xóa người dùng thành công' : 'Xóa thất bại'
                ], JSON_UNESCAPED_UNICODE);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Thiếu thông tin user_id'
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