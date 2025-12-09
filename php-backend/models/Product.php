<?php

class Product
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll($page = 1, $limit = 12, $search = '', $categoryId = null)
    {
        try {
            $offset = ($page - 1) * $limit;
            $where = [];
            $params = [];

            if (!empty($search)) {
                $where[] = "(p.name LIKE ? OR p.description LIKE ?)";
                $params[] = "%{$search}%";
                $params[] = "%{$search}%";
            }

            if ($categoryId !== null) {
                $where[] = "p.categoryId = ?";
                $params[] = $categoryId;
            }

            $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

            // Get total count
            $countSql = "SELECT COUNT(*) FROM products p $whereClause";
            $countStmt = $this->pdo->prepare($countSql);
            $countStmt->execute($params);
            $total = $countStmt->fetchColumn();

            // Get products (no subquery - much faster)
            $sql = "SELECT p.*, c.name as categoryName
                    FROM products p
                    LEFT JOIN categories c ON p.categoryId = c.id
                    $whereClause
                    ORDER BY p.created_at DESC
                    LIMIT ? OFFSET ?";
            
            $limitParams = $params;
            $limitParams[] = $limit;
            $limitParams[] = $offset;
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($limitParams);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Get all images for these products in ONE query (avoid N+1 problem)
            if (!empty($products)) {
                $productIds = array_column($products, 'id');
                $placeholders = implode(',', array_fill(0, count($productIds), '?'));
                
                // Get all images for these products in one query
                $imgSql = "SELECT productId, image FROM productImages WHERE productId IN ($placeholders) ORDER BY productId, id";
                $imgStmt = $this->pdo->prepare($imgSql);
                $imgStmt->execute($productIds);
                $allImages = $imgStmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Group images by productId
                $imagesByProduct = [];
                foreach ($allImages as $img) {
                    $imagesByProduct[$img['productId']][] = $img['image'];
                }
                
                // Attach images to products and set mainImage
                foreach ($products as &$product) {
                    $product['images'] = $imagesByProduct[$product['id']] ?? [];
                    $product['mainImage'] = !empty($product['images']) ? $product['images'][0] : null;
                }
            }

            return [
                'products' => $products,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'total_pages' => ceil($total / $limit)
            ];
        } catch (Exception $e) {
            error_log("Product getAll error: " . $e->getMessage());
            return [
                'products' => [],
                'total' => 0,
                'page' => 1,
                'limit' => $limit,
                'total_pages' => 0
            ];
        }
    }

    public function getById($id)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.name as categoryName
                FROM products p
                LEFT JOIN categories c ON p.categoryId = c.id
                WHERE p.id = ?
            ");
            $stmt->execute([$id]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                // Get all related data in parallel queries (faster than sequential)
                $imagesStmt = $this->pdo->prepare("SELECT image FROM productImages WHERE productId = ? ORDER BY id");
                $sizesStmt = $this->pdo->prepare("SELECT sizeName FROM productSizes WHERE productId = ? ORDER BY id");
                $colorsStmt = $this->pdo->prepare("SELECT colorName FROM productColors WHERE productId = ? ORDER BY id");
                
                $imagesStmt->execute([$id]);
                $sizesStmt->execute([$id]);
                $colorsStmt->execute([$id]);
                
                $product['images'] = $imagesStmt->fetchAll(PDO::FETCH_COLUMN);
                $product['sizes'] = $sizesStmt->fetchAll(PDO::FETCH_COLUMN);
                $product['colors'] = $colorsStmt->fetchAll(PDO::FETCH_COLUMN);
            }

            return $product;
        } catch (Exception $e) {
            error_log("Product getById error: " . $e->getMessage());
            return null;
        }
    }

    public function getBySlug($slug)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT p.*, c.name as categoryName
                FROM products p
                LEFT JOIN categories c ON p.categoryId = c.id
                WHERE p.slug = ?
            ");
            $stmt->execute([$slug]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                // Get all related data in parallel queries (faster than sequential)
                $imagesStmt = $this->pdo->prepare("SELECT image FROM productImages WHERE productId = ? ORDER BY id");
                $sizesStmt = $this->pdo->prepare("SELECT sizeName FROM productSizes WHERE productId = ? ORDER BY id");
                $colorsStmt = $this->pdo->prepare("SELECT colorName FROM productColors WHERE productId = ? ORDER BY id");
                
                $imagesStmt->execute([$product['id']]);
                $sizesStmt->execute([$product['id']]);
                $colorsStmt->execute([$product['id']]);
                
                $product['images'] = $imagesStmt->fetchAll(PDO::FETCH_COLUMN);
                $product['sizes'] = $sizesStmt->fetchAll(PDO::FETCH_COLUMN);
                $product['colors'] = $colorsStmt->fetchAll(PDO::FETCH_COLUMN);
            }

            return $product;
        } catch (Exception $e) {
            error_log("Product getBySlug error: " . $e->getMessage());
            return null;
        }
    }

    public function create($data)
    {
        try {
            $this->pdo->beginTransaction();

            // Generate slug
            $slug = $this->generateSlug($data['name']);

            // Insert product
            $stmt = $this->pdo->prepare("
                INSERT INTO products (name, description, price, stock, categoryId, slug, adminId)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $data['name'],
                $data['description'] ?? null,
                $data['price'],
                $data['stock'] ?? 0,
                $data['categoryId'] ?? null,
                $slug,
                $data['adminId'] ?? null
            ]);

            $productId = $this->pdo->lastInsertId();

            // Insert images
            if (!empty($data['images'])) {
                $imgStmt = $this->pdo->prepare("INSERT INTO productImages (productId, image) VALUES (?, ?)");
                foreach ($data['images'] as $image) {
                    $imgStmt->execute([$productId, $image]);
                }
            }

            // Insert sizes
            if (!empty($data['sizes'])) {
                $sizeStmt = $this->pdo->prepare("INSERT INTO productSizes (productId, sizeName) VALUES (?, ?)");
                foreach ($data['sizes'] as $size) {
                    $sizeStmt->execute([$productId, $size]);
                }
            }

            // Insert colors
            if (!empty($data['colors'])) {
                $colorStmt = $this->pdo->prepare("INSERT INTO productColors (productId, colorName) VALUES (?, ?)");
                foreach ($data['colors'] as $color) {
                    $colorStmt->execute([$productId, $color]);
                }
            }

            $this->pdo->commit();
            return $productId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Product create error: " . $e->getMessage());
            throw $e;
        }
    }

    public function update($id, $data)
    {
        try {
            $this->pdo->beginTransaction();

            // Update product
            $updateFields = [];
            $params = [];

            if (isset($data['name'])) {
                $updateFields[] = "name = ?";
                $params[] = $data['name'];
                // Update slug if name changed
                $slug = $this->generateSlug($data['name']);
                $updateFields[] = "slug = ?";
                $params[] = $slug;
            }
            if (isset($data['description'])) {
                $updateFields[] = "description = ?";
                $params[] = $data['description'];
            }
            if (isset($data['price'])) {
                $updateFields[] = "price = ?";
                $params[] = $data['price'];
            }
            if (isset($data['stock'])) {
                $updateFields[] = "stock = ?";
                $params[] = $data['stock'];
            }
            if (isset($data['categoryId'])) {
                $updateFields[] = "categoryId = ?";
                $params[] = $data['categoryId'];
            }

            if (!empty($updateFields)) {
                $params[] = $id;
                $sql = "UPDATE products SET " . implode(", ", $updateFields) . " WHERE id = ?";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute($params);
            }

            // Update images if provided
            if (isset($data['images'])) {
                // Delete old images
                $delStmt = $this->pdo->prepare("DELETE FROM productImages WHERE productId = ?");
                $delStmt->execute([$id]);

                // Insert new images
                if (!empty($data['images'])) {
                    $imgStmt = $this->pdo->prepare("INSERT INTO productImages (productId, image) VALUES (?, ?)");
                    foreach ($data['images'] as $image) {
                        $imgStmt->execute([$id, $image]);
                    }
                }
            }

            // Update sizes if provided
            if (isset($data['sizes'])) {
                $delStmt = $this->pdo->prepare("DELETE FROM productSizes WHERE productId = ?");
                $delStmt->execute([$id]);

                if (!empty($data['sizes'])) {
                    $sizeStmt = $this->pdo->prepare("INSERT INTO productSizes (productId, sizeName) VALUES (?, ?)");
                    foreach ($data['sizes'] as $size) {
                        $sizeStmt->execute([$id, $size]);
                    }
                }
            }

            // Update colors if provided
            if (isset($data['colors'])) {
                $delStmt = $this->pdo->prepare("DELETE FROM productColors WHERE productId = ?");
                $delStmt->execute([$id]);

                if (!empty($data['colors'])) {
                    $colorStmt = $this->pdo->prepare("INSERT INTO productColors (productId, colorName) VALUES (?, ?)");
                    foreach ($data['colors'] as $color) {
                        $colorStmt->execute([$id, $color]);
                    }
                }
            }

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Product update error: " . $e->getMessage());
            throw $e;
        }
    }

    public function delete($id)
    {
        try {
            // Delete related records first (cascade should handle this, but being explicit)
            $this->pdo->prepare("DELETE FROM productImages WHERE productId = ?")->execute([$id]);
            $this->pdo->prepare("DELETE FROM productSizes WHERE productId = ?")->execute([$id]);
            $this->pdo->prepare("DELETE FROM productColors WHERE productId = ?")->execute([$id]);
            
            // Delete product
            $stmt = $this->pdo->prepare("DELETE FROM products WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (Exception $e) {
            error_log("Product delete error: " . $e->getMessage());
            throw $e;
        }
    }

    private function generateSlug($name)
    {
        // Convert Vietnamese to ASCII
        $slug = $name;
        $slug = preg_replace('/[àáạảãâầấậẩẫăằắặẳẵ]/u', 'a', $slug);
        $slug = preg_replace('/[èéẹẻẽêềếệểễ]/u', 'e', $slug);
        $slug = preg_replace('/[ìíịỉĩ]/u', 'i', $slug);
        $slug = preg_replace('/[òóọỏõôồốộổỗơờớợởỡ]/u', 'o', $slug);
        $slug = preg_replace('/[ùúụủũưừứựửữ]/u', 'u', $slug);
        $slug = preg_replace('/[ỳýỵỷỹ]/u', 'y', $slug);
        $slug = preg_replace('/[đ]/u', 'd', $slug);
        $slug = preg_replace('/[ÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴ]/u', 'A', $slug);
        $slug = preg_replace('/[ÈÉẸẺẼÊỀẾỆỂỄ]/u', 'E', $slug);
        $slug = preg_replace('/[ÌÍỊỈĨ]/u', 'I', $slug);
        $slug = preg_replace('/[ÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠ]/u', 'O', $slug);
        $slug = preg_replace('/[ÙÚỤỦŨƯỪỨỰỬỮ]/u', 'U', $slug);
        $slug = preg_replace('/[ỲÝỴỶỸ]/u', 'Y', $slug);
        $slug = preg_replace('/[Đ]/u', 'D', $slug);

        // Convert to lowercase
        $slug = strtolower($slug);
        
        // Replace spaces and special characters with hyphens
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
        
        // Remove leading/trailing hyphens
        $slug = trim($slug, '-');

        // Make unique if needed
        $originalSlug = $slug;
        $counter = 1;
        while ($this->slugExists($slug)) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function slugExists($slug)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM products WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetchColumn() > 0;
    }
}
?>

