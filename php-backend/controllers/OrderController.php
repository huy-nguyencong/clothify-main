<?php

require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../helpers/SessionHelper.php';

class OrderController
{
    private $orderModel;
    private $cartModel;

    public function __construct($pdo)
    {
        $this->orderModel = new Order($pdo);
        $this->cartModel = new Cart($pdo);
        SessionHelper::start();
    }

    public function index()
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'customer') {
                http_response_code(401);
                return ['status' => 'error', 'message' => 'Authentication required'];
            }

            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

            $result = $this->orderModel->getByCustomerId($user['id'], $page, $limit);
            return ['status' => 'success', 'data' => $result];
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function show($orderCode)
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user) {
                http_response_code(401);
                return ['status' => 'error', 'message' => 'Authentication required'];
            }

            $order = $this->orderModel->getByOrderCode($orderCode);
            if ($order) {
                // Check if user owns this order or is admin
                if ($user['role'] !== 'admin' && $order['customer_id'] !== $user['id']) {
                    http_response_code(403);
                    return ['status' => 'error', 'message' => 'Access denied'];
                }
                return ['status' => 'success', 'data' => $order];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Order not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function create()
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'customer') {
                http_response_code(401);
                return ['status' => 'error', 'message' => 'Authentication required'];
            }

            $data = json_decode(file_get_contents('php://input'), true);
            
            // Get cart items
            $cartItems = $this->cartModel->getByCustomerId($user['id']);
            if (empty($cartItems)) {
                http_response_code(400);
                return ['status' => 'error', 'message' => 'Cart is empty'];
            }

            // Calculate totals
            $totalAmount = 0;
            $totalQuantity = 0;
            $items = [];

            foreach ($cartItems as $item) {
                $totalAmount += $item['price'] * $item['quantity'];
                $totalQuantity += $item['quantity'];
                $items[] = [
                    'product_id' => $item['product_id']
                ];
            }

            $discountAmount = isset($data['discount_amount']) ? (float)$data['discount_amount'] : 0;
            $totalAmount -= $discountAmount;

            // Create order
            $orderCode = $this->orderModel->create(
                $user['id'],
                $items,
                $totalAmount,
                $totalQuantity,
                $discountAmount
            );

            // Clear cart after order creation
            $this->cartModel->clearCart($user['id']);
            
            return ['status' => 'success', 'data' => ['order_code' => $orderCode], 'message' => 'Order created successfully'];
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function updateStatus($orderCode)
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'admin') {
                http_response_code(403);
                return ['status' => 'error', 'message' => 'Admin access required'];
            }

            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['status'])) {
                http_response_code(400);
                return ['status' => 'error', 'message' => 'status is required'];
            }

            $success = $this->orderModel->updateStatus($orderCode, $data['status']);
            if ($success) {
                return ['status' => 'success', 'message' => 'Order status updated successfully'];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Order not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function delete($orderCode)
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'admin') {
                http_response_code(403);
                return ['status' => 'error', 'message' => 'Admin access required'];
            }

            $success = $this->orderModel->delete($orderCode);
            if ($success) {
                return ['status' => 'success', 'message' => 'Order deleted successfully'];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Order not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    // Admin methods
    public function getAll($page = 1, $limit = 20, $search = '', $status = null)
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'admin') {
                http_response_code(403);
                return ['status' => 'error', 'message' => 'Admin access required'];
            }

            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';
            $status = isset($_GET['status']) ? trim($_GET['status']) : null;

            $result = $this->orderModel->getAll($page, $limit, $search, $status);
            return ['status' => 'success', 'data' => $result];
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
?>

