<?php

class Admin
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
                INSERT INTO admins (user_id) 
                VALUES (?)
            ");
            return $stmt->execute([$userId]);
        } catch (Exception $e) {
            error_log("Admin create error: " . $e->getMessage());
            throw $e;
        }
    }

    public function getByUserId($userId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM admins WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function update($userId, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE admins 
            SET phone = ?, position = ?
            WHERE user_id = ?
        ");
        return $stmt->execute([
            $data['phone'] ?? null,
            $data['position'] ?? null,
            $userId
        ]);
    }
}
?>