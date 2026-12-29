<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/users.php');

if (!isset($_POST['username'], $_POST['password'])) {
    header("Location: ../pages/login.php?error=Missing+fields");
    exit;
}

$username = trim($_POST['username']);
$password = $_POST['password'];

if ($username === '' || strlen($username) > 100) {
    header("Location: ../pages/login.php?error=Invalid+username");
    exit;
}

if ($password === '' || strlen($password) > 50) {
    header("Location: ../pages/login.php?error=Invalid+password");
    exit;
}


$db = getDatabaseConnection();

$user = getUserByUsername($db, $username);


if ($user && password_verify($password, $user['password_hash'])) {

    if (isset($user['is_active']) && $user['is_active'] == 0) {
        header("Location: ../pages/login.php?error=Account+Deactivated");
        exit;
    }

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['profile_photo'] = $user['profile_photo'];
    
    if ($user['role'] === 'Member') {
        $_SESSION['membership_plan'] = getMembershipPlan($db, $user['id']);
    }

    if ($_SESSION['role'] === 'Admin') {
        header("Location: ../pages/admin_dashboard.php");
    } else {
        header("Location: ../pages/home.php"); 
    }
    exit;
}

header("Location: ../pages/login.php?error=Invalid+credentials");
exit;