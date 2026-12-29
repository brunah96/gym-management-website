<?php

session_start();

require_once(__DIR__ . '/../utils/security.php');
require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/users.php');
require_once(__DIR__ . '/../database/equipment.php');
require_once(__DIR__ . '/../database/reservations.php');

$db = getDatabaseConnection();

ensure_csrf_token();
$csrf = $_SESSION['csrf'];


$user_role = isset($_SESSION['user_id']) ? getUserRole($db, $_SESSION['user_id']) : null;

$equipments = getAllEquipment($db);

if ($user_role === 'Admin') {
    foreach ($equipments as $key => $item) {
        $equipments[$key]['reservations'] = getEquipmentReservations($db,$item['id']);
    }
}

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/equipment.tpl.php');

drawHeader();
drawEquipmentList($equipments, $user_role, $csrf, $_GET);
drawFooter();

?>
