<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/users.php');

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/register.php?error=Invalid+CSRF+token");
    exit();
}

$db = getDatabaseConnection();

$name = trim($_POST['name']);
$username = trim($_POST['username']);
$password = $_POST['password'];
$role = $_POST['role'] ?? 'Member';

$result = createUser($db, $name, $username, $password, $role);

if (isset($result['error'])) {
    header("Location: ../pages/register.php?error=" . urlencode($result['error']));
    exit;
}

$_SESSION['user_id'] = $result['user_id'];
$_SESSION['role'] = $role;
$_SESSION['user_name'] = $name;

header("Location: ../pages/schedule.php");
exit;
?>