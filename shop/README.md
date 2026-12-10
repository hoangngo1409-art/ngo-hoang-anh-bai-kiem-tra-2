# Giỏ hàng và đặt hàng – PHP thuần (MVC), PDO, Bootstrap

## Chức năng
- Thêm vào giỏ hàng (lưu session, cộng dồn số lượng)
- Xem giỏ hàng: đơn giá, số lượng, thành tiền, tổng tiền
- Xóa sản phẩm khỏi giỏ
- Đặt hàng: lưu vào bảng `orders` bằng PDO, trừ tồn kho, xóa giỏ

## Cài đặt (XAMPP, PHP 8.1 trở lên, cần pdo_mysql và mbstring)
1. Chép thư mục `shop` vào `C:\xampp\htdocs\`.
2. Bật Apache và MySQL.
3. Mở phpMyAdmin, vào tab Import, chọn `database/shop_db.sql` (chỉ import một lần).
4. Nếu MySQL có mật khẩu, sửa `config/database.php`.
5. Truy cập http://localhost/shop/public/

## Cấu trúc
```
app/controllers   xử lý request
app/models        Product, Cart (session), Order (PDO)
app/views         giao diện
config            kết nối CSDL
database          script SQL
public/index.php  front controller
```
