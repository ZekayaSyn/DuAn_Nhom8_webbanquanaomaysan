# 🔧 HƯỚNG DẪN KHẮC PHỤC LỖI "ERR_CONNECTION_REFUSED"

## ❌ Lỗi bạn đang gặp:
```
Failed to load resource: net::ERR_CONNECTION_REFUSED
```

## ✅ GIẢI PHÁP - LÀM THEO TỪNG BƯỚC:

### Bước 1: Kiểm tra XAMPP có được cài đặt chưa
- Tìm kiếm "XAMPP Control Panel" trong Start Menu
- Nếu không có → Cài đặt XAMPP từ https://www.apachefriends.org/

### Bước 2: Mở XAMPP Control Panel
1. Click vào Start Menu (Windows)
2. Gõ "XAMPP Control Panel" 
3. Chạy với quyền Administrator (Click phải → Run as Administrator)

### Bước 3: Khởi động Apache và MySQL
1. Trong XAMPP Control Panel, tìm dòng **Apache**
2. Click nút **Start** bên cạnh Apache
3. Đợi cho đến khi text chuyển sang **màu xanh lá**
4. Làm tương tự với **MySQL** (click Start)

**QUAN TRỌNG**: Cả Apache và MySQL phải có màu xanh lá thì mới hoạt động!

### Bước 4: Kiểm tra Port 80 (nếu Apache không khởi động được)
Nếu Apache báo lỗi hoặc không Start được:

1. Click nút **Config** bên cạnh Apache
2. Chọn **httpd.conf**
3. Tìm dòng: `Listen 80`
4. Đổi thành: `Listen 8080`
5. Lưu file và restart Apache
6. **Quan trọng**: Cập nhật URL trong `frontend/js/config.js`:
   ```javascript
   baseURL: 'http://localhost:8080/qlbanquanao1/api'
   ```

### Bước 5: Kiểm tra Database đã import chưa
1. Mở trình duyệt
2. Truy cập: http://localhost/phpmyadmin (hoặc http://localhost:8080/phpmyadmin nếu đổi port)
3. Kiểm tra bên trái có database `qlbanquanao1` chưa
4. Nếu chưa có → Click "Import" → Chọn file `qlbanquanao1.sql` → Click "Go"

### Bước 6: Test API trực tiếp
1. Mở trình duyệt
2. Truy cập: http://localhost/qlbanquanao1/api/categories.php
3. Bạn phải thấy dữ liệu JSON (không phải lỗi 404 hay trắng)
4. Nếu thấy JSON → API hoạt động OK!

### Bước 7: Mở website
1. Truy cập: http://localhost/qlbanquanao1/frontend/index.html
2. Website sẽ tải dữ liệu từ API và hiển thị

## 🆘 Nếu vẫn lỗi:

### Lỗi 1: Apache không khởi động được
**Nguyên nhân**: Port 80 bị chiếm bởi Skype, IIS, hoặc ứng dụng khác
**Giải pháp**: 
- Đóng Skype/IIS
- Hoặc đổi port Apache sang 8080 (xem Bước 4)

### Lỗi 2: MySQL không khởi động được
**Nguyên nhân**: Port 3306 bị chiếm
**Giải pháp**:
- Mở Task Manager
- Tìm process "mysqld" và End Task
- Start lại MySQL trong XAMPP

### Lỗi 3: Vẫn thấy "ERR_CONNECTION_REFUSED"
**Checklist**:
- [ ] XAMPP Control Panel đang mở
- [ ] Apache có màu xanh lá
- [ ] MySQL có màu xanh lá  
- [ ] Đã test URL: http://localhost/qlbanquanao1/api/categories.php
- [ ] Database đã import

## 📞 Cần hỗ trợ thêm?

Nếu làm theo tất cả các bước trên mà vẫn lỗi, hãy:
1. Chụp màn hình XAMPP Control Panel
2. Chụp màn hình lỗi trong Console (F12)
3. Chụp màn hình kết quả khi truy cập: http://localhost/qlbanquanao1/api/categories.php

---

**Lưu ý**: Đây là lỗi rất phổ biến và 99% trường hợp là do chưa khởi động XAMPP!