<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');

$is_ajax = isset($_POST['ajax']);

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Member') {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Unauthorized']); exit; }
    header("Location: ../pages/login.php");
    exit;
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Security token invalid']); exit; }
    header("Location: ../pages/schedule.php?error=Security+token+invalid");
    exit;
}

if (!isset($_POST['class_id'])) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Invalid request']); exit; }
    header("Location: ../pages/schedule.php?error=Invalid+request");
    exit;
}

$class_id = (int)$_POST['class_id'];
$member_id = $_SESSION['user_id'];
$db = getDatabaseConnection();

try {
    unenrollFromClass($db, $member_id, $class_id);

    if ($is_ajax) {
        $updatedInfo = getClassCapacityInfo($db, $class_id);
        echo json_encode([
            'success' => true,
            'action' => 'unenrolled',
            'enrolled_count' => $updatedInfo['enrolled']
        ]);
        exit;
    }

    header("Location: ../pages/schedule.php?success=Unenrolled+successfully!");
    exit;

} catch (PDOException $e) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Failed to unenroll']); exit; }
    header("Location: ../pages/schedule.php?error=Failed+to+unenroll");
    exit;
}
?>