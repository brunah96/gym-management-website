<?php

function drawEditProfileForm($user, $userRole, $trainer_bio, $trainer_certs, $trainer_specializations, $csrf) {
?>
<main class="container container-short edit-profile-container">
    <h1>Edit Profile</h1>

    <form action="../actions/action_edit_profile.php" method="post" enctype="multipart/form-data" class="card">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

        <div class="form-group">
            <label class="form-label">Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" class="form-input" maxlength="100" required>
        </div>

        <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" class="form-input" maxlength="100" required>
        </div>

        <div class="form-group">
            <label class="form-label">New Password (optional)</label>
            <input type="password" name="password" class="form-input" minlength="6">
        </div>

        <div class="form-group">
            <label class="form-label">Profile Photo</label>
            <input type="file" name="photo" accept="image/png, image/jpeg" class="form-input">
        </div>

        <?php if ($userRole === 'Trainer'): ?>
            <div class="trainer-profile-section">
                <h2 class="trainer-profile-subtitle">Trainer Public Profile</h2>

                <div class="form-group">
                    <label class="form-label">Specializations</label>
                    <input type="text" name="specializations" value="<?= htmlspecialchars($trainer_specializations) ?>" class="form-input" placeholder="e.g., Pilates, Weight Loss, CrossFit">
                </div>

                <div class="form-group">
                    <label class="form-label">Certifications</label>
                    <input type="text" name="certifications" value="<?= htmlspecialchars($trainer_certs) ?>" class="form-input" placeholder="e.g., REPs Level 3, First Aid">
                </div>

                <div class="form-group">
                    <label class="form-label">Biography</label>
                    <textarea name="bio" rows="4" class="form-input" placeholder="Tell the members about your training experience..."><?= htmlspecialchars($trainer_bio) ?></textarea>
                </div>
            </div>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
    </form>
</main>
<?php
}

function drawLoginForm($error_message) {
?>
<main class="login-wrapper">
    <header class="login-header">
        <h1>⬡ FitHub</h1>
        <p>Gym management platform</p>
    </header>

    <div class="login-tabs">
        <button class="btn active" type="button">Log in</button>
        <a class="btn" href="register.php">Register</a>
    </div>

    <?php if ($error_message): ?>
        <p class="error-msg">
            <?= htmlspecialchars(str_replace('+', ' ', $error_message)) ?>
        </p>
    <?php endif; ?>

    <form class="card login-form" action="../actions/action_login.php" method="post">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="johndoe" autocomplete="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="••••••••" autocomplete="current-password" required>
        </div>
        <button type="submit" class="btn btn-submit">Log in</button>
    </form>
</main>
<?php
}

function drawMyBookings($my_class_bookings, $my_equipment_reservations, $csrf, $params) {
?>
<main class="container container-short">
    <?php if (isset($params['success'])): ?>
        <div class="alert alert-success">🟢 <?= htmlspecialchars($params['success']) ?></div>
    <?php endif; ?>
    <?php if (isset($params['error'])): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($params['error']) ?></div>
    <?php endif; ?>

    <header class="page-title page-title-spaced">
        <h1>My Bookings</h1>
        <p class="page-subtitle">Manage all your fitness schedules in one place</p>
    </header>

    <div class="card bookings-card">
        <h2 class="section-header">🏋️ Fitness Classes</h2>

        <?php if (empty($my_class_bookings)): ?>
            <p class="bookings-empty">You are not enrolled in any fitness classes yet.</p>
        <?php else: ?>
            <ul class="booking-list">
                <?php foreach ($my_class_bookings as $booking): ?>
                    <li class="booking-item">
                        <div>
                            <span class="booking-name"><?= htmlspecialchars($booking['class_name']) ?></span>
                            <span class="booking-location">📍 <?= htmlspecialchars($booking['location']) ?></span>
                        </div>

                        <?php
                            $classDateTime = strtotime($booking['class_date'] . ' ' . $booking['class_time']);
                            $is_past = $classDateTime < time();
                        ?>
                        <div class="booking-actions">
                            <span class="booking-time-display">
                                <?= htmlspecialchars($booking['class_date']) ?><br>
                                <span class="booking-time-at">at</span> <?= htmlspecialchars($booking['class_time']) ?>
                            </span>

                            <?php if ($is_past): ?>
                                <a href="class_reviews.php?id=<?= $booking['class_id'] ?>" class="btn btn-review">Review</a>
                            <?php else: ?>
                                <form action="../actions/action_unenroll.php" method="POST" ... class="form-flush">
                                    <input type="hidden" name="class_id" value="<?= $booking['class_id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Leave</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="card bookings-card">
        <h2 class="section-header">📅 Equipment Slots</h2>

        <?php if (empty($my_equipment_reservations)): ?>
            <p class="bookings-empty">You haven't reserved any equipment slots yet.</p>
        <?php else: ?>
            <ul class="booking-list">
                <?php foreach ($my_equipment_reservations as $res):
                    $resEndDateTime = strtotime($res['reservation_date'] . ' ' . $res['end_time']);
                    $is_finished = $resEndDateTime < time();
                ?>
                    <?php if (!$is_finished): ?>
                        <li class="booking-item" data-end-time="<?= htmlspecialchars($res['reservation_date'] . ' ' . $res['end_time']) ?>">
                            <span class="booking-equip">💪 <?= htmlspecialchars($res['equip_name']) ?></span>

                            <div class="booking-actions">
                                <span class="booking-time-display">
                                    <?= htmlspecialchars($res['reservation_date']) ?>
                                    <span class="booking-time-at">at</span> <?= htmlspecialchars($res['start_time']) ?> - <?= htmlspecialchars($res['end_time']) ?>
                                </span>

                               <form action="../actions/action_cancel_reservation.php" method="POST" class="form-flush">
                                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                    <input type="hidden" name="id" value="<?= $res['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Cancel</button>
                                </form>
                            </div>
                        </li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</main>
<?php
}

