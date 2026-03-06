<?php
session_start();
$DB_HOST = 'localhost';
$DB_NAME = 'library_db';
$DB_USER = 'root';
$DB_PASS = '';

try {
  $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (Exception $e) {
  die('DB connection failed: ' . $e->getMessage());
}

function isLoggedIn() { return isset($_SESSION['user_id']); }
function currentUser($pdo) {
  if (!isLoggedIn()) return null;
  $stmt = $pdo->prepare('SELECT id, name, email, is_admin FROM users WHERE id = ?');
  $stmt->execute([$_SESSION['user_id']]);
  return $stmt->fetch();
}
function requireLogin() { if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; } }
?>