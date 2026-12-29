<?php

function drawCreateUserForm($error = null) {
?>
<main class="login-wrapper">
    <header class="login-header">
        <h1>Create User</h1>
        <p>Admin — Create a new account</p>
    </header>

    <?php if ($error): ?>
        <p class="error-msg">
            <?= htmlspecialchars(str_replace('+', ' ', $error)) ?>
        </p>
    <?php endif; ?>

    <form class="card login-form" action="../actions/action_admin_create_user.php" method="post">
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
            <label>Role</label>
            <select name="role" class="select-input select-full">
                <option value="Member">Member</option>
                <option value="Trainer">Trainer</option>
                <option value="Admin">Admin</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary btn-submit btn-submit-spaced">Create User</button>
    </form>
</main>
<?php
} 

function drawAdminDashboard($total_members, $total_trainers, $total_classes, $total_equipment) {
?>
<main class="container container-short">    <header class="page-title">
        <h1>Admin Dashboard</h1>
        <p>Global management panel for FitHub</p>
    </header>

    <div class="stats-grid">
        <div class="card admin-card">
            <strong><?= htmlspecialchars($total_members) ?></strong>
            <span>Active Members</span>
        </div>
        <div class="card admin-card">
            <strong><?= htmlspecialchars($total_trainers) ?></strong>
            <span>Trainers</span>
        </div>
        <div class="card admin-card">
            <strong><?= htmlspecialchars($total_classes) ?></strong>
            <span>Scheduled Classes</span>
        </div>
    </div>

    <div class="stats-grid">
        <a href="admin_users.php" class="card stat-box-link">
            <span>👥</span>
            <strong>Manage Users</strong>
        </a>
        <a href="equipment.php" class="card stat-box-link">
            <span>🏋️</span>
            <strong>Equipment (<?= htmlspecialchars($total_equipment) ?>)</strong>
        </a>
        <a href="schedule.php" class="card stat-box-link">
            <span>📅</span>
            <strong>Class Catalog</strong>
        </a>
    </div>
</main>
<?php
}

function drawAdminUsersList($users, $successMsg, $csrf, $currentUserId) {
?>
<main class="container container-short">    
    <header class="page-title-top">
        <div class="page-title-left">
            <h1>Gym Users</h1>
            <p>Manage accounts, roles, and membership plans</p>
        </div>
        <a href="admin_create_user.php" class="btn btn-primary">➕ Create User</a>
    </header>

    <?php if ($successMsg): ?>
        <div class="alert alert-success" >
            🟢 <?= htmlspecialchars(str_replace('+', ' ', $successMsg)) ?>
        </div>
    <?php endif; ?>

    <ul class="card-list">
        <?php foreach ($users as $u): ?>
            <li>
                <article class="card simple-list-card">
                    <div class="simple-list-left">
                        <?php 
                            $badge_class = 'badge-yoga';
                            if ($u['role'] === 'Trainer') $badge_class = 'badge-cycling'; 
                            if ($u['role'] === 'Admin') $badge_class = 'badge-hiit'; 
                        ?>
                        <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($u['role']) ?></span>
                        <div>
                            <strong><?= htmlspecialchars($u['name']) ?></strong>
                            <?php if ($u['is_active'] == 0): ?><span class="badge badge-hiit">Inactive</span><?php endif; ?>
                            <p class="user-username">@<?= htmlspecialchars($u['username']) ?></p>
                        </div>
                    </div>

                    <div class="simple-list-right">
                        <?php if ($u['id'] !== $currentUserId): ?>
                            
                            <?php if ($u['role'] === 'Member'): ?>
                                <form action="../actions/action_admin_update_plan.php" method="POST">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                    <select name="plan" class="select-input">
                                        <option value="Basic" <?= $u['membership_plan'] === 'Basic' ? 'selected' : '' ?>>Basic</option>
                                        <option value="Premium" <?= $u['membership_plan'] === 'Premium' ? 'selected' : '' ?>>Premium</option>
                                        <option value="Platinum" <?= $u['membership_plan'] === 'Platinum' ? 'selected' : '' ?>>Platinum</option>
                                    </select>
                                    <button type="submit" class="btn">Update</button>
                                </form>
                            <?php endif; ?>

                            <form action="../actions/action_update_role.php" method="POST">
                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                <select name="new_role" class="select-input">
                                    <option value="Member" <?= $u['role'] === 'Member' ? 'selected' : '' ?>>Member</option>
                                    <option value="Trainer" <?= $u['role'] === 'Trainer' ? 'selected' : '' ?>>Trainer</option>
                                    <option value="Admin" <?= $u['role'] === 'Admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </form>

                            <?php if ($u['is_active'] == 1): ?>
                                <form action="../actions/action_deactivate_user.php" method="POST">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                    <button type="submit" class="btn btn-danger">Deactivate</button>
                                </form>
                            <?php else: ?>
                                <form action="../actions/action_activate_user.php" method="POST">
                                    <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                    <button type="submit" class="btn btn-success">Activate</button>
                                </form>
                            <?php endif; ?>

                        <?php else: ?>
                            <em>You (Admin)</em>
                        <?php endif; ?>
                    </div>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
</main>
<?php
}
?>