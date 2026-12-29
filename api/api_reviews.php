<?php
declare(strict_types = 1);

session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/reviews.php');

$db = getDatabaseConnection();

$classId = intval($_GET['id'] ?? 0);

$reviews = getReviewsByClass($db, $classId);

echo json_encode($reviews);
