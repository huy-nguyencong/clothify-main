<?php

class Order
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($customerId, $items, $totalAmount, $totalQuantity, $discountAmount = 0)
    {
        try {
            $this->pdo->beginTransaction();

            // Generate order code
            $orderCode = $this->generateOrderCode();

            // Create order
            $stmt = $this->pdo->prepare("
                INSERT INTO orders (orderCode, customerId, totalAmount, totalQuantity, discountAmount, status)
                VALUES (?, ?, ?, ?, ?, 'pending')
            ");
            $stmt->execute([$orderCode, $customerId, $totalAmount, $totalQuantity, $discountAmount]);

            // Link products to order
            $linkStmt = $this->pdo->prepare("
                INSERT INTO productOrder (orderCode, productId)
                VALUES (?, ?)
            ");
            foreach ($items as $item) {
                $linkStmt->execute([$orderCode, $item['productId']]);
            }

            $this->pdo->commit();
            return $orderCode;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Order create error: " . $e->getMessage());
            throw $e;
        }
    }

    public function getByCustomerId($customerId, $page = 1, $limit = 10)
    {
        try {
            $offset = ($page - 1) * $limit;

            // Get total count
            $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM orders WHERE customerId = ?");
            $countStmt->execute([$customerId]);
            $total = $countStmt->fetchColumn();

            // Get orders
            $stmt = $this->pdo->prepare("
                SELECT o.*
                FROM orders o
                WHERE o.customerId = ?
                ORDER BY o.created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$customerId, $limit, $offset]);
            $orders = $stmt->fetchAll();

            // Get products for each order
            foreach ($orders as &$order) {
                $productStmt = $this->pdo->prepare("
                    SELECT p.*, 
                           (SELECT image FROM productImages WHERE productId = p.id LIMIT 1) as productImage
                    FROM products p
                    INNER JOIN productOrder po ON p.id = po.productId
                    WHERE po.orderCode = ?
                ");
                $productStmt->execute([$order['orderCode']]);
                $order['products'] = $productStmt->fetchAll();
            }

            return [
                'orders' => $orders,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'total_pages' => ceil($total / $limit)
            ];
        } catch (Exception $e) {
            error_log("Order getByCustomerId error: " . $e->getMessage());
            return [
                'orders' => [],
                'total' => 0,
                'page' => 1,
                'limit' => $limit,
                'totalPages' => 0
            ];
        }
    }

    public function getByOrderCode($orderCode)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT o.*, u.fullName as customerName, u.email as customerEmail
                FROM orders o
                INNER JOIN customers c ON o.customerId = c.userId
                INNER JOIN users u ON c.userId = u.userId
                WHERE o.orderCode = ?
            ");
            $stmt->execute([$orderCode]);
            $order = $stmt->fetch();

            if ($order) {
                // Get products
                $productStmt = $this->pdo->prepare("
                    SELECT p.*, 
                           (SELECT image FROM productImages WHERE productId = p.id LIMIT 1) as productImage
                    FROM products p
                    INNER JOIN productOrder po ON p.id = po.productId
                    WHERE po.orderCode = ?
                ");
                $productStmt->execute([$orderCode]);
                $order['products'] = $productStmt->fetchAll();
            }

            return $order;
        } catch (Exception $e) {
            error_log("Order getByOrderCode error: " . $e->getMessage());
            return null;
        }
    }

    public function getAll($page = 1, $limit = 20, $search = '', $status = null)
    {
        try {
            $offset = ($page - 1) * $limit;
            $where = [];
            $params = [];

            if (!empty($search)) {
                $where[] = "(o.orderCode LIKE ? OR u.fullname LIKE ? OR u.email LIKE ?)";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
            }

            if ($status !== null && $status !== 'all') {
                $where[] = "o.status = ?";
                $params[] = $status;
            }

            $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

            // Get total count
            $countSql = "
                SELECT COUNT(*)
                FROM orders o
                INNER JOIN customers c ON o.customerId = c.userId
                INNER JOIN users u ON c.userId = u.id
                $whereClause
            ";
            $countStmt = $this->pdo->prepare($countSql);
            $countStmt->execute($params);
            $total = $countStmt->fetchColumn();

            // Get orders
            $sql = "
                SELECT o.*, u.fullname as customerName, u.email as customerEmail
                FROM orders o
                INNER JOIN customers c ON o.customerId = c.userId
                INNER JOIN users u ON c.userId = u.id
                $whereClause
                ORDER BY o.created_at DESC
                LIMIT ? OFFSET ?
            ";

            $limitParams = $params;
            $limitParams[] = $limit;
            $limitParams[] = $offset;
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($limitParams);
            $orders = $stmt->fetchAll();

            // Get products for each order
            foreach ($orders as &$order) {
                $productStmt = $this->pdo->prepare("
                    SELECT p.*, 
                           (SELECT image FROM productImages WHERE productId = p.id LIMIT 1) as productImage
                    FROM products p
                    INNER JOIN productOrder po ON p.id = po.productId
                    WHERE po.orderCode = ?
                ");
                $productStmt->execute([$order['orderCode']]);
                $order['products'] = $productStmt->fetchAll();
            }

            return [
                'orders' => $orders,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'total_pages' => ceil($total / $limit)
            ];
        } catch (Exception $e) {
            error_log("Order getAll error: " . $e->getMessage());
            return [
                'orders' => [],
                'total' => 0,
                'page' => 1,
                'limit' => $limit,
                'total_pages' => 0
            ];
        }
    }

    public function updateStatus($orderCode, $status)
    {
        try {
            $validStatuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];
            if (!in_array($status, $validStatuses)) {
                throw new Exception("Invalid status: $status");
            }

            $stmt = $this->pdo->prepare("
                UPDATE orders 
                SET status = ?
                WHERE orderCode = ?
            ");
            return $stmt->execute([$status, $orderCode]);
        } catch (Exception $e) {
            error_log("Order updateStatus error: " . $e->getMessage());
            throw $e;
        }
    }

    public function delete($orderCode)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM orders WHERE orderCode = ?");
            return $stmt->execute([$orderCode]);
        } catch (Exception $e) {
            error_log("Order delete error: " . $e->getMessage());
            throw $e;
        }
    }

    private function generateOrderCode()
    {
        $prefix = 'ORD';
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        return $prefix . $date . $random;
    }
}
?>

