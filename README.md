# Gym Management Website

A website for a gym, with different areas for members, trainers and administrators.

Developed as a team project for the Web Languages and Technologies course at FEUP, in 2026.

![Class schedule](docs/schedule.jpg)

## Features

**Members**
- Browse the class schedule and filter it by type, trainer, day or time
- Enrol in classes and cancel, within the capacity limits
- Reserve equipment, with time conflict detection
- Rate and review the classes they attended

**Trainers**
- Manage their public profile
- See their schedule and who is enrolled in their classes

**Administrators**
- Manage users, classes and equipment

There are also membership plans, with simulated billing, and a REST API for live updates.

## Technologies

PHP, SQLite, JavaScript, HTML and CSS, without frameworks.

## Running the website

You need PHP with SQLite support.

    sqlite3 database/gym.db < database/database.sql
    php -S localhost:9000

Then open http://localhost:9000

The database is created with fictional demo data:

| Role | Username | Password |
| --- | --- | --- |
| Administrator | admin | admin1234 |
| Member | member | member1234 |
| Trainer | trainer | trainer1234 |
