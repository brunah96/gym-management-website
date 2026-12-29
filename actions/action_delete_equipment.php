<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/equipment.php');


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: ../pages/schedule.php");
    exit();
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/equipment.php?error=Invalid+token");
    exit();
}

$id = (int)$_POST['id'];
$db = getDatabaseConnection();

try {
    $equipment = getEquipmentById($db, $id);

    if ($equipment && !empty($equipment['image'])) {
        $image_path = '../uploads/' . $equipment['image'];
        if (file_exists($image_path)) {
            unlink($image_path); 
        }
    }

    deleteEquipment($db, $id);
    
    header("Location: ../pages/equipment.php?success=Equipment+removed+successfully");
    exit();
} catch (PDOException $e) {
    header("Location: ../pages/equipment.php?error=Failed+to+remove+equipment");
    exit();
}