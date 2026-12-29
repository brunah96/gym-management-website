<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/reservations.php');

$is_ajax = isset($_POST['ajax']);

if (!isset($_SESSION['user_id'])) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Unauthorized']); exit; }
    header("Location: ../pages/login.php"); exit();
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Invalid CSRF token']); exit; }
    header("Location: ../pages/my_reservations.php?error=Invalid+CSRF+token"); exit();
}

$user_id = (int)$_SESSION['user_id'];
$db = getDatabaseConnection();

try {
    if (isset($_POST['equipment_id'])) {
        cancelEquipmentReservationByEquipment($db, $user_id, (int)$_POST['equipment_id']);
    } 
    else if (isset($_POST['id'])) {
        cancelEquipmentReservation($db, (int)$_POST['id'], $user_id);
    }

    if ($is_ajax) { echo json_encode(['success' => true, 'action' => 'cancelled']); exit; }
    header("Location: ../pages/my_reservations.php?success=Booking+cancelled"); exit();

} catch (PDOException $e) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Failed to cancel booking']); exit; }
    header("Location: ../pages/my_reservations.php?error=Failed+to+cancel+booking"); exit();
}