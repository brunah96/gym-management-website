<?php

function drawAddEquipmentForm($csrf) {
?>
<main class="container container-short">    
    <header class="page-title">
        <h1>Add New Equipment</h1>
        <p class="page-subtitle">Register a new machine or equipment batch</p>
    </header>

    <form action="../actions/action_add_equipment.php" method="POST" enctype="multipart/form-data" class="equipment-form">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        
        <div class="form-group-full">
            <label class="form-label">Equipment Name</label>
            <input type="text" name="name" class="form-input" required>
        </div>
        
        <div class="form-group-full">
            <label class="form-label">Image (Optional)</label>
            <input type="file" name="image" accept="image/*" class="form-input">
        </div>
        
        <div class="form-group-full">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-input" value="1" min="1" required>
        </div>

        <div class="form-group-full">
            <label class="form-label">Type / Category</label>
            <select name="type" class="form-input" required>
                <option value="Cardio">Cardio</option>
                <option value="Strength">Strength</option>
                <option value="Flexibility">Flexibility</option>
                <option value="Free weights">Free weights</option>
            </select>
        </div>
        
        <div class="form-group-full">
            <label class="form-label">Initial Status</label>
            <select name="status" class="form-input" required>
                <option value="Available">Available</option>
                <option value="In Maintenance">In Maintenance</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary btn-block">Add Equipment</button>
    </form>
</main>
<?php
}

function drawEditEquipmentForm($equip, $csrf) {
?>
<main class="container container-short">    <header class="page-title">
        <h1>Edit Equipment</h1>
        <p class="page-subtitle">Update details for <?= htmlspecialchars($equip['name']) ?></p>
    </header>

    <form action="../actions/action_edit_equipment.php" method="POST" enctype="multipart/form-data" class="card equipment-form">
        <input type="hidden" name="csrf" value="<?= $csrf ?>">
        <input type="hidden" name="id" value="<?= $equip['id'] ?>">
        
        <div class="form-group-full">
            <label class="form-label">Equipment Name</label>
            <input type="text" name="name" class="form-input" value="<?= htmlspecialchars($equip['name']) ?>" required>
        </div>
        
        <div class="form-group-full">
            <label class="form-label">New Image (Leave empty to keep current)</label>
            <?php if (!empty($equip['image'])): ?>
                <p class="equipment-has-image">Currently has an image.</p>
            <?php endif; ?>
            <input type="file" name="image" accept="image/*" class="form-input">
        </div>
        
        <div class="form-group-full">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-input" value="<?= (int)$equip['quantity'] ?>" min="1" required>
        </div>
        
        <div class="form-group-full">
            <label class="form-label">Type / Category</label>
            <select name="type" class="form-input" required>
                <option value="Cardio" <?= ($equip['type'] ?? '') === 'Cardio' ? 'selected' : '' ?>>Cardio</option>
                <option value="Strength" <?= ($equip['type'] ?? '') === 'Strength' ? 'selected' : '' ?>>Strength</option>
                <option value="Flexibility" <?= ($equip['type'] ?? '') === 'Flexibility' ? 'selected' : '' ?>>Flexibility</option>
                <option value="Free weights" <?= ($equip['type'] ?? '') === 'Free weights' ? 'selected' : '' ?>>Free weights</option>
            </select>
        </div>
        
        <div class="form-group-full">
            <label class="form-label">Status</label>
            <select name="status" class="form-input" required>
                <option value="Available" <?= $equip['availability_status'] === 'Available' ? 'selected' : '' ?>>Available</option>
                <option value="In Maintenance" <?= $equip['availability_status'] === 'In Maintenance' ? 'selected' : '' ?>>In Maintenance</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
    </form>
</main>
<?php
}

