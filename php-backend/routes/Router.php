<?php

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = str_replace('/api', '', $path);

$parts = explode('/', trim($path, '/'));
$resource = $parts[0] ?? '';
$id = $parts[1] ?? null;


switch ($resource) {
    case 'users':
        require_once __DIR__ . '/users.php';
        break;
    case 'register':
    case 'login':
    case 'logout':
    case 'check':
    case 'me':
    case 'auth':
        require_once __DIR__ . '/auth.php';
        break;
    case 'profile':
        require_once __DIR__ . '/profile.php';
        break;
    case 'products':
        require_once __DIR__ . '/products.php';
        break;
    case 'categories':
        require_once __DIR__ . '/categories.php';
        break;
    case 'settings':
        require_once __DIR__ . '/settings.php';
        break;
    case 'carts':
        require_once __DIR__ . '/carts.php';
        break;
    case 'orders':
        require_once __DIR__ . '/orders.php';
        break;
    case 'upload':
        require_once __DIR__ . '/upload.php';
        break;

    default:
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Resource not found']);
}
?>