<?php

require_once __DIR__ . '/../controllers/SettingController.php';

$controller = new SettingController($pdo);

switch ($method) {
    case 'GET':
        echo json_encode($controller->getAll());
        break;
    default:
        http_response_code(405);
        echo json_encode([
            'error' => "Method not allowed"
        ]);
}