<?php

function drawTrainerList($trainers) {
?>
<main class="container container-short">    <header class="page-title page-title-detail">
        <h1>Our Personal Trainers</h1>
        <p class="page-subtitle">Meet our certified experts and find the perfect match for your fitness goals.</p>
    </header>

    <div class="trainers-grid">
        <?php if (empty($trainers)): ?>
            <p class="empty-msg">No trainers available at the moment.</p>
        <?php else: ?>
            <?php foreach ($trainers as $t): ?>
                <div class="card trainer-card">
                    <div class="trainer-avatar-wrap">
                        <?php if (!empty($t['profile_photo']) && file_exists(__DIR__ . '/../uploads/' . $t['profile_photo'])): ?>
                            <img src="../uploads/<?= htmlspecialchars($t['profile_photo']) ?>" alt="Trainer Photo" class="trainer-photo-md">
                        <?php else: ?>
                            <div class="avatar trainer-avatar-md">
                                <?= strtoupper(substr($t['name'] ?? $t['username'], 0, 2)) ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <h2 class="trainer-card-name"><?= htmlspecialchars($t['name'] ?? $t['username']) ?></h2>
                    <p class="trainer-username">@<?= htmlspecialchars($t['username']) ?></p>
                    
                    <div class="trainer-specs">
                        <span class="trainer-specs-label">Specializations</span>
                        <p class="trainer-specs-value">
                            <?= !empty($t['specializations']) ? htmlspecialchars($t['specializations']) : 'General Fitness' ?>
                        </p>
                    </div>

                    <a href="trainer.php?id=<?= $t['id'] ?>" class="btn btn-primary btn-block">
                        View Full Profile
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>
<?php
}

function drawTrainerDetails($trainer, $upcoming_classes, $display_bio, $display_certs) {
?>
<main class="container container-short trainer-page">    
    <header class="page-title page-title-detail page-title-left-align">
        <a href="trainer.php" class="back-link">← Back to Trainers</a>
    </header>

    <?php if (!$trainer): ?>
        <div class="card card-notfound">
            <p class="notfound-text">Trainer not found.</p>
        </div>
    <?php else: ?>
        <div class="trainer-detail-grid">
            
            <div class="card trainer-profile-card">
                <div class="trainer-avatar-wrap">
                    <?php if (!empty($trainer['profile_photo']) && file_exists(__DIR__ . '/../uploads/' . $trainer['profile_photo'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($trainer['profile_photo']) ?>" alt="Trainer Photo" class="trainer-photo-lg">
                    <?php else: ?>
                        <div class="avatar trainer-avatar-lg">
                            <?= strtoupper(substr($trainer['name'] ?? 'TR', 0, 2)) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <h1 class="trainer-detail-name"><?= htmlspecialchars($trainer['name'] ?? 'Trainer') ?></h1>
                <p class="trainer-detail-spec">
                    💪 <?= !empty($trainer['specializations']) ? htmlspecialchars($trainer['specializations']) : 'General Fitness Expert' ?>
                </p>
                
                <div class="trainer-info">
                    <h2 class="trainer-info-label">Certifications</h2>
                    <p class="trainer-certs">
                        📜 <?= htmlspecialchars($display_certs) ?>
                    </p>
                    
                    <h2 class="trainer-info-label">Biography</h2>
                    <p class="trainer-bio-text">
                        <?= nl2br(htmlspecialchars($display_bio)) ?>
                    </p>
                </div>
            </div>

            <div>
                <h3 class="trainer-section-title">Classes Taught by This Trainer</h3>

                <div class="trainer-classes-grid" id="trainer-classes"></div>

            </div>
        </div>
    <?php endif; ?>
</main>

<script src="../javascript/trainer.js" defer></script>
<?php
}
?>
