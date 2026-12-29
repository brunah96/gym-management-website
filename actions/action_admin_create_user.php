<?php
session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/users.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../pages/schedule.php");
    exit;
}

if (!isset($_POST['csrf']) || !isset($_SESSION['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/admin_create_user.php?error=" . urlencode("Invalid CSRF token"));
    exit;
}

$db = getDatabaseConnection();

$name = trim($_POST['name']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$role = $_POST['role'];

$result = createUser($db, $name, $username, $password, $role);

if (isset($result['error'])) {
    header("Location: ../pages/admin_create_user.php?error=" . urlencode($result['error']));
    exit;
}

header("Location: ../pages/admin_users.php?success=User+created+successfully");
exit;
