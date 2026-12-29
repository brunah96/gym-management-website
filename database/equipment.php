<?php

function getAllEquipment(PDO $db) {
    $stmt = $db->prepare('SELECT * FROM equipment');
    $stmt->execute();
    return $stmt->fetchAll();
}

function getEquipmentById(PDO $db, int $id) {
    $stmt = $db->prepare("SELECT * FROM equipment WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function addEquipment(PDO $db, string $name, int $quantity, string $status, ?string $image_name, string $type) {
    $stmt = $db->prepare('
        INSERT INTO equipment (name, quantity, availability_status, image, type)
        VALUES (?, ?, ?, ?, ?)
    ');
    $stmt->execute([$name, $quantity, $status, $image_name, $type]);
}

function deleteEquipment(PDO $db, int $id) {
    $stmt = $db->prepare("DELETE FROM equipment WHERE id = ?");
    $stmt->execute([$id]);
}

function updateEquipmentWithoutImage(PDO $db, int $id, string $name, int $quantity, string $status, string $type) {
    $stmt = $db->prepare("
        UPDATE equipment
        SET name = ?, quantity = ?, availability_status = ?, type = ?
        WHERE id = ?
    ");
    $stmt->execute([$name, $quantity, $status, $type, $id]);
}

function updateEquipmentWithImage(PDO $db, int $id, string $name, int $quantity, string $status, string $type, string $image_name) {
    $stmt = $db->prepare("
        UPDATE equipment
        SET name = ?, quantity = ?, availability_status = ?, type = ?, image = ?
        WHERE id = ?
    ");
    $stmt->execute([$name, $quantity, $status, $type, $image_name, $id]);
}

function searchEquipment(PDO $db, string $search): array {
    $search = preg_replace('/[^a-zA-Z0-9\s]/', '', $search);
    
    $stmt = $db->prepare("
        SELECT *
        FROM equipment
        WHERE name LIKE ?
        ORDER BY name ASC
    ");

    $stmt->execute(['%' . $search . '%']);
    return $stmt->fetchAll();
}




?>