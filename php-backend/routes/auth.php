<?php

require_once __DIR__ . '/../controllers/AuthController.php';

$controller = new AuthController($pdo);

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        // GET /api/check hoặc /api/me để kiểm tra auth
        if ($resource === 'check' || $resource === 'me' || $resource === 'auth') {
            echo json_encode($controller->checkAuth());
        } else {
            http_response_code(404);
            echo json_encode([
                'status' => 'error',
                'message' => 'Endpoint not found'
            ]);
        }
        break;

    case 'POST':
        if ($resource === 'login') {
            echo json_encode($controller->login($input));
        } elseif ($resource === 'logout') {
            echo json_encode($controller->logout());
        } else {
            // register hoặc auth
            echo json_encode($controller->register($input));
        }
        break;

    default:
        http_response_code(405);
        echo json_encode([
            'status' => 'error',
            'message' => 'Method not allowed'
        ]);
}
?>