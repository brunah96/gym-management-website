<?php
session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/users.php');
require_once(__DIR__ . '/../database/trainers.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../pages/login.php");
    exit();
}

if (!isset($_POST['csrf']) || $_POST['csrf'] !== $_SESSION['csrf']) {
    header("Location: ../pages/schedule.php?error=Security+token+invalid");
    exit();
}

$db = getDatabaseConnection();
$user_id = $_SESSION['user_id'];

$name = trim($_POST['name']);
$username = trim($_POST['username']);
$password = $_POST['password'];

if (!preg_match('/^[a-zA-ZÀ-ÿ\s]{2,100}$/', $name)) {
    header("Location: ../pages/profile.php?error=Invalid+name"); exit();
}
if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
    header("Location: ../pages/profile.php?error=Invalid+username"); exit();
}
if (!empty($password) && !preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,50}$/', $password)) {
    header("Location: ../pages/profile.php?error=Weak+password"); exit();
}

updateUserBasic($db, $user_id, $name, $username);

if (!empty($password)) {
    updateUserPassword($db, $user_id, $password);
}

if (!empty($_FILES['photo']['name'])) {
    $filename = time() . "_" . basename($_FILES['photo']['name']);
    $target = "../uploads/" . $filename;

    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
        updateUserPhoto($db, $user_id, $filename);
        $_SESSION['profile_photo'] = $filename;
    }
}

if ($_SESSION['role'] === 'Trainer') {

    $bio = trim($_POST['bio'] ?? '');
    $certifications = trim($_POST['certifications'] ?? '');
    $specializations = trim($_POST['specializations'] ?? '');

    $combined_bio = $bio . '|||' . $certifications;

    if (trainerExists($db, $user_id)) {
        updateTrainerInfo($db, $user_id, $combined_bio, $specializations);
    } else {
        insertTrainerInfo($db, $user_id, $combined_bio, $specializations);
    }
}

header("Location: ../pages/profile.php?success=Profile+updated+successfully");
exit();