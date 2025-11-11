# 📸 HƯỚNG DẪN THÊM ẢNH SẢN PHẨM

## 🎯 Cách thức hoạt động

Website đã được cập nhật để tự động hiển thị ảnh sản phẩm từ API nếu có. Nếu không có ảnh, sẽ hiển thị icon gradient mặc định.

## 📁 Cấu trúc thư mục ảnh

Tạo thư mục để lưu ảnh sản phẩm:

```
c:\xampp\htdocs\qlbanquanao1\
├── frontend\
└── images\
    └── products\
        ├── product1.jpg
        ├── product2.jpg
        └── ...
```

## 🔧 Cách 1: Thêm ảnh qua Database

### Bước 1: Chuẩn bị ảnh
1. Đặt ảnh vào thư mục `images/products/`
2. Đặt tên file rõ ràng: `ao-somi-trang.jpg`, `quan-tay-nu.jpg`, v.v.

### Bước 2: Cập nhật Database

Mở phpMyAdmin và chạy SQL:

```sql
-- Cập nhật ảnh cho sản phẩm ID = 1
UPDATE product_images 
SET image_url = '/qlbanquanao1/images/products/ao-somi-trang.jpg'
WHERE product_id = 1;

-- Thêm ảnh mới cho sản phẩm
INSERT INTO product_images (product_id, image_url) 
VALUES (1, '/qlbanquanao1/images/products/ao-somi-trang-2.jpg');
```

### Bước 3: Kiểm tra

Truy cập trang sản phẩm, ảnh sẽ tự động hiển thị!

## 🌐 Cách 2: Sử dụng URL ảnh từ Internet

Bạn có thể sử dụng URL ảnh từ internet:

```sql
UPDATE product_images 
SET image_url = 'https://i.imgur.com/example.jpg'
WHERE product_id = 1;
```

## 📋 Ví dụ SQL đầy đủ

```sql
-- Cập nhật tất cả sản phẩm với ảnh mẫu
UPDATE product_images SET image_url = '/qlbanquanao1/images/products/ao-somi-trang.jpg' WHERE product_id = 1;
UPDATE product_images SET image_url = '/qlbanquanao1/images/products/ao-somi-caro.jpg' WHERE product_id = 2;
UPDATE product_images SET image_url = '/qlbanquanao1/images/products/quan-tay-nu.jpg' WHERE product_id = 3;
UPDATE product_images SET image_url = '/qlbanquanao1/images/products/vay-cong-so.jpg' WHERE product_id = 4;
UPDATE product_images SET image_url = '/qlbanquanao1/images/products/dam-da-hoi.jpg' WHERE product_id = 5;
UPDATE product_images SET image_url = '/qlbanquanao1/images/products/ao-khoac-nam.jpg' WHERE product_id = 6;
```

## 🔍 Kiểm tra ảnh có hoạt động không

### Test trực tiếp URL:
Mở trình duyệt và truy cập:
```
http://localhost:9000/qlbanquanao1/images/products/ao-somi-trang.jpg
```

Nếu thấy ảnh → OK!  
Nếu lỗi 404 → Kiểm tra đường dẫn file

### Test qua API:
```
http://localhost:9000/qlbanquanao1/api/products.php?id=1
```

Trong response JSON, kiểm tra field `image_url` hoặc `images`

## 🎨 Khuyến nghị về ảnh

- **Kích thước**: 800x800px hoặc 1000x1000px
- **Định dạng**: JPG hoặc PNG
- **Dung lượng**: < 500KB mỗi ảnh
- **Tỷ lệ**: Vuông (1:1) để hiển thị đẹp

## ⚠️ Lưu ý quan trọng

1. **Đường dẫn tương đối**: `/qlbanquanao1/images/products/...`
2. **Không dùng backslash**: Dùng `/` chứ không phải `\`
3. **Phân biệt chữ hoa/thường**: `Product.jpg` ≠ `product.jpg`
4. **Không có dấu cách**: Dùng `-` hoặc `_` thay cho space

## 🚀 Ví dụ hoàn chỉnh

### 1. Tạo thư mục
```bash
mkdir c:\xampp\htdocs\qlbanquanao1\images
mkdir c:\xampp\htdocs\qlbanquanao1\images\products
```

### 2. Copy ảnh vào thư mục
Copy file `ao-somi-trang.jpg` vào `images/products/`

### 3. Cập nhật database
```sql
UPDATE product_images 
SET image_url = '/qlbanquanao1/images/products/ao-somi-trang.jpg'
WHERE product_id = 1;
```

### 4. Refresh trang web
Ctrl + F5 để refresh cache và xem kết quả!

## 🔄 Fallback Behavior

Nếu ảnh không load được:
- Website tự động hiển thị icon gradient màu đẹp
- Không làm gián đoạn trải nghiệm người dùng
- Vẫn có thể xem tất cả thông tin sản phẩm bình thường

## 🎁 Nguồn ảnh miễn phí

Nếu cần ảnh mẫu, tham khảo:
- Unsplash: https://unsplash.com
- Pexels: https://pexels.com
- Pixabay: https://pixabay.com

---

**Lưu ý**: Code đã được cập nhật để tự động xử lý việc hiển thị ảnh. Bạn chỉ cần thêm ảnh vào database là xong!