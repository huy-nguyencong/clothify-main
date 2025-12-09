# Chuyển đổi từ Token sang Session Authentication

## Tổng quan
Hệ thống đã được chuyển đổi từ token-based authentication sang session-based authentication theo yêu cầu.

## Các thay đổi đã thực hiện

### 1. **SessionHelper.php** (Mới tạo)
**Vị trí:** `helpers/SessionHelper.php`

**Chức năng:**
- Quản lý session với các phương thức tiện ích
- `start()` - Khởi động session
- `setUser($user)` - Lưu thông tin user vào session
- `getUser()` - Lấy thông tin user từ session
- `isLoggedIn()` - Kiểm tra user đã login chưa
- `getUserId()` - Lấy ID của user hiện tại
- `destroy()` - Xóa session (logout)

### 2. **AuthMiddleware.php** (Mới tạo)
**Vị trí:** `middleware/AuthMiddleware.php`

**Chức năng:**
- Bảo vệ các route yêu cầu authentication
- `authenticate()` - Trả về user hoặc HTTP 401 nếu chưa login
- `isAdmin()` - Kiểm tra role admin hoặc HTTP 403 nếu không phải admin

### 3. **AuthController.php** (Cập nhật)
**Vị trí:** `controllers/AuthController.php`

**Thay đổi:**
- ✅ Thêm import `SessionHelper`
- ✅ Method `login()`: Thay thế token generation bằng `SessionHelper::setUser($user)`
- ✅ Method `logout()`: Mới - Gọi `SessionHelper::destroy()`
- ✅ Method `checkAuth()`: Mới - Kiểm tra trạng thái login và trả về user

**Code cũ (login):**
```php
// Generate token (simple example - use JWT in production)
$token = bin2hex(random_bytes(32));

return [
    'status' => 'success',
    'message' => 'Login successful',
    'data' => [
        'user' => $user,
        'token' => $token  // ❌ Trả về token
    ]
];
```

**Code mới (login):**
```php
// Lưu user vào session
SessionHelper::setUser($user);

return [
    'status' => 'success',
    'message' => 'Login successful',
    'data' => [
        'user' => $user  // ✅ Không cần token
    ]
];
```

### 4. **routes/auth.php** (Cập nhật)
**Vị trí:** `routes/auth.php`

**Thay đổi:**
- ✅ Thêm case `GET` để xử lý `/api/check`, `/api/me`, `/api/auth`
- ✅ Thêm xử lý `logout` trong case `POST`

**Endpoints mới:**
- `GET /api/check` - Kiểm tra user có đang login không
- `GET /api/me` - Alias của check
- `POST /api/logout` - Đăng xuất

### 5. **routes/Router.php** (Cập nhật)
**Vị trí:** `routes/Router.php`

**Thay đổi:**
- ✅ Thêm `logout`, `check`, `me` vào danh sách route auth

**Code cũ:**
```php
case 'register':
case 'login':
case 'auth':
    require_once __DIR__ . '/auth.php';
    break;
```

**Code mới:**
```php
case 'register':
case 'login':
case 'logout':    // ✅ Mới
case 'check':     // ✅ Mới
case 'me':        // ✅ Mới
case 'auth':
    require_once __DIR__ . '/auth.php';
    break;
```

### 6. **config/cors.php** (Cập nhật)
**Vị trí:** `config/cors.php`

**Thay đổi:**
- ✅ Đổi `Access-Control-Allow-Origin` từ `*` sang `FRONTEND_URL` cụ thể
- ✅ Thêm `Access-Control-Allow-Credentials: true` để cho phép gửi cookies

**Code cũ:**
```php
header('Access-Control-Allow-Origin: *');  // ❌ Không hỗ trợ credentials
```

**Code mới:**
```php
$frontendUrl = defined('FRONTEND_URL') ? FRONTEND_URL : 'http://localhost:5173';
header("Access-Control-Allow-Origin: $frontendUrl");  // ✅ Cụ thể
header('Access-Control-Allow-Credentials: true');      // ✅ Cho phép cookies
```

