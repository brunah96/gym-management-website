<?php
session_start();
require_once('../database/connection.php');
require_once('../database/admin.php');
require_once('../database/trainers.php'); 

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') { header("Location: ../pages/schedule.php"); exit(); }
if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) { header("Location: ../pages/admin_users.php?error=Security+token+invalid"); exit(); }

$user_id = (int)$_POST['user_id'];
$new_role = $_POST['new_role'];

$allowed_roles = ['Admin', 'Member', 'Trainer'];
if (!in_array($new_role, $allowed_roles)) {
    header("Location: ../pages/admin_users.php?error=Invalid+role");
    exit();
}

$db = getDatabaseConnection();
try {
    changeUserRole($db, $user_id, $new_role);

    if ($new_role === 'Trainer' && !trainerExists($db, $user_id)) {
        insertTrainerInfo($db, $user_id, '', '');
    }

    if ($new_role !== 'Trainer') {
        $stmt = $db->prepare("DELETE FROM trainers WHERE user_id = ?");
        $stmt->execute([$user_id]);
    }

    header("Location: ../pages/admin_users.php?success=User+role+updated");
    exit();
} catch (PDOException $e) {
    header("Location: ../pages/admin_users.php?error=Failed+to+update+role");
    exit();
}