<?php

function drawClassReviews($class, $avg_rating, $is_enrolled, $is_past, $reviews, $user_role) {
?>
<main class="container container-reviews">
    <header class="page-title">
        <h1><?= htmlspecialchars($class['name']) ?></h1>
        <p><?= htmlspecialchars($class['class_date']) ?> at <?= htmlspecialchars($class['class_time']) ?></p>
    </header>

    <article class="card">
        <h2>⭐ <?= $avg_rating ?></h2>
        <p class="text-secondary">Trainer: <?= htmlspecialchars($class['trainer_name']) ?></p>
    </article>

    <?php if ($user_role === 'Member' && $is_enrolled && $is_past): ?>
        <a href="leave_review.php?id=<?= $class['id'] ?>" class="btn btn-primary btn-review-cta">
            Leave review
        </a>
    <?php endif; ?>

    <h3 class="section-title reviews-section-title">Reviews</h3>

    <div id="reviews-list">
    <?php if (empty($reviews)): ?>
        <article class="card"><p>No reviews yet.</p></article>
    <?php else: ?>
        <?php foreach ($reviews as $review): ?>
            <article class="card">
                <div class="review-header">
                    <div class="user-profile-mini">
                        <?php if (!empty($review['profile_photo']) && file_exists(__DIR__ . '/../uploads/' . $review['profile_photo'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($review['profile_photo']) ?>" alt="Profile" class="profile-img-xs">
                        <?php else: ?>
                           <span class="review-author"><?= htmlspecialchars($review['member_name']) ?></span>
                        <?php endif; ?>
                        <h4><?= htmlspecialchars($review['member_name']) ?></h4>
                    </div>
                    <div class="review-stars">
                        <?= str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']) ?>
                    </div>
                </div>
                <p class="review-text"><?= htmlspecialchars($review['comment']) ?></p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
    </div>
</main>

<script src="../javascript/reviews.js" defer></script>

<?php
} 

function drawLeaveReviewForm($class_id, $csrf) {
?>
<main class="container container-short">    <header class="page-title">
        <h1>Leave review</h1>
    </header>

    <form class="card login-form" action="../actions/action_review.php" method="POST">

        <input type="hidden" name="class_id" value="<?= htmlspecialchars($class_id) ?>">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

        <div class="form-group">
            <label>Rating</label>
            <select name="rating" class="select-input" aria-label="Select rating">                
                <option value="5">5 ★</option>
                <option value="4">4 ★</option>
                <option value="3">3 ★</option>
                <option value="2">2 ★</option>
                <option value="1">1 ★</option>
            </select>
        </div>

        <div class="form-group">
            <label>Comment</label>
            <textarea name="comment" rows="5" required class="form-input"></textarea>
        </div>

        <button type="submit" class="btn btn-primary btn-submit">
            Submit review
        </button>

    </form>
</main>


<?php
}
?>