<?php

session_start();
require_once(__DIR__ . '/../utils/security.php');
require_once('../database/connection.php');
require_once('../database/equipment.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: schedule.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: equipment.php");
    exit();
}

$db = getDatabaseConnection();
$equip = getEquipmentById($db, $_GET['id']);

if (!$equip) {
    header("Location: equipment.php?error=Equipment+not+found");
    exit();
}

ensure_csrf_token();
$csrf = $_SESSION['csrf'];

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/equipment.tpl.php');

drawHeader();
drawEditEquipmentForm($equip, $csrf);
drawFooter();

?>