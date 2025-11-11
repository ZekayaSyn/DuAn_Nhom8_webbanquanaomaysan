# Giao diện Web Bán Quần Áo - Fashion Store

Giao diện web thân thiện cho hệ thống quản lý bán quần áo, được xây dựng với HTML, CSS và JavaScript thuần.

## 📋 Tính năng

- **Trang chủ (index.html)**: Hiển thị danh mục và sản phẩm nổi bật
- **Trang sản phẩm (products.html)**: Danh sách tất cả sản phẩm với tìm kiếm và lọc theo danh mục
- **Trang chi tiết (product-detail.html)**: Thông tin chi tiết sản phẩm
- **Giỏ hàng (cart.html)**: Quản lý giỏ hàng, tính toán tổng tiền
- Responsive design - tương thích với mọi thiết bị
- Quản lý giỏ hàng với localStorage
- Kết nối API RESTful

## 🚀 Cài đặt

### Yêu cầu
- XAMPP hoặc web server khác
- PHP 7.4 trở lên
- MySQL/MariaDB

### Các bước cài đặt

1. **Copy thư mục frontend vào thư mục dự án**
   ```
   c:\xampp\htdocs\qlbanquanao1\frontend\
   ```

2. **Cấu hình API endpoint**
   
   Mở file `frontend/js/config.js` và kiểm tra URL API:
   ```javascript
   const API_CONFIG = {
       baseURL: 'http://localhost/qlbanquanao1/api',
       ...
   }
   ```

3. **Khởi động XAMPP**
   - Khởi động Apache và MySQL
   - Import database từ file `qlbanquanao1.sql`

4. **Truy cập website**
   ```
   http://localhost/qlbanquanao1/frontend/index.html
   ```

## 📁 Cấu trúc thư mục

```
frontend/
├── index.html              # Trang chủ
├── products.html           # Danh sách sản phẩm
├── product-detail.html     # Chi tiết sản phẩm
├── cart.html              # Giỏ hàng
├── css/
│   └── styles.css         # File CSS chính
└── js/
    ├── config.js          # Cấu hình API
    ├── app.js             # Logic chính
    ├── products.js        # Logic trang sản phẩm
    ├── product-detail.js  # Logic chi tiết sản phẩm
    └── cart.js            # Logic giỏ hàng
```

## 🎨 Tính năng chính

### 1. Trang chủ
- Hiển thị danh mục sản phẩm
- Hiển thị sản phẩm nổi bật
- Banner hero với call-to-action

### 2. Trang sản phẩm
- Tìm kiếm sản phẩm theo tên
- Lọc theo danh mục
- Hiển thị grid sản phẩm
- Thêm vào giỏ hàng nhanh

### 3. Chi tiết sản phẩm
- Hiển thị đầy đủ thông tin sản phẩm
- Chọn số lượng
- Thêm vào giỏ hàng

### 4. Giỏ hàng
- Quản lý sản phẩm trong giỏ
- Cập nhật số lượng
- Xóa sản phẩm
- Tính tổng tiền và phí vận chuyển
- Miễn phí ship cho đơn hàng trên 500.000đ

## 🔌 API Endpoints sử dụng

### Products
- `GET /api/products.php` - Lấy tất cả sản phẩm
- `GET /api/products.php?id={id}` - Lấy chi tiết sản phẩm
- `GET /api/products.php?category_id={id}` - Lọc theo danh mục
- `GET /api/products.php?search={query}` - Tìm kiếm sản phẩm

### Categories
- `GET /api/categories.php` - Lấy tất cả danh mục

## 💾 LocalStorage

Website sử dụng localStorage để lưu giỏ hàng:
- Key: `cart`
- Format: JSON array chứa thông tin sản phẩm và số lượng

## 🎯 Tính năng nâng cao

### Thông báo
- Hiển thị notification khi thêm sản phẩm vào giỏ
- Tự động đóng sau 3 giây

### Responsive Design
- Mobile-first approach
- Breakpoint tại 768px
- Grid layout tự động điều chỉnh

### Loading States
- Hiển thị spinner khi đang tải dữ liệu
- Xử lý trường hợp lỗi API

## 🛠️ Tùy chỉnh

### Thay đổi màu sắc
Mở `frontend/css/styles.css` và chỉnh sửa CSS variables:
```css
:root {
    --primary-color: #2c3e50;
    --secondary-color: #3498db;
    --accent-color: #e74c3c;
    ...
}
```

### Thay đổi API URL
Mở `frontend/js/config.js`:
```javascript
const API_CONFIG = {
    baseURL: 'http://your-domain.com/api',
    ...
}
```

## 📱 Responsive Breakpoints

- Desktop: > 768px
- Tablet/Mobile: ≤ 768px

## 🐛 Troubleshooting

### API không hoạt động
1. Kiểm tra XAMPP đã khởi động chưa
2. Kiểm tra URL trong `config.js` có đúng không
3. Mở Console (F12) để xem lỗi

### Sản phẩm không hiển thị
1. Kiểm tra database đã import chưa
2. Kiểm tra có dữ liệu trong bảng `products` không
3. Kiểm tra trường `status` của sản phẩm

### Giỏ hàng bị mất
- LocalStorage có thể bị xóa khi clear browser data
- Đây là hành vi bình thường của localStorage

## 📄 License

MIT License - Free to use for personal and commercial projects

## 👨‍💻 Hỗ trợ

Nếu gặp vấn đề, vui lòng kiểm tra:
1. Console log trong trình duyệt (F12)
2. Network tab để xem API requests
3. PHP error logs trong XAMPP

---

**Phát triển bởi**: Fashion Store Team  
**Phiên bản**: 1.0.0  
**Ngày cập nhật**: 2025-10-26