function drawEquipmentList($equipments, $user_role, $csrf, $params) {
?>
<main class="container container-short">
    
    <?php if (isset($params['error'])): ?>
        <div class="alert alert-error">❌ <?= htmlspecialchars($params['error']) ?></div>
    <?php endif; ?>

    <?php if (isset($params['success'])): ?>
        <div class="alert alert-success">🟢 <?= htmlspecialchars($params['success']) ?></div>
    <?php endif; ?>

    <header class="page-title">
        <div class="page-title-top">
            <div>
                <h1>Equipment</h1>
                <p>Browse available gym equipment by category</p>
            </div>
            <?php if ($user_role === 'Admin'): ?>
                <a href="create_equipment.php" class="btn btn-primary">+ Add equipment</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="filters-wrap">
        <div class="filter-tags">
            <span class="filter-label">Filter:</span> 
            <ul class="filter-list"> 
                <li><button type="button" class="btn filter-btn active" data-filter="all" aria-label="Filter by all types">All types</button></li> 
                <li><button type="button" class="btn filter-btn" data-filter="Cardio" aria-label="Filter by Cardio">Cardio</button></li>
                <li><button type="button" class="btn filter-btn" data-filter="Strength" aria-label="Filter by Strength">Strength</button></li>
                <li><button type="button" class="btn filter-btn" data-filter="Flexibility" aria-label="Filter by Flexibility">Flexibility</button></li>
                <li><button type="button" class="btn filter-btn" data-filter="Free weights" aria-label="Filter by Free weights">Free weights</button></li>
            </ul>
        </div>
        <input type="text" id="search-equipment" class="select-input" placeholder="🔍 Search equipment..." aria-label="Search equipment">    </div>

    <ul class="equipment-grid">
        <?php foreach ($equipments as $item): ?>
            <?php 
                $status = strtolower(trim($item['availability_status'] ?? ''));
                $dot_color = 'var(--text-secondary)'; 
                if ($status === 'available') $dot_color = 'var(--success)';
                if ($status === 'in maintenance' || $status === 'maintenance') $dot_color = 'var(--danger)';
                
                $cat_name = $item['type'] ?? 'Cardio';
                $category_badge = 'badge-hiit'; 
                if ($cat_name === 'Cardio') $category_badge = 'badge-cycling';
                if ($cat_name === 'Flexibility') $category_badge = 'badge-yoga';
            ?>
            <li class="card equipment-item" data-category="<?= htmlspecialchars($cat_name) ?>">                      
                <div class="equipment-image">
                    <?php if (!empty($item['image'])): ?>
                        <img src="../uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    <?php else: ?>
                        <span class="equipment-placeholder"><?= ($cat_name === 'Cardio') ? '🏃' : '🏋️' ?></span>
                    <?php endif; ?>
                </div>

                <div class="equipment-body">
                    <h2 class="equipment-name"><?= htmlspecialchars($item['name']) ?></h2>
                    <p class="equipment-qty">Qty: <?= (int)($item['quantity'] ?? 1) ?></p>
                    
                    <div class="equipment-meta">
                        <div><span class="badge <?= $category_badge ?>"><?= htmlspecialchars($cat_name) ?></span></div>
                        
                        <div class="equipment-status-row">
                            <span class="equipment-status">
                                <span class="status-dot" style="background-color: <?= $dot_color ?>;"></span> <?= htmlspecialchars($item['availability_status'] ?? 'Available') ?>
                            </span>
                        </div>

                        <?php if ($user_role === 'Admin'): ?>
                            <div class="equipment-admin-actions">
                                
                                <a href="edit_equipment.php?id=<?= $item['id'] ?>" class="btn btn-edit-xs">Edit</a>
                                
                                <form action="../actions/action_delete_equipment.php" method="POST" class="form-flush">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>"> 
                                    <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                    <button type="submit" class="btn btn-delete-xs">Remove</button>
                                </form>

                                <?php $reservations = $item['reservations'] ?? []; ?>
                                <button type="button" class="btn toggle-roster-btn">
                                    📋 View Reservations (<?= count($reservations) ?>)
                                </button>
                            </div>

                            <div class="roster-list">
                                <h3 class="roster-title">Reserved by:</h3>
                                <?php if (empty($reservations)): ?>
                                    <p class="roster-empty">No reservations yet.</p>
                                <?php else: ?>
                                    <ul>
                                        <?php foreach ($reservations as $res): ?>
                                            <li class="roster-item">
                                                <span>👤 <?= htmlspecialchars($res['name']) ?></span>
                                                <span class="roster-username"><?= htmlspecialchars($res['reservation_date']) ?> (<?= htmlspecialchars($res['start_time']) ?> - <?= htmlspecialchars($res['end_time']) ?>)</span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($user_role === 'Member'): ?>
                            <div class="action-buttons-wrap">
                                <?php if (!empty($item['is_reserved_by_me'])): ?>
                                    <form action="../actions/action_cancel_reservation.php" method="POST" class="ajax-equip-form reserve-form">
                                        <input type="hidden" name="equipment_id" value="<?= $item['id'] ?>">
                                        <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                        <button type="submit" class="btn btn-danger action-btn">Cancel Booking</button>
                                    </form>
                                <?php else: ?>
                                    <form action="../actions/action_reserve_equipment.php" method="POST" class="ajax-equip-form reserve-form">
                                        <input type="hidden" name="equipment_id" value="<?= $item['id'] ?>">
                                        <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                        <div class="reserve-row">
                                            <select name="date" class="select-input reserve-select" required>
                                                <option value="<?= date('Y-m-d') ?>">Today</option>
                                                <option value="<?= date('Y-m-d', strtotime('+1 day')) ?>">Tomorrow</option>
                                            </select>
                                            <input type="time" name="start_time" class="select-input" required>
                                            <input type="time" name="end_time" class="select-input" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary action-btn" <?= $status !== 'available' ? 'disabled' : '' ?>>📅 Book</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
</main>

<script src="../javascript/equipment.js" defer></script>
<?php
}
?>