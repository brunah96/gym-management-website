<?php

function drawCreateClassForm($trainers, $csrf, $userRole) {
?>
<main class="container container-short">
    <header class="page-title">
        <h1>Create class</h1>
        <p class="page-subtitle">Add a new fitness class to the schedule</p>
    </header>

    <form class="card form-container" action="../actions/action_create_class.php" method="POST">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">

        <div class="form-group-full">
            <label class="form-label">Class name</label>
            <input type="text" name="name" class="form-input" required>
        </div>

        <div class="form-group-full">
            <label class="form-label">Type</label>
            <select name="type" class="form-input">
                <option value="Yoga">Yoga</option>
                <option value="HIIT">HIIT</option>
                <option value="Cycling">Cycling</option>
                <option value="Pilates">Pilates</option>
            </select>
        </div>

        <div class="form-row">
            <div class="flex: 1;">
                <label class="form-label">Date</label>
                <input type="date" name="class_date" class="form-input" required min="<?= date('Y-m-d') ?>">
            </div>
            <div class="flex: 1;">
                <label class="form-label">Time</label>
                <input type="time" name="class_time" class="form-input" required>
            </div>
        </div>

        <div class="form-group-full">
            <label class="form-label">Location</label>
            <select name="location" class="form-input" required>
                <option value="">-- Select a Location --</option>
                <option value="Studio 1">Studio 1</option>
                <option value="Studio 2">Studio 2</option>
                <option value="Studio 3">Studio 3</option>
                <option value="Studio 4">Studio 4</option>
                <option value="Outdoor Area">Outdoor Area</option>
            </select>
        </div>

        <div class="form-group-full">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-input" min="1" required>
        </div>

        <?php if ($userRole === 'Admin'): ?>
            <div class="form-group-full">
                <label class="form-label">Assign Trainer</label>
                <select name="trainer_id" class="form-input" required>
                    <option value="">-- Select a Trainer --</option>
                    <?php foreach ($trainers as $trainer): ?>
                        <option value="<?= $trainer['id'] ?>"><?= htmlspecialchars($trainer['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary btn-block">Create class</button>
    </form>
</main>
<?php
}

function drawEditClassForm($class, $trainers, $csrf, $userRole) {
?>
<main class="container container-short">
    <header class="page-title">
        <h1>Edit class</h1>
        <p class="page-subtitle">Update class details and options</p>
    </header>

    <form class="card form-container" action="../actions/action_edit_class.php" method="POST">
        <input type="hidden" name="id" value="<?= $class['id'] ?>">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">

        <div class="form-group-full">
            <label class="form-label">Class name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($class['name']) ?>" class="form-input" required>
        </div>

        <div class="form-group-full">
            <label class="form-label">Type</label>
            <select name="type" class="form-input">
                <option value="Yoga" <?= ($class['type'] === 'Yoga') ? 'selected' : '' ?>>Yoga</option>
                <option value="HIIT" <?= ($class['type'] === 'HIIT') ? 'selected' : '' ?>>HIIT</option>
                <option value="Cycling" <?= ($class['type'] === 'Cycling') ? 'selected' : '' ?>>Cycling</option>
                <option value="Pilates" <?= ($class['type'] === 'Pilates') ? 'selected' : '' ?>>Pilates</option>
            </select>
        </div>

        <div class="form-row">
            <div class="form-group-full flex-1">
                <label class="form-label">Date</label>
                <input type="date" name="class_date" value="<?= htmlspecialchars($class['class_date']) ?>" class="form-input" required>
            </div>
            <div class="form-group-full flex-1">
                <label class="form-label">Time</label>
                <input type="time" name="class_time" value="<?= htmlspecialchars($class['class_time']) ?>" class="form-input" required>
            </div>
        </div>

        <div class="form-group-full">
            <label class="form-label">Location</label>
            <select name="location" class="form-input" required>
                <option value="Studio 1" <?= $class['location'] === 'Studio 1' ? 'selected' : '' ?>>Studio 1</option>
                <option value="Studio 2" <?= $class['location'] === 'Studio 2' ? 'selected' : '' ?>>Studio 2</option>
                <option value="Studio 3" <?= $class['location'] === 'Studio 3' ? 'selected' : '' ?>>Studio 3</option>
                <option value="Studio 4" <?= $class['location'] === 'Studio 4' ? 'selected' : '' ?>>Studio 4</option>
                <option value="Outdoor Area" <?= $class['location'] === 'Outdoor Area' ? 'selected' : '' ?>>Outdoor Area</option>
            </select>
        </div>

        <div class="form-group-full">
            <label class="form-label">Capacity</label>
            <input type="number" name="capacity" value="<?= (int)$class['capacity'] ?>" class="form-input" min="1" required>
        </div>

        <?php if ($userRole === 'Admin'): ?>
            <div class="form-group-full">
                <label class="form-label">Assign Trainer</label>
                <select name="trainer_id" class="form-input" required>
                    <?php foreach ($trainers as $trainer): ?>
                        <option value="<?= $trainer['id'] ?>" <?= ($class['trainer_id'] == $trainer['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($trainer['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php else: ?>
            <input type="hidden" name="trainer_id" value="<?= $class['trainer_id'] ?>">
        <?php endif; ?>

        <div class="class-edit-actions">
            <a href="schedule.php" class="btn class-edit-cancel">Cancel</a>
            <button type="submit" class="btn btn-primary class-edit-save">Save Changes</button>
        </div>
    </form>
</main>
<?php
}

function drawSchedule($classes, $all_trainers, $userRole, $userId, $csrf) {
?>
<main class="container container-short">
    <header class="page-title">
        <div class="page-title-top">
            <div>
                <h1>Fitness classes</h1>
                <?php if ($userRole === 'Trainer'): ?>
                    <p>Track and manage your assigned class schedule</p>
                <?php elseif ($userRole === 'Admin'): ?>
                    <p>Manage the entire class catalog</p>
                <?php else: ?>
                    <p>Browse and enroll in available fitness classes</p>
                <?php endif; ?>
            </div>
            <?php if ($userRole === 'Admin' || $userRole === 'Trainer'): ?>
                <a href="create_class.php" class="btn btn-primary">+ Add class</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="filters-wrap">
        <div class="filter-tags">
            <span class="filter-label">Filter:</span>
            <ul class="filter-list">
                <li><button type="button" class="btn filter-btn active" data-filter="all" aria-label="Filter by all types">All types</button></li>
                <li><button type="button" class="btn filter-btn" data-filter="Yoga" aria-label="Filter by Yoga">Yoga</button></li>
                <li><button type="button" class="btn filter-btn" data-filter="HIIT" aria-label="Filter by HIIT">HIIT</button></li>
                <li><button type="button" class="btn filter-btn" data-filter="Cycling" aria-label="Filter by Cycling">Cycling</button></li>
                <li><button type="button" class="btn filter-btn" data-filter="Pilates" aria-label="Filter by Pilates">Pilates</button></li>
            </ul>
        </div>

        <select id="trainer-filter" class="select-input" aria-label="Filter by trainer">
            <option value="all">All trainers</option>
            <?php foreach ($all_trainers as $t): ?>
                <option value="<?= htmlspecialchars($t['name']) ?>"><?= htmlspecialchars($t['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="date" id="date-filter" class="date-input" aria-label="Filter by date">
        <button type="button" id="clear-date-btn" class="btn clear-date-btn">Clear Date</button>
    </div>

    <div class="class-list">
        <?php foreach ($classes as $class): ?>
            <?php
                $roster = $class['roster'];
                $enrolled = count($roster);

                $capacity = $class['capacity'];
                $spots_left = $capacity - $enrolled;
                $is_full = ($spots_left <= 0);
                $progress_width = ($capacity > 0) ? ($enrolled / $capacity) * 100 : 0;
                $classDateTime = strtotime($class['class_date'] . ' ' . $class['class_time']);
                $is_past = $classDateTime < time();

                $is_enrolled = $class['is_enrolled'];

                $class_type = $class['type'] ?? 'Yoga';
                $trainer_name = $class['trainer_name'] ?? 'Trainer Unassigned';
                $class_date = $class['class_date'] ?? '';
            ?>

            <article class="card class-item"
                     id="class-card-<?= $class['id'] ?>"
                     data-id="<?= $class['id'] ?>"
                     data-class-type="<?= htmlspecialchars($class_type) ?>"
                     data-trainer="<?= htmlspecialchars($trainer_name) ?>"
                     data-date="<?= htmlspecialchars($class_date) ?>"
                     data-time="<?= htmlspecialchars($class['class_time']) ?>"
                     data-capacity="<?= $capacity ?>">

                <header class="class-header">
                    <div class="class-title-group">
                        <span class="badge badge-<?= strtolower(htmlspecialchars($class_type)) ?>">
                            <?= htmlspecialchars($class_type) ?>
                        </span>
                        <h2><?= htmlspecialchars($class['name']) ?></h2>
                    </div>

                    <?php if ($is_past && $userRole === 'Member' && $is_enrolled): ?>
                        <a href="class_reviews.php?id=<?= $class['id'] ?>" class="btn">Leave Review</a>
                    <?php elseif ($is_past): ?>
                        <a href="class_reviews.php?id=<?= $class['id'] ?>" class="btn">View reviews</a>
                    <?php elseif ($userRole === 'Member'): ?>
                        <div class="action-buttons-wrap">
                            <?php if ($is_enrolled): ?>
                                <form action="../actions/action_unenroll.php" method="POST" class="ajax-form form-inline">
                                    <input type="hidden" name="class_id" value="<?= htmlspecialchars($class['id']) ?>">
                                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                    <button type="submit" class="btn btn-danger action-btn">Unenroll</button>
                                </form>
                            <?php elseif ($is_full): ?>
                                <button class="btn action-btn" disabled>Full</button>
                            <?php else: ?>
                                <form action="../actions/action_enroll.php" method="POST" class="ajax-form form-inline">
                                    <input type="hidden" name="class_id" value="<?= htmlspecialchars($class['id']) ?>">
                                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                    <button type="submit" class="btn btn-primary action-btn">Enroll</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </header>

                <ul class="class-details class-details-spaced">
                    <li>🕒 <?= htmlspecialchars($class['class_time']) ?></li>
                    <li>📅 <?= htmlspecialchars($class_date) ?></li>
                    <li>📍 <?= htmlspecialchars($class['location']) ?></li>
                </ul>

                <a href="trainer.php?id=<?= $class['trainer_id'] ?>" class="class-trainer">
                    <?php if (!empty($class['trainer_photo']) && file_exists(__DIR__ . '/../uploads/' . $class['trainer_photo'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($class['trainer_photo']) ?>" alt="" class="trainer-img">
                    <?php else: ?>
                        <span class="avatar avatar-sm">
                            <?= strtoupper(substr($trainer_name, 0, 2)) ?>
                        </span>
                    <?php endif; ?>
                    <span><?= htmlspecialchars($trainer_name) ?></span>
                </a>

                <footer class="progress-wrap">
                    <div class="progress-stats">
                        <span class="spots-count" id="count-<?= $class['id'] ?>">
                            <?= $enrolled ?> / <?= $capacity ?> spot
                        </span>
                        <span class="spots-left" id="spots-<?= $class['id'] ?>">
                            <?= $is_full ? 'Full' : $spots_left . ' left' ?>
                        </span>
                    </div>
                    <div class="progress-bar-bg" id="class-<?= $class['id'] ?>">
                        <div class="progress-fill <?= $is_full ? 'full' : '' ?>"></div>
                    </div>
                </footer>

                <?php if ($userId && (($userRole === 'Trainer' && $userId == $class['trainer_id']) || $userRole === 'Admin')): ?>
                    <div class="roster-section">
                        <button type="button" class="btn toggle-roster-btn">
                            📋 View Member Roster (<?= $enrolled ?>)
                        </button>

                        <div class="roster-list">
                            <h3 class="roster-title">Enrolled Members:</h3>
                            <?php if (empty($roster)): ?>
                                <p class="roster-empty">No members checked in yet.</p>
                            <?php else: ?>
                                <ul>
                                    <?php foreach ($roster as $member): ?>
                                        <li class="roster-item">
                                            <span>👤 <?= htmlspecialchars($member['name']) ?></span>
                                            <span class="roster-username">@<?= htmlspecialchars($member['username']) ?></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="class-actions">
                    <?php if ($userRole === 'Admin' || ($userRole === 'Trainer' && $userId == $class['trainer_id'])): ?>
                        <a href="edit_class.php?id=<?= $class['id'] ?>" class="btn btn-edit-sm">✏️ Edit</a>
                    <?php endif; ?>
                    <?php if ($userRole === 'Admin' || ($userRole === 'Trainer' && $userId == $class['trainer_id'])): ?>
                        <form action="../actions/action_delete_class.php" method="POST" class="form-flush" onsubmit="return confirm('Are you sure?');">
                            <input type="hidden" name="id" value="<?= $class['id'] ?>">
                            <input type="hidden" name="csrf" value="<?= $csrf ?>">
                            <button type="submit" class="btn btn-delete-sm">🗑️ Remove</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</main>

<script src="../javascript/schedule.js" defer></script>
<script src="../javascript/update_spots.js" defer></script>

<?php
}
?>