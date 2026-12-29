<?php
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');

header('Content-Type: application/json');

$db = getDatabaseConnection();
$trainer_id = $_GET['id'] ?? null;

if (!$trainer_id) {
    echo json_encode([]);
    exit;
}

$classes = getClassesByTrainer($db, $trainer_id);
echo json_encode($classes);
