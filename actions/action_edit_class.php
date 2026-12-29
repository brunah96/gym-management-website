<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Trainer')) {
    header("Location: ../pages/schedule.php?error=Unauthorized");
    exit();
}

if (!isset($_POST['id'], $_POST['name'], $_POST['type'], $_POST['class_date'], $_POST['class_time'], $_POST['location'], $_POST['capacity'], $_POST['trainer_id'])) {
    header("Location: ../pages/schedule.php?error=Missing+fields");
    exit();
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/schedule.php?error=Invalid+CSRF+token");
    exit();
}


$id = (int)$_POST['id'];
$name = trim($_POST['name']);
$type = trim($_POST['type']);
$class_date = $_POST['class_date'];
$class_time = $_POST['class_time'];
$location = trim($_POST['location']);
$capacity = (int)$_POST['capacity'];
$trainer_id = (int)$_POST['trainer_id'];

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $class_date) ||
    !preg_match('/^\d{2}:\d{2}$/', $class_time)) {
    header("Location: ../pages/create_class.php?error=Invalid+date+format");
    exit;
}

$db = getDatabaseConnection();

if ($_SESSION['role'] === 'Trainer') {
    $current_trainer = getClassTrainerId($db, $id);

    if ($current_trainer != $_SESSION['user_id']) {
        header("Location: ../pages/schedule.php?error=Unauthorized+class+edit");
        exit();
    }

    $trainer_id = (int)$_SESSION['user_id'];
}

if ($id <= 0 || $name === '' || $location === '' || $capacity <= 0 || $trainer_id <= 0) {
    header("Location: ../pages/schedule.php?error=Invalid+input+data");
    exit();
}

try {
    updateClass($db, $id, $name, $type, $class_date, $class_time, $location, $capacity, $trainer_id);

    header("Location: ../pages/schedule.php?success=Class+updated+successfully!");
    exit();
} catch (PDOException $e) {
    header("Location: ../pages/schedule.php?error=Failed+to+update+class");
    exit();
}