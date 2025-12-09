<?php

require_once __DIR__ . '/../controllers/OrderController.php';

$controller = new OrderController($pdo);

switch ($method) {
    case 'GET':
        if (isset($parts[1]) && $parts[1] === 'admin') {
            if (isset($parts[2])) {
                // GET /api/orders/admin/{orderCode} - Admin view order detail
                echo json_encode($controller->show($parts[2]));
            } else {
                // GET /api/orders/admin - Admin view all orders
                echo json_encode($controller->getAll());
            }
        } elseif ($id) {
            // GET /api/orders/{orderCode}
            echo json_encode($controller->show($id));
        } else {
            // GET /api/orders - Customer view their own orders
            echo json_encode($controller->index());
        }
        break;
    case 'POST':
        // POST /api/orders - Create order from cart
        echo json_encode($controller->create());
        break;
    case 'PUT':
    case 'PATCH':
        if ($id && isset($parts[1]) && $parts[1] === 'status') {
            // PUT/PATCH /api/orders/{orderCode}/status
            echo json_encode($controller->updateStatus($id));
        } elseif ($id) {
            // PUT/PATCH /api/orders/{orderCode}
            echo json_encode($controller->updateStatus($id));
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Order code is required']);
        }
        break;
    case 'DELETE':
        if ($id) {
            // DELETE /api/orders/{orderCode}
            echo json_encode($controller->delete($id));
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Order code is required']);
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
}
?>

