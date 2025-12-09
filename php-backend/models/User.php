<?php

class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getAll()
    {
        try {
            $stmt = $this->pdo->query("SELECT * FROM users");
            $result = $stmt->fetchAll();
            return $result;
        } catch (Exception $e) {
            error_log("Database Error: " . $e->getMessage());
            return [];
        }
    }

    public function getByEmail($email)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        try {
            // Generate UUID
            $stmt = $this->pdo->query("SELECT UUID() as uuid");
            $result = $stmt->fetch();
            $userId = $result['uuid'];

            // Insert with explicit UUID
            $stmt = $this->pdo->prepare("
                INSERT INTO users (id, email, password, fullname, role)
                VALUES (?, ?, ?, ?, ?)
            ");

            $success = $stmt->execute([
                $userId,
                $data['email'],
                $data['password'],
                $data['fullname'],
                $data['role'] ?? 'customer'
            ]);

            if (!$success) {
                throw new Exception("Failed to insert user");
            }

            return $userId;

        } catch (Exception $e) {
            error_log("User create error: " . $e->getMessage());
            throw $e;
        }
    }

    public function emailExists($email)
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetchColumn() > 0;
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET fullname = ?, avatar = ?
            WHERE id = ?
        ");

        return $stmt->execute([
            $data['fullname'] ?? null,
            $data['avatar'] ?? null,
            $id
        ]);
    }
}
?>