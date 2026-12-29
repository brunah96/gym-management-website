<?php
session_start();
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Trainer' && $_SESSION['role'] !== 'Admin')) {
    header("Location: ../pages/schedule.php?error=Unauthorized");
    exit;
}

if (!isset($_POST['name'], $_POST['type'], $_POST['class_date'], $_POST['class_time'], $_POST['location'], $_POST['capacity'])) {
    header("Location: ../pages/create_class.php?error=Missing+fields");
    exit;
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/create_class.php?error=Invalid+CSRF+token");
    exit;
}

$name = trim($_POST['name']);
$type = trim($_POST['type']);
$class_date = $_POST['class_date'];
$class_time = $_POST['class_time'];
$location = trim($_POST['location']);
$capacity = (int)$_POST['capacity'];

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $class_date) ||
    !preg_match('/^\d{2}:\d{2}$/', $class_time)) {
    header("Location: ../pages/create_class.php?error=Invalid+date+format");
    exit;
}

$trainer_id = ($_SESSION['role'] === 'Admin') ? (int)($_POST['trainer_id'] ?? 0) : (int)$_SESSION['user_id'];

if ($name === '' || $location === '' || $capacity <= 0 || $trainer_id <= 0) {
    header("Location: ../pages/create_class.php?error=Invalid+input+data");
    exit;
}


$now = strtotime(date('Y-m-d H:i'));
$class_datetime = strtotime("$class_date $class_time");

if ($class_datetime < $now) {
    header("Location: ../pages/create_class.php?error=Cannot+create+classes+in+the+past");
    exit;
}

$db = getDatabaseConnection();

try {
    createClass($db, $name, $type, $class_date, $class_time, $location, $capacity, $trainer_id);

    header("Location: ../pages/schedule.php?success=Class+created+successfully!");
    exit;
} catch (PDOException $e) {
    header("Location: ../pages/schedule.php?error=Database+error");
    exit;
}