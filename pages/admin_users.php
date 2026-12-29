<?php

session_start();
require_once(__DIR__ . '/../utils/security.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: schedule.php");
    exit();
}

require_once('../database/connection.php');
require_once('../database/users.php');

$db = getDatabaseConnection();

$users = getAllUsersWithMembership($db);

ensure_csrf_token();

$successMsg = $_GET['success'] ?? null;
$csrf = $_SESSION['csrf'];
$currentUserId = $_SESSION['user_id'];

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/admin.tpl.php'); 

drawHeader();
drawAdminUsersList($users, $successMsg, $csrf, $currentUserId);
drawFooter();

?>