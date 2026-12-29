<?php

session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: schedule.php");
    exit();
}

$error_message = $_GET['error'] ?? null;

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/user.tpl.php');

drawMinimalHeader();
drawLoginForm($error_message);
drawFooter();

?>