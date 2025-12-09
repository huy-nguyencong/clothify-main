<?php

require_once __DIR__ . '/../helpers/SessionHelper.php';

class AuthMiddleware
{
    public static function authenticate()
    {
        if (!SessionHelper::isLoggedIn()) {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Not authenticated. Please login.'
            ]);
            exit;
        }

        return SessionHelper::getUser();
    }

    public static function isAdmin()
    {
        $user = self::authenticate();

        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode([
                'status' => 'error',
                'message' => 'Admin access required'
            ]);
            exit;
        }

        return $user;
    }
}
?>
