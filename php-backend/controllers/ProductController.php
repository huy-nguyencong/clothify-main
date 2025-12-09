<?php

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    private $productModel;

    public function __construct($pdo)
    {
        $this->productModel = new Product($pdo);
    }

    public function index()
    {
        try {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 12;
            $search = isset($_GET['search']) ? trim($_GET['search']) : '';
            $categoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;

            $result = $this->productModel->getAll($page, $limit, $search, $categoryId);
            return ['status' => 'success', 'data' => $result];
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function show($id)
    {
        try {
            $product = $this->productModel->getById($id);
            if ($product) {
                return ['status' => 'success', 'data' => $product];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Product not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function showBySlug($slug)
    {
        try {
            $product = $this->productModel->getBySlug($slug);
            if ($product) {
                return ['status' => 'success', 'data' => $product];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Product not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function create()
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Validation
            if (empty($data['name']) || empty($data['price'])) {
                http_response_code(400);
                return ['status' => 'error', 'message' => 'Name and price are required'];
            }

            // Get admin_id from session
            require_once __DIR__ . '/../helpers/SessionHelper.php';
            SessionHelper::start();
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'admin') {
                http_response_code(403);
                return ['status' => 'error', 'message' => 'Admin access required'];
            }

            $data['admin_id'] = $user['id'];
            $productId = $this->productModel->create($data);
            
            return ['status' => 'success', 'data' => ['id' => $productId], 'message' => 'Product created successfully'];
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function update($id)
    {
        try {
            $data = json_decode(file_get_contents('php://input'), true);
            
            // Get admin_id from session
            require_once __DIR__ . '/../helpers/SessionHelper.php';
            SessionHelper::start();
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'admin') {
                http_response_code(403);
                return ['status' => 'error', 'message' => 'Admin access required'];
            }

            $success = $this->productModel->update($id, $data);
            if ($success) {
                return ['status' => 'success', 'message' => 'Product updated successfully'];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Product not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }

    public function delete($id)
    {
        try {
            // Check admin access
            require_once __DIR__ . '/../helpers/SessionHelper.php';
            SessionHelper::start();
            $user = SessionHelper::getUser();
            if (!$user || $user['role'] !== 'admin') {
                http_response_code(403);
                return ['status' => 'error', 'message' => 'Admin access required'];
            }

            $success = $this->productModel->delete($id);
            if ($success) {
                return ['status' => 'success', 'message' => 'Product deleted successfully'];
            } else {
                http_response_code(404);
                return ['status' => 'error', 'message' => 'Product not found'];
            }
        } catch (Exception $e) {
            http_response_code(500);
            return ['status' => 'error', 'message' => $e->getMessage()];
        }
    }
}
?>

