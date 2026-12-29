<?php

function drawHeader() {
    $current_page = basename($_SERVER['PHP_SELF']);
    $h_name = $_SESSION['user_name'] ?? '?';
    $h_photo = $_SESSION['profile_photo'] ?? null;
    $h_plan = $_SESSION['membership_plan'] ?? null;
    $role = $_SESSION['role'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitHub</title>
    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/header.css">
    <link rel="stylesheet" href="../css/schedule.css">
    <link rel="stylesheet" href="../css/trainer.css">
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="stylesheet" href="../css/equipment.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/home.css">
     <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
    <header class="topbar">
        <p class="logo">⬡ FitHub</p>
        <nav>
            <ul>
                <li><a href="../pages/home.php" class="<?= $current_page === 'home.php' ? 'nav-active' : '' ?>">Home</a></li>
                <li><a href="../pages/schedule.php" class="<?= $current_page === 'schedule.php' ? 'nav-active' : '' ?>">Schedule</a></li>
                <li><a href="../pages/trainer.php" class="<?= $current_page === 'trainer.php' ? 'nav-active' : '' ?>">Trainers</a></li>
                <li><a href="../pages/equipment.php" class="<?= $current_page === 'equipment.php' ? 'nav-active' : '' ?>">Equipment</a></li>
                <?php if ($role === 'Member'): ?>
                    <li><a href="../pages/my_reservations.php" class="<?= $current_page === 'my_reservations.php' ? 'nav-active' : '' ?>">My Bookings</a></li>
                <?php endif; ?>
                <?php if ($role === 'Admin'): ?>
                    <li><a href="../pages/admin_dashboard.php" class="<?= $current_page === 'admin_dashboard.php' ? 'nav-active' : '' ?>">Admin Panel</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <div class="topbar-user">
            <?php if (!empty($h_plan)): ?>
                <span class="plan-badge"><?= htmlspecialchars($h_plan) ?></span>
            <?php endif; ?>
            <div class="user-profile-mini">
                <a href="../pages/profile.php" class="profile-link" title="View Profile">
                    <?php if (!empty($h_photo) && file_exists(__DIR__ . '/../uploads/' . $h_photo)): ?>
                        <img src="../uploads/<?= htmlspecialchars($h_photo) ?>" alt="Profile" class="profile-img-xs">
                    <?php else: ?>
                        <span class="avatar avatar-xs">
                            <?= htmlspecialchars(strtoupper(substr($h_name, 0, 1))) ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="../actions/action_logout.php" class="btn btn-logout">Logout</a>
            <?php endif; ?>
        </div>
    </header>
<?php
}

function drawFooter() {
?>
    <footer class="footer">
        <p>Copyright &copy; FitHub, 2026</p>
    </footer>
</body>
</html>
<?php
}
?>

<?php
function drawMinimalHeader() {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitHub</title>

    <link rel="stylesheet" href="../css/base.css">
    <link rel="stylesheet" href="../css/components.css">
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="stylesheet" href="../css/responsive.css">
</head>
<body>
<main class="login-wrapper">
<?php
}
?>