### 7. **routes/profile.php** (Cập nhật)
**Vị trí:** `routes/profile.php`

**Thay đổi:**
- ✅ Import `AuthMiddleware`
- ✅ Thay thế `$_GET['user_id']` bằng `AuthMiddleware::authenticate()`
- ✅ Tự động lấy `$userId` từ session

**Code cũ:**
```php
// For demo, using user_id from query param (in production use JWT token)
$userId = $_GET['user_id'] ?? $id;  // ❌ Không an toàn
```

**Code mới:**
```php
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

// Kiểm tra authentication
$user = AuthMiddleware::authenticate();  // ✅ An toàn
$userId = $user['id'];
```

## API Endpoints

### Public Endpoints (Không cần login)
- `POST /api/register` - Đăng ký tài khoản mới
- `POST /api/login` - Đăng nhập

### Protected Endpoints (Cần login)
- `GET /api/check` hoặc `GET /api/me` - Kiểm tra trạng thái login
- `POST /api/logout` - Đăng xuất
- `GET /api/profile` - Xem profile của user đang login
- `PUT /api/profile` - Cập nhật profile

## Cách sử dụng từ Frontend

### 1. Login
```javascript
const response = await fetch('http://localhost:8000/api/login', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  credentials: 'include',  // ✅ QUAN TRỌNG: Gửi và nhận cookies
  body: JSON.stringify({
    email: 'user@example.com',
    password: 'password123'
  })
});

const data = await response.json();
// data.data.user chứa thông tin user
// Session cookie tự động được lưu bởi browser
```

### 2. Kiểm tra Auth Status
```javascript
const response = await fetch('http://localhost:8000/api/check', {
  credentials: 'include'  // ✅ Gửi session cookie
});

const data = await response.json();
if (data.status === 'success') {
  console.log('User:', data.data.user);
} else {
  console.log('Not logged in');
}
```

### 3. Lấy Profile
```javascript
const response = await fetch('http://localhost:8000/api/profile', {
  credentials: 'include'  // ✅ Session cookie tự động gửi user_id
});

const data = await response.json();
// Không cần truyền user_id vì backend tự lấy từ session
```

### 4. Logout
```javascript
const response = await fetch('http://localhost:8000/api/logout', {
  method: 'POST',
  credentials: 'include'
});

const data = await response.json();
// Session đã bị xóa
```

## Testing với cURL

### Login
```bash
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password123"}' \
  -c cookies.txt  # Lưu session cookie
```

### Check Auth
```bash
curl http://localhost:8000/api/check \
  -b cookies.txt  # Sử dụng session cookie đã lưu
```

### Logout
```bash
curl -X POST http://localhost:8000/api/logout \
  -b cookies.txt
```

## Lưu ý quan trọng

1. **Frontend PHẢI thêm `credentials: 'include'`** trong mọi fetch request
2. **Session cookie tự động được quản lý** bởi browser, không cần localStorage
3. **CORS đã được cấu hình** để hỗ trợ credentials
4. **Profile routes tự động lấy user_id** từ session, không cần truyền query param
5. **Session timeout** mặc định là session của PHP (thường là 24 phút), có thể config trong `php.ini`

## So sánh Token vs Session

| Tính năng | Token (Cũ) | Session (Mới) |
|-----------|------------|---------------|
| Lưu trữ client | localStorage | HTTP-only Cookie |
| Bảo mật | Dễ bị XSS | An toàn hơn với HTTP-only |
| Stateful/Stateless | Stateless | Stateful |
| Phù hợp cho | API distributed, mobile | Web app single server |
| Quản lý | Thủ công | Tự động bởi browser |

## Kết luận

Hệ thống đã được chuyển đổi hoàn toàn sang session-based authentication. Tất cả các route protected đều sử dụng `AuthMiddleware` để kiểm tra session, an toàn và dễ quản lý hơn cho ứng dụng web.
