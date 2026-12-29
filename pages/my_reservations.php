<?php

session_start();

require_once(__DIR__ . '/../utils/security.php');
ensure_csrf_token();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/reservations.php');
require_once(__DIR__ . '/../database/classes.php');

$db = getDatabaseConnection();

$csrf = $_SESSION['csrf'];

$my_equipment_reservations = getEquipmentReservationsByUser($db, $_SESSION['user_id']);
$my_class_bookings = getClassBookingsByUser($db, $_SESSION['user_id']);

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/user.tpl.php');

drawHeader();
drawMyBookings($my_class_bookings, $my_equipment_reservations, $csrf, $_GET);

echo '<script src="../javascript/my_bookings.js" defer></script>';

drawFooter();
?>
