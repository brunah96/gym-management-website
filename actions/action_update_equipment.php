<?php
session_start();
require_once('../database/connection.php');
require_once(__DIR__ . '/../database/equipment.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../pages/schedule.php");
    exit();
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/equipment.php?error=Invalid+token");
    exit();
}

$equipment_id = (int)$_POST['id'];
$new_status = $_POST['status'];

$db = getDatabaseConnection();

try {
    updateEquipmentStatus($db, $equipment_id, $new_status);

    header("Location: ../pages/equipment.php?success=Status+updated");
    exit();

} catch (PDOException $e) {
    header("Location: ../pages/equipment.php?error=Failed+to+update");
    exit();
}