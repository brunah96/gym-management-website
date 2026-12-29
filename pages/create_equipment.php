
<?php

session_start();
require_once(__DIR__ . '/../utils/security.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: schedule.php");
    exit();
}

ensure_csrf_token();
$csrf = $_SESSION['csrf'];

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/equipment.tpl.php'); 

drawHeader();
drawAddEquipmentForm($csrf);
drawFooter();


?>