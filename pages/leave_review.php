<?php

session_start();

require_once(__DIR__ . '/../utils/security.php');
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$class_id = $_GET['id'] ?? null;
if (!$class_id) {
    header("Location: schedule.php");
    exit;
}

$db = getDatabaseConnection();

if (!isUserEnrolled($db, $_SESSION['user_id'], $class_id)) {
    header("Location: schedule.php?error=You+must+be+enrolled+to+review");
    exit;
}

$classData = getClassById($db, $class_id);

$classDateTime = strtotime($classData['class_date'] . ' ' . $classData['class_time']);

if ($classDateTime > time()) {
    header("Location: schedule.php?error=Class+has+not+happened+yet");
    exit;
}

ensure_csrf_token();
$csrf = $_SESSION['csrf'];

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/class_reviews.tpl.php');

drawHeader();
drawLeaveReviewForm($class_id, $csrf);
drawFooter();

?>