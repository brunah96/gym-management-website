<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/schedule.php?error=Invalid+CSRF+token");
    exit();
}

$id = (int)$_POST['id'];
$user_id = (int)$_SESSION['user_id'];
$role = $_SESSION['role'];
$db = getDatabaseConnection();

$class = getClassById($db, $id);

if (!$class) {
    header("Location: ../pages/schedule.php?error=Class+not+found");
    exit();
}

$result = deleteClass($db, $id, $user_id, $role);

if (isset($result['error'])) {
    header("Location: ../pages/schedule.php?error=" . urlencode($result['error']));
    exit();
}

header("Location: ../pages/schedule.php?success=Class+removed");
exit();
?>