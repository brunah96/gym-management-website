<?php

session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/reviews.php');
require_once(__DIR__ . '/../database/classes.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit;
}

if (!isset($_POST['class_id'],
           $_POST['rating'],
           $_POST['comment'])) {

    header("Location: ../pages/schedule.php");
    exit;
}


$db = getDatabaseConnection();

$user_id = (int)$_SESSION['user_id'];
$class_id = (int)$_POST['class_id'];
$rating = (int)$_POST['rating'];
$comment = trim($_POST['comment']);

if ($rating < 1 || $rating > 5) {
    header("Location: ../pages/class_reviews.php?id=$class_id&error=Invalid+rating");
    exit;
}

if (!isUserEnrolled($db, $user_id, $class_id)) {
    header("Location: ../pages/schedule.php?error=Not+enrolled");
    exit;
}

if (!classHasHappened($db, $class_id)) {
    header("Location: ../pages/schedule.php?error=Class+not+finished");
    exit;
}

try {
    insertReview($db, $user_id, $class_id, $rating, $comment);
} catch (PDOException $e) {
    header("Location: ../pages/class_reviews.php?id=$class_id&error=Database+error");
    exit;
}

header("Location: ../pages/class_reviews.php?id=$class_id&success=Review+submitted");
exit;