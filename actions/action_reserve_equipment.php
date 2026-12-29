<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/equipment.php');
require_once(__DIR__ . '/../database/reservations.php');

$is_ajax = isset($_POST['ajax']);

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Member') {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Unauthorized']); exit; }
    header("Location: ../pages/equipment.php?error=Unauthorized"); exit();
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Invalid token']); exit; }
    header("Location: ../pages/equipment.php?error=Invalid+token"); exit();
}

$equipment_id = (int)$_POST['equipment_id'];
$date = trim($_POST['date']);
$start_time = trim($_POST['start_time']);
$end_time = trim($_POST['end_time']);
$user_id = $_SESSION['user_id'] ?? null; 

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ||
    !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $start_time) ||
    !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $end_time)) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Invalid date/time format']); exit; }
    header("Location: ../pages/equipment.php?error=Invalid+date+format"); exit();
}

if (!$user_id) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'User session expired']); exit; }
    header("Location: ../pages/equipment.php?error=User+session+expired"); exit();
}

if ($end_time <= $start_time) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'End time must be after start time']); exit; }
    header("Location: ../pages/equipment.php?error=End+time+must+be+after+start+time"); exit();
}   

$db = getDatabaseConnection();

$status = getEquipmentStatus($db, $equipment_id);
if ($status && strtolower(trim($status)) !== 'available') {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Equipment is under maintenance']); exit; }
    header("Location: ../pages/equipment.php?error=This+equipment+is+currently+under+maintenance"); exit();
}

if (hasUserAlreadyBookedEquipment($db, $user_id, $equipment_id, $date, $start_time, $end_time)) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'You already booked this equipment for this time slot']); exit; }
    header("Location: ../pages/equipment.php?error=You+already+booked+this+equipment+for+this+time+slot"); exit();
}

$equipment = getEquipmentById($db, $equipment_id);
$total_machines = $equipment ? (int)$equipment['quantity'] : 1;
$current_reservations = countOverlappingEquipmentReservations($db, $equipment_id, $date, $start_time, $end_time);

if ($current_reservations >= $total_machines) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'All available machines are booked for this slot']); exit; }
    header("Location: ../pages/equipment.php?error=All+available+machines+are+booked"); exit();
}

try {
    createEquipmentReservation($db, $user_id, $equipment_id, $date, $start_time, $end_time);

    if ($is_ajax) { echo json_encode(['success' => true, 'action' => 'reserved']); exit; }
    header("Location: ../pages/equipment.php?success=Equipment+booked+successfully!"); exit();

} catch (PDOException $e) {
    if ($is_ajax) { echo json_encode(['success' => false, 'error' => 'Failed to book equipment']); exit; }
    header("Location: ../pages/equipment.php?error=Failed+to+book+equipment"); exit();
}