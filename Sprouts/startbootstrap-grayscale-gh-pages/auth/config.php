<?php
// Error reporting (disable on production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// DB CREDENTIALS — XAMPP defaults
define('DB_HOST', 'localhost');     // or 127.0.0.1
define('DB_NAME', 'sprouts_app');   // must match database name in phpMyAdmin
define('DB_USER', 'root');          // default user
define('DB_PASS', '');              // empty password for XAMPP root

// PDO connection
try {
  $pdo = new PDO(
    'mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',
    DB_USER,
    DB_PASS,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
  );
} catch (PDOException $e) {
  exit('DB connection failed: '.$e->getMessage());
}

// Simple helper: redirect
function redirect($path) {
  header("Location: $path");
  exit;
}

// Require login for protected pages
function require_login() {
  if (empty($_SESSION['user_id'])) {
    redirect('login.php');
  }
}
