<?php

session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');
require_once(__DIR__ . '/../database/reviews.php');

$db = getDatabaseConnection();

$class_id = $_GET['id'] ?? null;
if (!$class_id) {
    header("Location: schedule.php");
    exit;
}

$class = getClassWithTrainer($db, $class_id);

if (!$class) {
    header("Location: schedule.php");
    exit;
}

$is_enrolled = false;
if (isset($_SESSION['user_id'])) {
    $is_enrolled = isUserEnrolled($db, $_SESSION['user_id'], $class_id);
}

$classDateTime = strtotime($class['class_date'] . ' ' . $class['class_time']);
$is_past = $classDateTime < time();

$reviews = getReviewsByClass($db, $class_id);
$avg_rating = getAverageRating($db, $class_id) ?? 'No Reviews';

$user_role = $_SESSION['role'] ?? null;

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/class_reviews.tpl.php');

drawHeader();
drawClassReviews($class, $avg_rating, $is_enrolled, $is_past, $reviews, $user_role);
drawFooter();

?>