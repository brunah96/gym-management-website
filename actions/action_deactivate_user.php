<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/admin.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../pages/schedule.php"); exit(); }
if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) { header("Location: ../pages/admin_users.php?error=Security+token+invalid"); exit(); }

$user_id = (int)$_POST['user_id'];
$db = getDatabaseConnection();

try {
    deactivateUser($db, $user_id);
    header("Location: ../pages/admin_users.php?success=User+deactivated+successfully");
    exit();
} catch (PDOException $e) {
    header("Location: ../pages/admin_users.php?error=Failed+to+deactivate+user");
    exit();
}