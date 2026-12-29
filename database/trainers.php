<?php

function getAllTrainers(PDO $db) {
    $stmt = $db->prepare("SELECT id, name FROM users WHERE role = 'Trainer' ORDER BY name ASC");
    $stmt->execute();
    return $stmt->fetchAll();
}


function getAllTrainersWithInfo(PDO $db) {
    $stmt = $db->prepare('
        SELECT users.id, users.name, users.username, users.profile_photo, trainers.specializations 
        FROM users 
        JOIN trainers ON users.id = trainers.user_id 
        WHERE users.role = "Trainer"
        ORDER BY users.name ASC
    ');
    $stmt->execute();
    return $stmt->fetchAll();
}

function getTrainerById(PDO $db, int $trainer_id) {
    $stmt = $db->prepare('
        SELECT users.name, users.profile_photo, trainers.bio, trainers.specializations 
        FROM users 
        JOIN trainers ON users.id = trainers.user_id 
        WHERE users.id = ? AND users.role = "Trainer"
    ');
    $stmt->execute([$trainer_id]);
    return $stmt->fetch();
}

function getTrainerProfile(PDO $db, int $user_id) {
    $stmt = $db->prepare('SELECT bio, specializations FROM trainers WHERE user_id = ?');
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

function trainerExists(PDO $db, int $user_id) {
    $stmt = $db->prepare("SELECT 1 FROM trainers WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return (bool)$stmt->fetch();
}

function updateTrainerInfo(PDO $db, int $user_id, string $bio, string $specializations) {
    if (!preg_match('/^[a-zA-ZÀ-ÿ\s,\-]{2,200}$/', $specializations)) {
        return ['error' => 'Invalid specializations'];
    }
    $stmt = $db->prepare("UPDATE trainers SET bio = ?, specializations = ? WHERE user_id = ?");
    $stmt->execute([$bio, $specializations, $user_id]);
}

function insertTrainerInfo(PDO $db, int $user_id, string $bio, string $specializations) {
    if (!preg_match('/^[a-zA-ZÀ-ÿ\s,\-]{2,200}$/', $specializations)) {
        return ['error' => 'Invalid specializations'];
    }
    $stmt = $db->prepare("INSERT INTO trainers (user_id, bio, specializations) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $bio, $specializations]);
}

?>