<?php

require_once __DIR__ . '/../controllers/ProductController.php';

$controller = new ProductController($pdo);

switch ($method) {
    case 'GET':
        if (isset($parts[1]) && $parts[1] === 'slug' && isset($parts[2])) {
            // GET /api/products/slug/{slug}
            echo json_encode($controller->showBySlug($parts[2]));
        } elseif ($id) {
            // GET /api/products/{id}
            echo json_encode($controller->show($id));
        } else {
            // GET /api/products
            echo json_encode($controller->index());
        }
        break;
    case 'POST':
        // POST /api/products
        echo json_encode($controller->create());
        break;
    case 'PUT':
    case 'PATCH':
        if ($id) {
            // PUT/PATCH /api/products/{id}
            echo json_encode($controller->update($id));
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Product ID is required']);
        }
        break;
    case 'DELETE':
        if ($id) {
            // DELETE /api/products/{id}
            echo json_encode($controller->delete($id));
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Product ID is required']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}
?>

