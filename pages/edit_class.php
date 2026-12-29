<?php

session_start();
require_once(__DIR__ . '/../utils/security.php');
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');
require_once(__DIR__ . '/../database/trainers.php');

if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Trainer')) {
    header("Location: schedule.php?error=Unauthorized");
    exit();
}

ensure_csrf_token();

$db = getDatabaseConnection();
$class_id = (int)($_GET['id'] ?? 0);
$userRole = $_SESSION['role'];
$csrf = $_SESSION['csrf'];

$class = getClassById($db, $class_id);

if (!$class) {
    header("Location: schedule.php?error=Class+not+found");
    exit();
}

if ($userRole === 'Trainer' && $class['trainer_id'] != $_SESSION['user_id']) {
    header("Location: schedule.php?error=You+can+only+edit+your+own+classes");
    exit();
}

$trainers = [];
if ($userRole === 'Admin') {
  $trainers = getAllTrainers($db);
}

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/schedule.tpl.php');

drawHeader();
drawEditClassForm($class, $trainers, $csrf, $userRole);
drawFooter();

?>