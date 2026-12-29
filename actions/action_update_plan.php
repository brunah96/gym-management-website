<?php
session_start();

require_once('../database/connection.php');
require_once(__DIR__ . '/../database/users.php');

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['Member', 'Admin'])) {
    header("Location: ../pages/login.php");
    exit();
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/profile.php?error=Security+token+invalid");
    exit();
}

$plan = $_POST['plan'] ?? 'Basic';
if (!in_array($plan, ['Basic', 'Premium', 'Platinum'])) {
    header("Location: ../pages/profile.php?error=Invalid+membership+plan+selected");
    exit();
}

$db = getDatabaseConnection();

if ($_SESSION['role'] === 'Admin' && isset($_POST['user_id'])) {
    $target_user_id = (int)$_POST['user_id'];
} else {
    $target_user_id = (int)$_SESSION['user_id'];
}

try {
    updateMembershipPlan($db, $target_user_id, $plan);

    if ($target_user_id === (int)$_SESSION['user_id']) {
        $_SESSION['membership_plan'] = $plan;
    }

    if ($_SESSION['role'] === 'Admin') {
        header("Location: ../pages/admin_users.php?success=Membership+plan+updated");
    } else {
        header("Location: ../pages/profile.php?success=Membership+plan+updated+successfully");
    }
    exit();

} catch (PDOException $e) {
    header("Location: ../pages/profile.php?error=Failed+to+update+membership+plan");
    exit();
}