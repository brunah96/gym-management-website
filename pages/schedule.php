<?php

session_start();
require_once(__DIR__ . '/../utils/security.php');
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/classes.php');
require_once(__DIR__ . '/../database/trainers.php');

$db = getDatabaseConnection();

$userRole = $_SESSION['role'] ?? null;
$userId = $_SESSION['user_id'] ?? null;

ensure_csrf_token();
$csrf = $_SESSION['csrf'];

$classes = getAllClassesWithTrainer($db);

foreach ($classes as &$class) {
    $class['roster'] = getClassRoster($db, $class['id']);
    
    $class['is_enrolled'] = false;
    if ($userRole === 'Member' && $userId) {
        $class['is_enrolled'] = isUserEnrolled($db, $userId, $class['id']);
    }
}
unset($class); 

$all_trainers = getAllTrainers($db);

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/schedule.tpl.php'); 

drawHeader();
drawSchedule($classes, $all_trainers, $userRole, $userId, $csrf);
drawFooter();

?>