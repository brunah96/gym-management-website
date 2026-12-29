<?php
session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/users.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../pages/schedule.php");
    exit();
}

require_once('../database/connection.php');

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/admin_users.php?error=Security+token+invalid");
    exit();
}

$user_id = (int)$_POST['user_id'];
$plan = $_POST['plan'] ?? 'Basic';

if (!in_array($plan, ['Basic', 'Premium', 'Platinum'])) {
    header("Location: ../pages/admin_users.php?error=Invalid+plan+selected");
    exit();
}

$db = getDatabaseConnection();

try {
    updateMembershipPlan($db, $user_id, $plan);

    header("Location: ../pages/admin_users.php?success=Member+plan+updated+successfully");
    exit();
} catch (PDOException $e) {
    header("Location: ../pages/admin_users.php?error=Failed+to+update+plan");
    exit();
}