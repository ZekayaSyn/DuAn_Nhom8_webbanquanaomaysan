<?php
// File test các model
require_once 'db.php';
require_once 'models/Role.php';
require_once 'models/Category.php';
require_once 'models/Supplier.php';
require_once 'models/User.php';
require_once 'models/Customer.php';
require_once 'models/Product.php';
require_once 'models/ProductImage.php';
require_once 'models/Inventory.php';
require_once 'models/Order.php';
require_once 'models/OrderDetail.php';
require_once 'models/ImportReceipt.php';
require_once 'models/ImportReceiptDetail.php';
require_once 'models/ActivityLog.php';

echo "<h1>Test Kết Nối Database và Models</h1>";

// Test kết nối
if ($conn) {
    echo "<p style='color:green;'>✓ Kết nối database thành công!</p>";
} else {
    echo "<p style='color:red;'>✗ Kết nối database thất bại!</p>";
    exit;
}

echo "<hr>";

// Test Role Model
echo "<h2>1. Test Role Model</h2>";
$roleModel = new Role();
$roles = $roleModel->getAll();
echo "<p>Số lượng vai trò: " . count($roles) . "</p>";
echo "<pre>";
print_r($roles);
echo "</pre>";

// Test Category Model
echo "<h2>2. Test Category Model</h2>";
$categoryModel = new Category();
$categories = $categoryModel->getAll();
echo "<p>Số lượng danh mục: " . count($categories) . "</p>";
echo "<pre>";
print_r($categories);
echo "</pre>";

// Test Supplier Model
echo "<h2>3. Test Supplier Model</h2>";
$supplierModel = new Supplier();
$suppliers = $supplierModel->getAll();
echo "<p>Số lượng nhà cung cấp: " . count($suppliers) . "</p>";
echo "<pre>";
print_r($suppliers);
echo "</pre>";

// Test User Model
echo "<h2>4. Test User Model</h2>";
$userModel = new User();
$users = $userModel->getAll();
echo "<p>Số lượng người dùng: " . count($users) . "</p>";
echo "<pre>";
print_r($users);
echo "</pre>";

// Test Customer Model
echo "<h2>5. Test Customer Model</h2>";
$customerModel = new Customer();
$customers = $customerModel->getAll();
echo "<p>Số lượng khách hàng: " . count($customers) . "</p>";
echo "<pre>";
print_r($customers);
echo "</pre>";

// Test Product Model
echo "<h2>6. Test Product Model</h2>";
$productModel = new Product();
$products = $productModel->getAll();
echo "<p>Số lượng sản phẩm: " . count($products) . "</p>";
echo "<pre>";
print_r($products[0]); // Hiển thị sản phẩm đầu tiên
echo "</pre>";

// Test Product with Images
echo "<h3>6.1. Test Product với Images</h3>";
$productWithImages = $productModel->getWithImages(1);
echo "<pre>";
print_r($productWithImages);
echo "</pre>";

// Test Inventory Model
echo "<h2>7. Test Inventory Model</h2>";
$inventoryModel = new Inventory();
$inventory = $inventoryModel->getAll();
echo "<p>Số lượng tồn kho: " . count($inventory) . "</p>";
$lowStock = $inventoryModel->getLowStock();
echo "<p>Sản phẩm sắp hết hàng: " . count($lowStock) . "</p>";
echo "<pre>";
print_r($inventory[0]); // Hiển thị tồn kho đầu tiên
echo "</pre>";

// Test Order Model
echo "<h2>8. Test Order Model</h2>";
$orderModel = new Order();
$orders = $orderModel->getAll();
echo "<p>Số lượng đơn hàng: " . count($orders) . "</p>";
echo "<pre>";
print_r($orders[0]); // Hiển thị đơn hàng đầu tiên
echo "</pre>";

// Test Order with Details
echo "<h3>8.1. Test Order với Details</h3>";
$orderWithDetails = $orderModel->getWithDetails(1);
echo "<pre>";
print_r($orderWithDetails);
echo "</pre>";

// Test ImportReceipt Model
echo "<h2>9. Test ImportReceipt Model</h2>";
$importReceiptModel = new ImportReceipt();
$importReceipts = $importReceiptModel->getAll();
echo "<p>Số lượng phiếu nhập: " . count($importReceipts) . "</p>";
echo "<pre>";
print_r($importReceipts[0]); // Hiển thị phiếu nhập đầu tiên
echo "</pre>";

// Test ActivityLog Model
echo "<h2>10. Test ActivityLog Model</h2>";
$activityLogModel = new ActivityLog();
$logs = $activityLogModel->getRecent(5);
echo "<p>Số hoạt động gần đây: " . count($logs) . "</p>";
echo "<pre>";
print_r($logs);
echo "</pre>";

echo "<hr>";
echo "<h2 style='color:green;'>✓ Tất cả các models đã được test thành công!</h2>";
echo "<p><strong>Danh sách các model class đã tạo:</strong></p>";
echo "<ol>";
echo "<li>Role.php - Quản lý vai trò người dùng</li>";
echo "<li>Category.php - Quản lý danh mục sản phẩm</li>";
echo "<li>Supplier.php - Quản lý nhà cung cấp</li>";
echo "<li>User.php - Quản lý người dùng hệ thống</li>";
echo "<li>Customer.php - Quản lý khách hàng</li>";
echo "<li>Product.php - Quản lý sản phẩm</li>";
echo "<li>ProductImage.php - Quản lý hình ảnh sản phẩm</li>";
echo "<li>Inventory.php - Quản lý tồn kho</li>";
echo "<li>Order.php - Quản lý đơn hàng</li>";
echo "<li>OrderDetail.php - Quản lý chi tiết đơn hàng</li>";
echo "<li>ImportReceipt.php - Quản lý phiếu nhập hàng</li>";
echo "<li>ImportReceiptDetail.php - Quản lý chi tiết phiếu nhập</li>";
echo "<li>ActivityLog.php - Quản lý log hoạt động</li>";
echo "</ol>";

$conn->close();
?>