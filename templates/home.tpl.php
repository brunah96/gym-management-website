<?php
declare(strict_types=1);

function drawHome() {
?>
<main class="container home-container">

    <section class="home-hero">
        <p class="home-label">⬡ FitHub</p>
        <h1>Welcome to FitHub Gym</h1>
        <p class="home-sub">"Transform your body, empower your mind."</p>
        <p class="home-sub">"Every day is a new chance to get stronger."</p>
        <span class="home-badge">📍 Your fitness journey starts here</span>
    </section>

    <hr class="home-divider">

    <section class="home-about">
        <p>FitHub is more than a gym... it's a community. Whether you're just starting out or pushing your limits, we have everything you need to reach your goals. Our expert trainers, diverse classes, and top-tier equipment are here for you every step of the way.</p>
        <p>Here you get access to a full schedule of fitness classes, personal trainers, and equipment booking! All in one place.</p>
    </section>

    <section class="home-gallery">
        <img src="../uploads/foto1.jpg" alt="foto1" class="home-gallery-img">
        <img src="../uploads/foto2.jpg" alt="foto2" class="home-gallery-img">
        <img src="../uploads/foto3.jpg" alt="foto3" class="home-gallery-img">
    </section>

    <ul class="home-features">
        <li class="card home-feat-card">
            <div class="home-feat-icon">📅</div>
            <h2 class="home-feat-title">Fitness classes</h2>
            <p class="home-feat-desc">Browse and enroll in Yoga, HIIT, Cycling, Pilates and more.</p>
            <a href="schedule.php" class="btn btn-block">View schedule</a>
        </li>

        <li class="card home-feat-card">
            <div class="home-feat-icon">👥</div>
            <h2 class="home-feat-title">Expert trainers</h2>
            <p class="home-feat-desc">Meet our certified trainers.</p>
            <a href="trainer.php" class="btn btn-block">Meet trainers</a>
        </li>

        <li class="card home-feat-card">
            <div class="home-feat-icon">🏋️</div>
            <h2 class="home-feat-title">Equipment</h2>
            <p class="home-feat-desc">Check availability and reserve gym equipment in advance.</p>
            <a href="equipment.php" class="btn btn-block">View equipment</a>
        </li>

        <li class="card home-feat-card">
            <div class="home-feat-icon">⭐</div>
            <h2 class="home-feat-title">Reviews</h2>
            <p class="home-feat-desc">Leave feedback on classes and read what other members say.</p>
            <a href="schedule.php" class="btn btn-block">Browse classes</a>
        </li>
    </ul>

    <hr class="home-divider">

    <section class="home-cta">
        <p class="page-subtitle">Ready to start?</p>

        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn btn-primary">Join FitHub</a>
            <a href="login.php" class="btn">Login</a>
        <?php else: ?>
            <a href="schedule.php" class="btn btn-primary">View schedule</a>
        <?php endif; ?>
    </section>

</main>
<?php
}
?>
