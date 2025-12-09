<?php

require_once __DIR__ . '/../controllers/ProfileController.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

// Kiểm tra authentication
$user = AuthMiddleware::authenticate();
$userId = $user['id'];

$controller = new ProfileController($pdo);

$input = json_decode(file_get_contents('php://input'), true);

switch ($method) {
    case 'GET':
        echo json_encode($controller->getProfile($userId));
        break;

    case 'PUT':
        echo json_encode($controller->updateProfile($userId, $input));
        break;

    default:
        http_response_code(405);
        echo json_encode([
            'status' => 'error',
            'message' => 'Method not allowed'
        ]);
}
?>