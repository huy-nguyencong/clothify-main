<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Customer.php';
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../helpers/SessionHelper.php';

class AuthController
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

    public function register($data)
    {
        try {
            $errors = $this->validateRegisterData($data);
            if (!empty($errors)) {
                return [
                    'status' => 'error',
                    'message' => 'Validation failed',
                    'error' => $errors
                ];
            }
            if ($this->userModel->emailExists($data['email'])) {
                return [
                    'status' => 'error',
                    'message' => 'Email already exists'
                ];
            }
            $this->pdo->beginTransaction();

            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

            $userId = $this->userModel->create([
                'email' => $data['email'],
                'password' => $hashedPassword,
                'fullname' => $data['fullname'],
            ]);
            $this->customerModel->create($userId);
            $this->pdo->commit();
            $user = $this->userModel->getById($userId);
            unset($user['password']);

            return [
                'status' => 'success',
                'message' => 'Registration successful',
                'data' => $user
            ];
        } catch (Exception $e) {
            $this->pdo->rollBack();

            error_log("Registration Error: " . $e->getMessage());

            return [
                'status' => 'error',
                'message' => 'Registration failed: ' . $e->getMessage()
            ];
        }
    }
    private function validateRegisterData($data)
    {
        $errors = [];

        if (empty($data['email'])) {
            $errors['email'] = 'Email is required';
        } elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Invalid email format';
        }

        if (empty($data['password'])) {
            $errors['password'] = 'Password is required';
        } elseif (strlen($data['password']) < 6) {
            $errors['password'] = 'Password must be at least 6 characters';
        }

        if (empty($data['confirm_password'])) {
            $errors['confirm_password'] = 'Confirm password is required';
        } elseif ($data['password'] !== $data['confirm_password']) {
            $errors['confirm_password'] = 'Passwords do not match';
        }

        if (empty($data['fullname'])) {
            $errors['fullname'] = 'Full name is required';
        }

        return $errors;
    }
    public function login($data)
    {
        try {
            if (empty($data['email']) || empty($data['password'])) {
                return [
                    'status' => 'error',
                    'message' => 'Email and password are required'
                ];
            }

            $user = $this->userModel->getByEmail($data['email']);

            if (!$user) {
                return [
                    'status' => 'error',
                    'message' => 'Invalid credentials'
                ];
            }

            if (!password_verify($data['password'], $user['password'])) {
                return [
                    'status' => 'error',
                    'message' => 'Invalid credentials'
                ];
            }

            unset($user['password']);

            // Lưu user vào session
            SessionHelper::setUser($user);

            return [
                'status' => 'success',
                'message' => 'Login successful',
                'data' => [
                    'user' => $user
                ]
            ];

        } catch (Exception $e) {
            error_log("Login Error: " . $e->getMessage());

            return [
                'status' => 'error',
                'message' => 'Login failed'
            ];
        }
    }

    public function logout()
    {
        SessionHelper::destroy();
        
        return [
            'status' => 'success',
            'message' => 'Logout successful'
        ];
    }

    public function checkAuth()
    {
        if (!SessionHelper::isLoggedIn()) {
            return [
                'status' => 'error',
                'message' => 'Not authenticated'
            ];
        }

        return [
            'status' => 'success',
            'data' => [
                'user' => SessionHelper::getUser()
            ]
        ];
    }

}