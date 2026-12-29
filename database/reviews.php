<?php

function getReviewsByClass(PDO $db, int $class_id) {
    $stmt = $db->prepare("
        SELECT reviews.*, users.name AS member_name, users.profile_photo
        FROM reviews
        JOIN users ON reviews.member_id = users.id
        WHERE reviews.class_id = ?
        ORDER BY reviews.id DESC
    ");
    $stmt->execute([$class_id]);
    return $stmt->fetchAll();
}

function getAverageRating(PDO $db, int $class_id) {
    $stmt = $db->prepare("SELECT AVG(rating) as avg_rating FROM reviews WHERE class_id = ?");
    $stmt->execute([$class_id]);
    $row = $stmt->fetch();
    return $row['avg_rating'] ? round($row['avg_rating'], 1) : null;
}

function insertReview(PDO $db, int $user_id, int $class_id, int $rating, string $comment) {
    $comment = preg_replace('/<[^>]*>/', '', $comment);
    $comment = preg_replace('/[\x00-\x1F\x7F]/', '', $comment);
    
    $stmt = $db->prepare("
        INSERT INTO reviews (member_id, class_id, rating, comment)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$user_id, $class_id, $rating, $comment]);
}



?>