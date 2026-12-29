<?php

function getEquipmentReservations(PDO $db, int $equipment_id) {
    $stmt = $db->prepare("
        SELECT users.name, users.username, r.reservation_date, r.start_time, r.end_time
        FROM equipment_reservations r
        JOIN users ON r.user_id = users.id
        WHERE r.equipment_id = ?
        ORDER BY r.reservation_date ASC, r.start_time ASC
    ");
    $stmt->execute([$equipment_id]);
    return $stmt->fetchAll();
}


function getEquipmentReservationsByUser(PDO $db, int $user_id) {
    $stmt = $db->prepare('
        SELECT r.*, e.name as equip_name 
        FROM equipment_reservations r 
        JOIN equipment e ON r.equipment_id = e.id 
        WHERE r.user_id = ? 
        ORDER BY r.reservation_date ASC, r.start_time ASC
    ');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function cancelEquipmentReservation(PDO $db, int $reservation_id, int $user_id) {
    $stmt = $db->prepare('DELETE FROM equipment_reservations WHERE id = ? AND user_id = ?');
    $stmt->execute([$reservation_id, $user_id]);
}


function getEquipmentStatus(PDO $db, int $equipment_id) {
    $stmt = $db->prepare("SELECT availability_status FROM equipment WHERE id = ?");
    $stmt->execute([$equipment_id]);
    return $stmt->fetchColumn();
}

function countOverlappingEquipmentReservations(PDO $db, int $equipment_id, string $date, string $start, string $end) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) return 0;
    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $start) || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $end)) return 0;

    $stmt = $db->prepare("
        SELECT COUNT(*)
        FROM equipment_reservations
        WHERE equipment_id = ?
        AND reservation_date = ?
        AND start_time < ?
        AND end_time > ?
    ");
    $stmt->execute([$equipment_id, $date, $end, $start]);
    return (int)$stmt->fetchColumn();
}


function createEquipmentReservation(PDO $db, int $user_id, int $equipment_id, string $date, string $start, string $end) {

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false; }

    if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $start) || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $end)) {
        return false;
    }

    $stmt = $db->prepare("
        INSERT INTO equipment_reservations (user_id, equipment_id, reservation_date, start_time, end_time)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $equipment_id, $date, $start, $end]);

    return true;
}


function hasUserAlreadyBookedEquipment(PDO $db, int $user_id, int $equipment_id, string $date, string $start, string $end) {
    $stmt = $db->prepare("
        SELECT COUNT(*) FROM equipment_reservations
        WHERE user_id = ? AND equipment_id = ? AND reservation_date = ?
        AND start_time < ? AND end_time > ?
    ");
    $stmt->execute([$user_id, $equipment_id, $date, $end, $start]);
    return $stmt->fetchColumn() > 0;
}

function isEquipmentReservedByUser(PDO $db, int $user_id, int $equipment_id) {
    $stmt = $db->prepare('SELECT COUNT(*) FROM equipment_reservations WHERE user_id = ? AND equipment_id = ?');
    $stmt->execute([$user_id, $equipment_id]);
    return $stmt->fetchColumn() > 0;
}

function cancelEquipmentReservationByEquipment(PDO $db, int $user_id, int $equipment_id) {
    $stmt = $db->prepare('DELETE FROM equipment_reservations WHERE user_id = ? AND equipment_id = ?');
    $stmt->execute([$user_id, $equipment_id]);
}

?>