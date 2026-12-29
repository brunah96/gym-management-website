<?php
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');

$db = getDatabaseConnection();

$classes = getAllClassesCapacity($db);

header('Content-Type: application/json');
echo json_encode($classes);
