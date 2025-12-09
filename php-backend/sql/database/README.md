# Clothify Database Schema

Thư mục này chứa các file SQL để tạo database và schema cho hệ thống Clothify.

## Cấu trúc file

- `schema.sql`: File chứa tất cả các định nghĩa bảng (CREATE TABLE)
- `init.sql`: File khởi tạo database (tạo database và chạy schema)
- `setting.sql`: File tạo các bảng liên quan đến settings (đã được tích hợp vào schema.sql)

## Cách sử dụng

### 1. Tạo database và tất cả các bảng:

```bash
mysql -u username -p < php-backend/sql/database/schema.sql
```

Hoặc sử dụng file init.sql:

```bash
mysql -u username -p < php-backend/sql/database/init.sql
```

### 2. Chỉ tạo database (không tạo bảng):

```sql
CREATE DATABASE IF NOT EXISTS clothify CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 3. Xóa và tạo lại database (CẨN THẬN!):

```bash
mysql -u username -p -e "DROP DATABASE IF EXISTS clothify;"
mysql -u username -p < php-backend/sql/database/schema.sql
```

## Cấu trúc Database

### 1. User Management (Quản lý người dùng)
- `users`: Thông tin người dùng (admin và customer)
- `admins`: Thông tin chi tiết quản trị viên
- `customers`: Thông tin chi tiết khách hàng

### 2. Product Management (Quản lý sản phẩm)
- `categories`: Danh mục sản phẩm
- `products`: Sản phẩm
- `product_images`: Hình ảnh sản phẩm
- `product_sizes`: Kích thước sản phẩm
- `product_colors`: Màu sắc sản phẩm

### 3. Cart Management (Quản lý giỏ hàng)
- `carts`: Giỏ hàng
- `product_cart`: Liên kết sản phẩm với giỏ hàng

### 4. Order Management (Quản lý đơn hàng)
- `orders`: Đơn hàng
- `product_order`: Liên kết sản phẩm với đơn hàng

### 5. News & Content (Tin tức và nội dung)
- `news`: Tin tức
- `comments`: Bình luận

### 6. Reviews (Đánh giá)
- `reviews`: Đánh giá sản phẩm

### 7. Shipment (Giao hàng)
- `shipment_info`: Thông tin địa chỉ giao hàng
- `customer_shipment`: Liên kết khách hàng với địa chỉ

### 8. FAQ (Câu hỏi thường gặp)
- `faq_categories`: Danh mục FAQ
- `faqs`: Câu hỏi thường gặp

### 9. Settings (Cài đặt)
- `settings`: Cài đặt hệ thống
- `about_us_contents`: Nội dung trang giới thiệu
- `social_networks`: Mạng xã hội

## Quan hệ giữa các bảng

### Foreign Keys:
- `admins.user_id` → `users.id`
- `customers.user_id` → `users.id`
- `products.category_id` → `categories.id`
- `products.admin_id` → `admins.user_id`
- `product_images.product_id` → `products.id`
- `product_sizes.product_id` → `products.id`
- `product_colors.product_id` → `products.id`
- `carts.customer_id` → `customers.user_id`
- `product_cart.cart_id` → `carts.id`
- `product_cart.product_id` → `products.id`
- `orders.customer_id` → `customers.user_id`
- `product_order.order_code` → `orders.order_code`
- `product_order.product_id` → `products.id`
- `news.admin_id` → `admins.user_id`
- `comments.customer_id` → `customers.user_id`
- `reviews.customer_id` → `customers.user_id`
- `reviews.product_id` → `products.id`
- `customer_shipment.customer_id` → `customers.user_id`
- `customer_shipment.shipment_id` → `shipment_info.id`
- `faqs.category_id` → `faq_categories.id`
- `about_us_contents.setting_id` → `settings.id`
- `social_networks.setting_id` → `settings.id`

## Indexes

Các bảng đã được tối ưu với các index:
- Primary keys
- Foreign keys
- Các trường thường được tìm kiếm (email, slug, name, status, created_at)

## Lưu ý

1. **Character Set**: Tất cả các bảng sử dụng `utf8mb4` để hỗ trợ đầy đủ Unicode (bao gồm emoji)

2. **Engine**: Sử dụng `InnoDB` cho tất cả các bảng để hỗ trợ transactions và foreign keys

3. **Cascade Deletes**: 
   - Khi xóa user → tự động xóa admin/customer liên quan
   - Khi xóa product → tự động xóa images, sizes, colors
   - Khi xóa cart → tự động xóa product_cart
   - Khi xóa order → tự động xóa product_order

4. **Set NULL**: 
   - Khi xóa category → product.category_id = NULL
   - Khi xóa admin → product.admin_id = NULL

## Sau khi tạo schema

Sau khi chạy schema.sql, bạn có thể chạy các file seeder để thêm dữ liệu mẫu:

```bash
# Chạy tất cả seeders
mysql -u username -p clothify < php-backend/sql/seed/mainSeeder.sql
```

Xem thêm trong thư mục `sql/seed/` để biết các file seeder có sẵn.





