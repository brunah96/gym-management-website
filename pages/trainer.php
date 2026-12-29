<?php

session_start();

require_once(__DIR__ . '/../database/connection.php');
require_once(__DIR__ . '/../database/trainers.php');
require_once(__DIR__ . '/../database/classes.php');

$db = getDatabaseConnection();

$trainer_id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$trainers = [];
$trainer = null;
$upcoming_classes = [];
$display_bio = 'No biography provided yet.';
$display_certs = 'General Trainer Certifications';

if ($trainer_id === null) {
    $trainers = getAllTrainersWithInfo($db);

} else {
    $trainer = getTrainerById($db, $trainer_id);

    if ($trainer) {
        $upcoming_classes = getClassesByTrainer($db, $trainer_id);

        $raw_bio = $trainer['bio'] ?? '';

        if (strpos($raw_bio, '|||') !== false) {
            list($bio_part, $certs_part) = explode('|||', $raw_bio, 2);
            if (!empty(trim($bio_part))) $display_bio = $bio_part;
            if (!empty(trim($certs_part))) $display_certs = $certs_part;
        } else if (!empty(trim($raw_bio))) {
            $display_bio = $raw_bio;
        }
    }
}

require_once(__DIR__ . '/../templates/common.tpl.php');
require_once(__DIR__ . '/../templates/trainer.tpl.php');

drawHeader();

if ($trainer_id === null) {
    drawTrainerList($trainers);
} else {
    drawTrainerDetails($trainer, $upcoming_classes, $display_bio, $display_certs);
}

drawFooter();

?>
