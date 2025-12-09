<?php

require_once __DIR__ . '/../controllers/UserController.php';

$controller = new UserController($pdo);

switch ($method) {
    case 'GET':
        if ($id) {
            echo json_encode($controller->show($id));
        } else {
            echo json_encode($controller->index());
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}