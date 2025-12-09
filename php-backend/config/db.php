<?php

require_once __DIR__ . '/env.php';

if (!defined('DB_HOST') || !defined('DB_NAME') || !defined('DB_CHARSET') || !defined('DB_USER') || !defined('DB_PASS')) {
  http_response_code(500);
  die(json_encode([
    'status' => 'error',
    'message' => 'Database environment constants not defined. Ensure env.php defines DB_HOST, DB_NAME, DB_CHARSET, DB_USER and DB_PASS'
  ]));
}

try {
  $pdo = new PDO(
    "mysql:host=" . getenv('DB_HOST') . ";dbname=" . getenv('DB_NAME') . ";charset=" . getenv('DB_CHARSET'),
    getenv('DB_USER'),
    getenv('DB_PASS'),
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
      PDO::ATTR_PERSISTENT => true,
    ]
  );
} catch (PDOException $e) {
  http_response_code(500);
  die(json_encode([
    'status' => 'error',
    'message' => 'Database connection failed: ' . $e->getMessage()
  ]));
}