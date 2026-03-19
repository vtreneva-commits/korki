<?php
session_start();
$host = 'localhost';
$dbname = 'korok';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitizeInput($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function validateLogin($login) {
    return preg_match('/^[a-zA-Z0-9]{6,}$/', $login);
}

function validatePassword($password) {
    return strlen($password) >= 8;
}

function validateFullName($name) {
    return preg_match('/^[а-яА-ЯёЁ\s]+$/u', $name);
}

function validatePhone($phone) {
    return preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone);
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
?>