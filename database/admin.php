<?php

function getAllUsers(PDO $db) {
    $stmt = $db->prepare('SELECT id, name, username, role FROM users ORDER BY role, name');
    $stmt->execute();
    return $stmt->fetchAll();
}

function promoteToAdmin(PDO $db, int $user_id) {
    $stmt = $db->prepare('UPDATE users SET role = "Admin" WHERE id = ?');
    $stmt->execute([$user_id]);
}

function deactivateUser(PDO $db, int $user_id) {
    $stmt = $db->prepare('UPDATE users SET is_active = 0 WHERE id = ?');
    $stmt->execute([$user_id]);
}

function activateUser(PDO $db, int $user_id) {
    $stmt = $db->prepare('UPDATE users SET is_active = 1 WHERE id = ?');
    $stmt->execute([$user_id]);
}

function changeUserRole(PDO $db, int $user_id, string $new_role) {
    $stmt = $db->prepare('UPDATE users SET role = ? WHERE id = ?');
    $stmt->execute([$new_role, $user_id]);
}

function countMembers(PDO $db) {
    return $db->query("SELECT COUNT(*) FROM users WHERE role = 'Member'")->fetchColumn();
}

function countTrainers(PDO $db) {
    return $db->query("SELECT COUNT(*) FROM users WHERE role = 'Trainer'")->fetchColumn();
}
   

function countClasses(PDO $db) {
    return $db->query("SELECT COUNT(*) FROM classes")->fetchColumn();
}

function countEquipment(PDO $db) {
    return $db->query("SELECT COUNT(*) FROM equipment")->fetchColumn();
}



?>