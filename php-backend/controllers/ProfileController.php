<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Admin.php';

class ProfileController
{
    private $userModel;
    private $customerModel;
    private $adminModel;
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
        $this->userModel = new User($pdo);
        $this->customerModel = new Customer($pdo);
        $this->adminModel = new Admin($pdo);
    }

    public function getProfile($userId)
    {
        try {
            $user = $this->userModel->getById($userId);

            if (!$user) {
                return [
                    'status' => 'error',
                    'message' => 'User not found'
                ];
            }

            unset($user['password']);

            if ($user['role'] === 'admin') {
                $roleData = $this->adminModel->getByUserId($userId);
            } else {
                $roleData = $this->customerModel->getByUserId($userId);
            }

            return [
                'status' => 'success',
                'data' => array_merge($user, $roleData ?: [])
            ];

        } catch (Exception $e) {
            return [
                'status' => 'error',
                'message' => 'Failed to get profile'
            ];
        }
    }

    public function updateProfile($userId, $data)
    {
        try {
            $user = $this->userModel->getById($userId);

            if (!$user) {
                return [
                    'status' => 'error',
                    'message' => 'User not found'
                ];
            }

            $this->pdo->beginTransaction();

            if (isset($data['fullname'])) {
                $stmt = $this->pdo->prepare("UPDATE users SET fullname = ? WHERE id = ?");
                $stmt->execute([$data['fullname'], $userId]);
            }

            if ($user['role'] === 'admin') {
                $this->adminModel->update($userId, [
                    'phone' => $data['phone'] ?? null,
                    'position' => $data['position'] ?? null
                ]);
            } else {
                $this->customerModel->update($userId, [
                    'age' => $data['age'] ?? null,
                    'gender' => $data['gender'] ?? null
                ]);
            }

            $this->pdo->commit();

            return [
                'status' => 'success',
                'message' => 'Profile updated successfully',
                'data' => $this->getProfile($userId)['data']
            ];

        } catch (Exception $e) {
            $this->pdo->rollBack();

            return [
                'status' => 'error',
                'message' => 'Failed to update profile'
            ];
        }
    }
}
?>