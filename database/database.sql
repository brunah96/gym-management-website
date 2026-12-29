DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS equipment;
DROP TABLE IF EXISTS equipment_reservations;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS trainers;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS users;


CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100),
    username VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role TEXT NOT NULL CHECK( role IN ('Admin', 'Member', 'Trainer')),
    profile_photo VARCHAR(255),
    is_active INTEGER DEFAULT 1
);

CREATE TABLE IF NOT EXISTS members (
    user_id INTEGER PRIMARY KEY,
    membership_plan VARCHAR(50),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS trainers (
    user_id INTEGER PRIMARY KEY,
    bio TEXT,
    specializations TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS classes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100),
    type VARCHAR(50),
    trainer_id INTEGER,
    capacity INTEGER CHECK (capacity > 0),
    class_date TEXT,
    class_time TEXT,
    location TEXT,
    FOREIGN KEY (trainer_id) REFERENCES trainers(user_id)
);

CREATE TABLE IF NOT EXISTS equipment (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name VARCHAR(100),
    quantity INT CHECK (quantity >= 0),
    availability_status VARCHAR(50),
    image VARCHAR(255),
    type VARCHAR(50) DEFAULT 'Cardio'
);

CREATE TABLE IF NOT EXISTS equipment_reservations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER,
    equipment_id INTEGER,
    reservation_date TEXT NOT NULL,
    start_time TEXT NOT NULL,
    end_time TEXT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (equipment_id) REFERENCES equipment(id)
);
 
CREATE TABLE IF NOT EXISTS bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    member_id INTEGER,
    class_id INTEGER,
    booking_time TEXT DEFAULT (datetime('now')),
    FOREIGN KEY (member_id) REFERENCES members(user_id),
    FOREIGN KEY (class_id) REFERENCES classes(id),
    UNIQUE (member_id, class_id)
);

CREATE TABLE IF NOT EXISTS reviews (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    member_id INTEGER,
    class_id INTEGER,
    rating INTEGER CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    FOREIGN KEY (member_id) REFERENCES members(user_id),
    FOREIGN KEY (class_id) REFERENCES classes(id)
);

-- Demo data (fictional)

INSERT INTO users (id, name, username, password_hash, role) VALUES
    (1, 'Demo Admin', 'admin', '$2y$10$stLclxjI/FIT273BQpZi.ODz7Te.9b1m640.Zgdt6GcL/Gg43VUii', 'Admin'),
    (2, 'Demo Member', 'member', '$2y$10$Jgj.wtPegvRWlgjVM4xCG.D8uX3kEURLqDYJOQtTDcaGxyxHEOkqK', 'Member'),
    (3, 'Demo Trainer', 'trainer', '$2y$10$vi5SWFj4LgWAt/xFqwwi8OuZ5j5ETAmSFhuHREk0AOq8mbwe8Ei1K', 'Trainer'),
    (4, 'Alex Rivers', 'alex', '$2y$10$vi5SWFj4LgWAt/xFqwwi8OuZ5j5ETAmSFhuHREk0AOq8mbwe8Ei1K', 'Trainer');

INSERT INTO members (user_id, membership_plan) VALUES (2, 'Basic');

INSERT INTO trainers (user_id, bio, specializations) VALUES
    (3, 'Ten years teaching group classes.|||Group fitness instructor', 'Yoga, Pilates'),
    (4, 'Helps members build strength safely.|||Personal trainer', 'HIIT, Cycling');

INSERT INTO classes (name, type, trainer_id, capacity, class_date, class_time, location) VALUES
    ('Morning Yoga', 'Yoga', 3, 12, date('now', '+1 day'), '09:00', 'Studio 1'),
    ('Pilates Basics', 'Pilates', 3, 10, date('now', '+2 days'), '18:30', 'Studio 2'),
    ('HIIT Express', 'HIIT', 4, 15, date('now', '+3 days'), '19:00', 'Studio 3'),
    ('Indoor Cycling', 'Cycling', 4, 20, date('now', '+4 days'), '17:30', 'Studio 4');

INSERT INTO equipment (name, quantity, availability_status, type) VALUES
    ('Treadmill', 4, 'Available', 'Cardio'),
    ('Rowing machine', 1, 'Available', 'Cardio'),
    ('Barbell', 3, 'Available', 'Free weights'),
    ('Leg press', 2, 'Available', 'Strength');
