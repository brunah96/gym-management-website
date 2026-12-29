<?php

session_start();
require_once(__DIR__ . '/../utils/security.php');

ensure_csrf_token();

if (isset($_SESSION['user_id'])) {
    header("Location: schedule.php");
    exit();
}

$error = $_GET['error'] ?? null;

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/user.tpl.php');

drawMInimalHeader();
drawRegisterForm($error);
drawFooter();


?>