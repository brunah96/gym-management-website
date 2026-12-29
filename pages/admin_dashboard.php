<?php

session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: schedule.php"); 
    exit();
}
require_once('../database/connection.php');
require_once('../database/admin.php');

$db = getDatabaseConnection();
$total_members = countMembers($db);
$total_trainers = countTrainers($db);
$total_classes = countClasses($db);
$total_equipment = countEquipment($db);

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/admin.tpl.php');

drawHeader();
drawAdminDashboard($total_members, $total_trainers, $total_classes, $total_equipment);
drawFooter();

?>
