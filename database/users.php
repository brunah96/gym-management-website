
<?php

function getUserById(PDO $db, int $id) {
    $stmt = $db->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getUserByUsername(PDO $db, string $username) {
    $stmt = $db->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    return $stmt->fetch();
}

function updateUserBasic(PDO $db, int $id, string $name, string $username) {
    $stmt = $db->prepare('UPDATE users SET name = ?, username = ? WHERE id = ?');
    $stmt->execute([$name, $username, $id]);
}

function updateUserPassword(PDO $db, int $id, string $password) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
    $stmt->execute([$hash, $id]);
}

function updateUserPhoto(PDO $db, int $id, string $filename) {
    $stmt = $db->prepare('UPDATE users SET profile_photo = ? WHERE id = ?');
    $stmt->execute([$filename, $id]);
}


function createUser($db, $name, $username, $password, $role) {

    if (!preg_match('/^[a-zA-ZÀ-ÿ\s]{2,100}$/', $name)) {
        return ['error' => 'Invalid name'];
    }

    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        return ['error' => 'Invalid username'];
    }

    if (!preg_match('/^(?=.*[A-Za-z])(?=.*\d).{8,50}$/', $password)) {
        return ['error' => 'Password must have 8+ chars, 1 letter and 1 number'];
    }

    if ($name === '' || strlen($name) > 100) {
        return ['error' => 'Invalid name'];
    }

    if ($username === '' || strlen($username) > 100) {
        return ['error' => 'Invalid username'];
    }

    if ($password === '' || strlen($password) > 50) {
        return ['error' => 'Invalid password'];
    }

    if (!in_array($role, ['Member', 'Trainer', 'Admin'])) {
        return ['error' => 'Invalid role'];
    }

    $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->fetch()) {
        return ['error' => 'Username already taken'];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $db->beginTransaction();

        $stmt = $db->prepare("
            INSERT INTO users (name, username, password_hash, role)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$name, $username, $hash, $role]);

        $user_id = $db->lastInsertId();

        if ($role === 'Member') {
            $stmtMember = $db->prepare("
                INSERT INTO members (user_id, membership_plan)
                VALUES (?, 'Basic')
            ");
            $stmtMember->execute([$user_id]);
        }

        if ($role === 'Trainer') {
            $stmtTrainer = $db->prepare("
                INSERT INTO trainers (user_id, bio, specializations)
                VALUES (?, 'Waiting for bio...', 'General')
            ");
            $stmtTrainer->execute([$user_id]);
        }

        $db->commit();
        return ['success' => true, 'user_id' => $user_id];

    } catch (Exception $e) {
        $db->rollBack();
        return ['error' => 'Registration failed'];
    }
}


function getUserRole(PDO $db, int $user_id) {
    $stmt = $db->prepare('SELECT role FROM users WHERE id = ?');
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn();
}

function getMembershipPlan(PDO $db, int $user_id) {
    $stmt = $db->prepare('SELECT membership_plan FROM members WHERE user_id = ?');
    $stmt->execute([$user_id]);
    $row = $stmt->fetch();
    return $row['membership_plan'] ?? 'Basic';
}

function getAllUsersWithMembership(PDO $db) {
    $stmt = $db->prepare('
        SELECT u.id, u.name, u.username, u.role, u.is_active, m.membership_plan 
        FROM users u 
        LEFT JOIN members m ON u.id = m.user_id 
        ORDER BY u.role, u.name
    ');
    $stmt->execute();
    return $stmt->fetchAll();
}

function updateMembershipPlan(PDO $db, int $user_id, string $plan) {
    $stmt = $db->prepare('UPDATE members SET membership_plan = ? WHERE user_id = ?');
    $stmt->execute([$plan, $user_id]);
}

function getHeaderUserInfo(PDO $db, int $user_id) {
    $stmt = $db->prepare("
        SELECT 
            u.name,
            u.username,
            u.profile_photo,
            u.role,
            m.membership_plan
        FROM users u
        LEFT JOIN members m ON u.id = m.user_id
        WHERE u.id = ?
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}


?>