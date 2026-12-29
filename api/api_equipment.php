<?php
declare(strict_types=1);
session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/equipment.php');

$db = getDatabaseConnection();
$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $equipment = searchEquipment($db, $search);
} else {
    $equipment = getAllEquipment($db);
}

header('Content-Type: application/json');
echo json_encode($equipment);
