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
$name = trim($_POST['name']);
$quantity = (int)$_POST['quantity'];


$status = trim($_POST['status']);
if (strtolower($status) === 'maintenance' || strtolower($status) === 'in maintenance') {
    $status = 'In Maintenance';
} else {
    $status = 'Available';
}


$type = trim($_POST['type']);

$db = getDatabaseConnection();

try {
    $equipment = getEquipmentById($db, $id);

    if (!$equipment) {
        header("Location: ../pages/equipment.php?error=Equipment+not+found");
        exit();
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        if (!empty($equipment['image']) && file_exists('../uploads/' . $equipment['image'])) {
            unlink('../uploads/' . $equipment['image']);
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $image_name = uniqid('equip_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image_name);

        updateEquipmentWithImage($db, $id, $name, $quantity, $status, $type, $image_name);

    } else {
        updateEquipmentWithoutImage($db, $id, $name, $quantity, $status, $type);
    }

    header("Location: ../pages/equipment.php?success=Equipment+updated+successfully");
    exit();

} catch (PDOException $e) {
    header("Location: ../pages/equipment.php?error=Failed+to+update+equipment");
    exit();
}