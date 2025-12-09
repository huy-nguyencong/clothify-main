<?php
require_once __DIR__ . '/../models/User.php';
class UserController
{
    private $userModel;

    public function __construct($pdo)
    {
        $this->userModel = new User($pdo);
    }

    public function index()
    {
        $users = $this->userModel->getAll();
        return ['status' => 'success', 'data' => $users];
    }

    public function show($id)
    {

    }
}