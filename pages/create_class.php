<?php
session_start();

require_once (__DIR__ . '/../utils/security.php');
ensure_csrf_token();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/trainers.php');

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Trainer' && $_SESSION['role'] !== 'Admin')) {
    header("Location: schedule.php?error=Unauthorized");
    exit;
}

$db = getDatabaseConnection();
$trainers = [];
$userRole = $_SESSION['role'];
$csrf = $_SESSION['csrf'];

if ($userRole === 'Admin') {
     $trainers = getAllTrainers($db);
}

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/schedule.tpl.php');

drawHeader(); 
drawCreateClassForm($trainers, $csrf, $userRole);
drawFooter(); 
?>