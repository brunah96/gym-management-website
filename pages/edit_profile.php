<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/users.php');
require_once(__DIR__ . '/../database/trainers.php');

$db = getDatabaseConnection();
$userRole = $_SESSION['role'];

$user = getUserById($db, $_SESSION['user_id']); 

$trainer_bio = '';
$trainer_certs = '';
$trainer_specializations = '';

if ($userRole === 'Trainer') {
    $trainer_info = getTrainerProfile($db, $_SESSION['user_id']);

    if ($trainer_info) {
        $trainer_specializations = $trainer_info['specializations'] ?? '';
        $raw_bio = $trainer_info['bio'] ?? '';

        if (strpos($raw_bio, '|||') !== false) {
            list($trainer_bio, $trainer_certs) = explode('|||', $raw_bio, 2);
        } else {
            $trainer_bio = $raw_bio;
        }
    }
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/user.tpl.php');

drawHeader();
drawEditProfileForm($user, $userRole, $trainer_bio, $trainer_certs, $trainer_specializations, $csrf);
drawFooter();

?>