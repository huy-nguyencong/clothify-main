<?php

require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../helpers/SessionHelper.php';

class CartController
{
    private $cartModel;

    public function __construct($pdo)
    {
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

            $carts = $this->cartModel->getByCustomerId($user['id']);
            return ['status' => 'success', 'data' => $carts];
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function add()
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'customer') {
                http_response_code(401);
                return ['status' => 'error', 'message' => 'Authentication required'];
            }

            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validation
            if (empty($data['product_id']) || empty($data['quantity']) || empty($data['price'])) {
                http_response_code(400);
                return ['status' => 'error', 'message' => 'product_id, quantity, and price are required'];
            }

            $cartId = $this->cartModel->addItem(
                $user['id'],
                $data['product_id'],
                $data['quantity'],
                $data['price']
            );
            
            return ['status' => 'success', 'data' => ['id' => $cartId], 'message' => 'Item added to cart'];
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function update($id)
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'customer') {
                http_response_code(401);
                return ['status' => 'error', 'message' => 'Authentication required'];
            }

            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['quantity'])) {
                http_response_code(400);
                return ['status' => 'error', 'message' => 'quantity is required'];
            }

            $success = $this->cartModel->updateQuantity($id, $data['quantity']);
            if ($success) {
                return ['status' => 'success', 'message' => 'Cart updated successfully'];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Cart item not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function delete($id)
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'customer') {
                http_response_code(401);
                return ['status' => 'error', 'message' => 'Authentication required'];
            }

            $success = $this->cartModel->removeItem($id);
            if ($success) {
                return ['status' => 'success', 'message' => 'Item removed from cart'];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Cart item not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function clear()
    {
        try {
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'customer') {
                http_response_code(401);
                return ['status' => 'error', 'message' => 'Authentication required'];
            }

            $success = $this->cartModel->clearCart($user['id']);
            if ($success) {
                return ['status' => 'success', 'message' => 'Cart cleared successfully'];
            } else {
                return ['status' => 'error', 'message' => 'Failed to clear cart'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    // Admin methods
    public function getAll()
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

            $result = $this->cartModel->getAll($page, $limit, $search);
            return ['status' => 'success', 'data' => $result];
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
?>

