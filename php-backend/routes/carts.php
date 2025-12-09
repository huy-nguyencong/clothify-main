<?php

require_once __DIR__ . '/../controllers/CartController.php';

$controller = new CartController($pdo);

switch ($method) {
    case 'GET':
        if (isset($parts[1]) && $parts[1] === 'admin') {
            // GET /api/carts/admin - Admin view all carts
            echo json_encode($controller->getAll());
        } else {
            // GET /api/carts - Customer view their own cart
            echo json_encode($controller->index());
        }
        break;
    case 'POST':
        if (isset($parts[1]) && $parts[1] === 'clear') {
            // POST /api/carts/clear
            echo json_encode($controller->clear());
        } else {
            // POST /api/carts - Add item to cart
            echo json_encode($controller->add());
        }
        break;
    case 'PUT':
    case 'PATCH':
        if ($id) {
            // PUT/PATCH /api/carts/{id}
            echo json_encode($controller->update($id));
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Cart ID is required']);
        }
        break;
    case 'DELETE':
        if ($id) {
            // DELETE /api/carts/{id}
            echo json_encode($controller->delete($id));
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Cart ID is required']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}
?>

