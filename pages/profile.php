<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . '/../utils/security.php');
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/users.php'); 

$db = getDatabaseConnection();

$user = getUserById($db, $_SESSION['user_id']);
$userRole = $_SESSION['role']; 

$membership_plan = null;
if ($userRole === 'Member') {
    $membership_plan = getMembershipPlan($db, $_SESSION['user_id']);
}

ensure_csrf_token();
$csrf = $_SESSION['csrf'];

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/user.tpl.php');

drawHeader();
drawProfile($user, $userRole, $membership_plan, $csrf, $_GET);
drawFooter();

?>