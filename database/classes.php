<?php

function getClassBookingsByUser(PDO $db, int $user_id) {
    $stmt = $db->prepare('
        SELECT
            b.class_id,
            c.name as class_name,
            c.class_date,
            c.class_time,
            c.location
        FROM bookings b
        JOIN classes c ON b.class_id = c.id
        WHERE b.member_id = ?
        ORDER BY
            CASE
                WHEN datetime(c.class_date || " " || c.class_time) >= datetime("now") THEN 0
                ELSE 1
            END ASC,
            CASE
                WHEN datetime(c.class_date || " " || c.class_time) >= datetime("now")
                THEN datetime(c.class_date || " " || c.class_time)
            END ASC,
            CASE
                WHEN datetime(c.class_date || " " || c.class_time) < datetime("now")
                THEN datetime(c.class_date || " " || c.class_time)
            END DESC
    ');
    $stmt->execute([$user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getAllClassesWithTrainer(PDO $db) {
    $stmt = $db->prepare('
        SELECT classes.*, users.name AS trainer_name, users.profile_photo AS trainer_photo
        FROM classes 
        LEFT JOIN trainers ON classes.trainer_id = trainers.user_id
        LEFT JOIN users ON trainers.user_id = users.id
        ORDER BY
            CASE WHEN datetime(classes.class_date || " " || classes.class_time) >= datetime("now") THEN 0 ELSE 1 END ASC,
            CASE WHEN datetime(classes.class_date || " " || classes.class_time) >= datetime("now")
                THEN datetime(classes.class_date || " " || classes.class_time)
            END ASC,
            CASE WHEN datetime(classes.class_date || " " || classes.class_time) < datetime("now")
                THEN datetime(classes.class_date || " " || classes.class_time)
            END DESC
    ');
    $stmt->execute();
    return $stmt->fetchAll();
}

function getClassRoster(PDO $db, int $class_id) {
    $stmt = $db->prepare("
        SELECT users.name, users.username 
        FROM bookings 
        JOIN users ON bookings.member_id = users.id 
        WHERE bookings.class_id = ?
    ");
    $stmt->execute([$class_id]);
    return $stmt->fetchAll();
}

function isUserEnrolled(PDO $db, int $user_id, int $class_id) {
    $stmt = $db->prepare("SELECT 1 FROM bookings WHERE member_id = ? AND class_id = ?");
    $stmt->execute([$user_id, $class_id]);
    return (bool)$stmt->fetch();
}

function getClassesByTrainer(PDO $db, int $trainer_id) {
    $stmt = $db->prepare('
        SELECT * 
        FROM classes 
        WHERE trainer_id = ? 
        ORDER BY class_date ASC, class_time ASC
    ');
    $stmt->execute([$trainer_id]);
    return $stmt->fetchAll();
}


function getClassWithTrainer(PDO $db, int $class_id) {
    $stmt = $db->prepare("
        SELECT classes.*, users.name AS trainer_name
        FROM classes
        LEFT JOIN trainers ON classes.trainer_id = trainers.user_id
        LEFT JOIN users ON trainers.user_id = users.id
        WHERE classes.id = ?
    ");
    $stmt->execute([$class_id]);
    return $stmt->fetch();
}

function getClassById(PDO $db, int $class_id) {
    $stmt = $db->prepare("SELECT * FROM classes WHERE id = ?");
    $stmt->execute([$class_id]);
    return $stmt->fetch();
}

function createClass(
    PDO $db,
    string $name,
    string $type,
    string $class_date,
    string $class_time,
    string $location,
    int $capacity,
    int $trainer_id
) {
    $stmt = $db->prepare("
        INSERT INTO classes (name, type, class_date, class_time, location, capacity, trainer_id)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $name,
        $type,
        $class_date,
        $class_time,
        $location,
        $capacity,
        $trainer_id
    ]);
}

function deleteClass(PDO $db, int $class_id, int $user_id, string $role) {

    $stmt = $db->prepare("SELECT trainer_id FROM classes WHERE id = ?");
    $stmt->execute([$class_id]);
    $class = $stmt->fetch();

    if (!$class) {
        return ['error' => 'Class not found'];
    }

    $is_admin = ($role === 'Admin');
    $is_owner = ($role === 'Trainer' && $class['trainer_id'] == $user_id);

    if (!$is_admin && !$is_owner) {
        return ['error' => 'Unauthorized'];
    }

    $stmt = $db->prepare("DELETE FROM classes WHERE id = ?");
    $stmt->execute([$class_id]);

    return ['success' => true];
}

function getClassTrainerId(PDO $db, int $class_id) {
    $stmt = $db->prepare("SELECT trainer_id FROM classes WHERE id = ?");
    $stmt->execute([$class_id]);
    return $stmt->fetchColumn();
}

function updateClass(
    PDO $db,
    int $id,
    string $name,
    string $type,
    string $class_date,
    string $class_time,
    string $location,
    int $capacity,
    int $trainer_id
) {
    $stmt = $db->prepare('
        UPDATE classes
        SET name = ?, type = ?, class_date = ?, class_time = ?, location = ?, capacity = ?, trainer_id = ?
        WHERE id = ?
    ');

    $stmt->execute([
        $name,
        $type,
        $class_date,
        $class_time,
        $location,
        $capacity,
        $trainer_id,
        $id
    ]);
}

function getClassCapacityInfo(PDO $db, int $class_id) {
    $stmt = $db->prepare("
        SELECT capacity,
        (SELECT COUNT(*) FROM bookings WHERE class_id = ?) AS enrolled
        FROM classes
        WHERE id = ?
    ");
    $stmt->execute([$class_id, $class_id]);
    return $stmt->fetch();
}


function enrollMemberInClass(PDO $db, int $member_id, int $class_id) {
    $stmt = $db->prepare("INSERT INTO bookings (member_id, class_id) VALUES (?, ?)");
    $stmt->execute([$member_id, $class_id]);
}


function classHasHappened(PDO $db, int $class_id) {
    $stmt = $db->prepare("SELECT class_date, class_time FROM classes WHERE id = ?");
    $stmt->execute([$class_id]);
    $class = $stmt->fetch();

    if (!$class) return false;

    $classDateTime = strtotime($class['class_date'] . ' ' . $class['class_time']);
    return $classDateTime < time();
}

function unenrollFromClass(PDO $db, int $member_id, int $class_id) {
    $stmt = $db->prepare("DELETE FROM bookings WHERE member_id = ? AND class_id = ?");
    $stmt->execute([$member_id, $class_id]);
}


function getAllClassesCapacity(PDO $db) {
    $stmt = $db->prepare('
        SELECT 
            id, 
            capacity,
            (SELECT COUNT(*) FROM bookings WHERE class_id = classes.id) AS enrolled
        FROM classes
    ');
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


?>

