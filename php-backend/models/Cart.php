<?php

class Cart
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getByCustomerId($customerId)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT c.*, p.id as product_id, p.name as product_name, p.price, p.stock,
                       (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) as product_image
                FROM carts c
                INNER JOIN product_cart pc ON c.id = pc.cart_id
                INNER JOIN products p ON pc.product_id = p.id
                WHERE c.customer_id = ?
                ORDER BY c.created_at DESC
            ");
            $stmt->execute([$customerId]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Cart getByCustomerId error: " . $e->getMessage());
            return [];
        }
    }

    public function addItem($customerId, $productId, $quantity, $price)
    {
        try {
            $this->pdo->beginTransaction();

            // Check if cart item already exists
            $checkStmt = $this->pdo->prepare("
                SELECT c.id 
                FROM carts c
                INNER JOIN product_cart pc ON c.id = pc.cart_id
                WHERE c.customer_id = ? AND pc.product_id = ?
            ");
            $checkStmt->execute([$customerId, $productId]);
            $existingCart = $checkStmt->fetch();

            if ($existingCart) {
                // Update quantity
                $updateStmt = $this->pdo->prepare("
                    UPDATE carts 
                    SET quantity = quantity + ?, price = ?
                    WHERE id = ?
                ");
                $updateStmt->execute([$quantity, $price, $existingCart['id']]);
                $cartId = $existingCart['id'];
            } else {
                // Create new cart item
                $stmt = $this->pdo->prepare("
                    INSERT INTO carts (customer_id, quantity, price)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$customerId, $quantity, $price]);
                $cartId = $this->pdo->lastInsertId();

                // Link product to cart
                $linkStmt = $this->pdo->prepare("
                    INSERT INTO product_cart (cart_id, product_id)
                    VALUES (?, ?)
                ");
                $linkStmt->execute([$cartId, $productId]);
            }

            $this->pdo->commit();
            return $cartId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Cart addItem error: " . $e->getMessage());
            throw $e;
        }
    }

    public function updateQuantity($cartId, $quantity)
    {
        try {
            $stmt = $this->pdo->prepare("
                UPDATE carts 
                SET quantity = ?
                WHERE id = ?
            ");
            return $stmt->execute([$quantity, $cartId]);
        } catch (Exception $e) {
            error_log("Cart updateQuantity error: " . $e->getMessage());
            throw $e;
        }
    }

    public function removeItem($cartId)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM carts WHERE id = ?");
            return $stmt->execute([$cartId]);
        } catch (Exception $e) {
            error_log("Cart removeItem error: " . $e->getMessage());
            throw $e;
        }
    }

    public function clearCart($customerId)
    {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM carts WHERE customer_id = ?");
            return $stmt->execute([$customerId]);
        } catch (Exception $e) {
            error_log("Cart clearCart error: " . $e->getMessage());
            throw $e;
        }
    }

    public function getAll($page = 1, $limit = 20, $search = '')
    {
        try {
            $offset = ($page - 1) * $limit;
            $where = [];
            $params = [];

            if (!empty($search)) {
                $where[] = "(u.fullname LIKE ? OR u.email LIKE ? OR p.name LIKE ?)";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
            }

            $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

            // Get total count
            $countSql = "
                SELECT COUNT(DISTINCT c.id)
                FROM carts c
                INNER JOIN customers cust ON c.customer_id = cust.user_id
                INNER JOIN users u ON cust.user_id = u.id
                INNER JOIN product_cart pc ON c.id = pc.cart_id
                INNER JOIN products p ON pc.product_id = p.id
                $whereClause
            ";
            $countStmt = $this->pdo->prepare($countSql);
            $countStmt->execute($params);
            $total = $countStmt->fetchColumn();

            // Get carts
            $sql = "
                SELECT c.*, 
                       u.fullname as customer_name, 
                       u.email as customer_email,
                       p.id as product_id,
                       p.name as product_name,
                       p.price as product_price,
                       (SELECT image FROM product_images WHERE product_id = p.id LIMIT 1) as product_image
                FROM carts c
                INNER JOIN customers cust ON c.customer_id = cust.user_id
                INNER JOIN users u ON cust.user_id = u.id
                INNER JOIN product_cart pc ON c.id = pc.cart_id
                INNER JOIN products p ON pc.product_id = p.id
                $whereClause
                ORDER BY c.created_at DESC
                LIMIT ? OFFSET ?
            ";
            
            $params[] = $limit;
            $params[] = $offset;
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $carts = $stmt->fetchAll();

            return [
                'carts' => $carts,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'total_pages' => ceil($total / $limit)
            ];
        } catch (Exception $e) {
            error_log("Cart getAll error: " . $e->getMessage());
            return [
                'carts' => [],
                'total' => 0,
                'page' => 1,
                'limit' => $limit,
                'total_pages' => 0
            ];
        }
    }
}
?>

