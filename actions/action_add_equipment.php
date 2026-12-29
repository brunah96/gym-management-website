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

$name = trim($_POST['name']);
$quantity = (int)$_POST['quantity'];
$status = trim($_POST['status']);
$type = trim($_POST['type']); 
$image_name = null; 

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $image_name = uniqid('equip_') . '.' . $ext;
    move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $image_name);
}

$db = getDatabaseConnection();

try {
    addEquipment($db, $name, $quantity, $status, $image_name, $type);
    
    header("Location: ../pages/equipment.php?success=Equipment+added+successfully");
    exit();
} catch (PDOException $e) {
    header("Location: ../pages/equipment.php?error=Failed+to+add+equipment");
    exit();
}