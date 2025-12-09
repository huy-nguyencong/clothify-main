<?php

class Customer
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($userId)
    {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO customers (user_id) 
                VALUES (?)
            ");
            return $stmt->execute([$userId]);
        } catch (Exception $e) {
            error_log("Customer create error: " . $e->getMessage());
            throw $e;
        }
    }

    public function getByUserId($userId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM customers WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function update($userId, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE customers 
            SET phone = ?, gender = ?, age = ?
            WHERE user_id = ?
        ");
        return $stmt->execute([
            $data['phone'] ?? null,
            $data['gender'] ?? null,
            $data['age'] ?? null,
            $userId
        ]);
    }
}
?>