function drawProfile($user, $userRole, $membership_plan, $csrf, $params) {
?>
<main class="container container-short">
    <?php if (isset($params['success'])): ?>
        <div class="alert alert-success">🟢 <?= htmlspecialchars(str_replace('+', ' ', $params['success'])) ?></div>
    <?php endif; ?>

    <?php if (isset($params['error'])): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars(str_replace('+', ' ', $params['error'])) ?></div>
    <?php endif; ?>

    <header class="page-title-top page-header-margin">
        <div>
            <h1>My Profile</h1>
            <p class="page-subtitle">Manage your account information</p>
        </div>
        <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
    </header>

    <article class="card profile-card profile-card-layout">

        <?php if (!empty($user['profile_photo']) && file_exists(__DIR__ . '/../uploads/' . $user['profile_photo'])): ?>
            <img src="../uploads/<?= htmlspecialchars($user['profile_photo']) ?>" alt="Profile Photo" class="profile-photo">
        <?php endif; ?>

        <h2 class="profile-name"><?= htmlspecialchars($user['name']) ?></h2>

        <section class="profile-info">
            <p><strong>Username:</strong> @<?= htmlspecialchars($user['username']) ?></p>
            <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
        </section>

        <?php if ($userRole === 'Member'): ?>
            <section class="membership-section">
                <h2 class="membership-title">Membership Plan &amp; Billing</h2>
                <p class="membership-info">
                    Current Plan: <span class="membership-badge"><?= htmlspecialchars($membership_plan) ?></span>
                </p>

                <form action="../actions/action_update_plan.php" method="POST" class="membership-form">
                    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

                    <div class="membership-form-row">
                        <select name="plan" required class="select-input flex-1">
                            <option value="Basic" <?= $membership_plan === 'Basic' ? 'selected' : '' ?>>Basic Tier - €19.99/mo</option>
                            <option value="Premium" <?= $membership_plan === 'Premium' ? 'selected' : '' ?>>Premium Tier - €29.99/mo</option>
                            <option value="Platinum" <?= $membership_plan === 'Platinum' ? 'selected' : '' ?>>Platinum Tier - €49.99/mo</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Pay &amp; Upgrade</button>
                    </div>
                    <p class="membership-hint">🔒 Secure payment. Your account will be updated instantly.</p>
                </form>
            </section>
        <?php endif; ?>
        <footer class="profile-meta">
            <p>Member since <?= date('Y', strtotime($user['created_at'] ?? 'now')) ?></p>
        </footer>

    </article>
</main>
<?php
}

function drawRegisterForm($error) {
?>
<main class="login-wrapper">
    <header class="login-header">
        <h1>⬡ FitHub</h1>
        <p>Create your account</p>
    </header>

    <div class="login-tabs">
        <a class="btn" href="login.php">Log in</a>
        <button class="btn active" type="button">Register</button>
    </div>

    <?php if ($error): ?>
        <p class="error-msg">
            <?= htmlspecialchars(str_replace('+', ' ', $error)) ?>
        </p>
    <?php endif; ?>

    <form class="card login-form" action="../actions/action_register.php" method="post">
        <input type="hidden" name="csrf" value="<?= $_SESSION['csrf'] ?>">

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" placeholder="Full name" required maxlength="100">
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="username" required maxlength="100">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="••••••••" required maxlength="50">
        </div>

        <div class="form-group">
            <label>Register as</label>
            <select name="role" class="select-input select-full">
                <option value="Member">Gym Member</option>
                <option value="Trainer">Trainer</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-submit btn-submit-spaced">Register</button>
    </form>
</main>
<?php
}
?>