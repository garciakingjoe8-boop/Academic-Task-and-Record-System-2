-- ============================================================
-- ATRS v2 – Academic Task & Record System (Upgraded)
-- Run this FULL script in phpMyAdmin SQL tab
-- ============================================================

CREATE DATABASE IF NOT EXISTS atrs_db;
USE atrs_db;

-- ── Users table (Login System) ──────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    user_id   INT AUTO_INCREMENT PRIMARY KEY,
    username  VARCHAR(50)  NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL
);

-- Default login: admin / admin123
INSERT INTO users (username, password)
SELECT 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

-- ── Subjects table ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS subjects (
    subject_id   INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL UNIQUE
);

-- ── Tasks table (upgraded) ───────────────────────────────────
CREATE TABLE IF NOT EXISTS tasks (
    task_id      INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    task_title   VARCHAR(150) NOT NULL,
    description  TEXT,
    deadline     DATE         NOT NULL,
    status       ENUM('Pending','Ongoing','Completed') NOT NULL DEFAULT 'Pending',
    priority     ENUM('High','Medium','Low')           NOT NULL DEFAULT 'Medium',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Records (grades) table ───────────────────────────────────
CREATE TABLE IF NOT EXISTS records (
    record_id    INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL UNIQUE,
    grade        VARCHAR(20)  NOT NULL
);

-- ── Sample subjects ──────────────────────────────────────────
INSERT IGNORE INTO subjects (subject_name) VALUES
('Mathematics'),
('Filipino 101'),
('Computer Science'),
('Physics'),
('English');

-- ── Sample tasks ─────────────────────────────────────────────
INSERT INTO tasks (subject_name, task_title, description, deadline, status, priority) VALUES
('Mathematics',       'Problem Set 3',     'Solve items 1–20 on Chapter 6.',      '2026-04-20', 'Pending',   'High'),
('Filipino 101',      'Talumpati Essay',   'Write a 500-word speech.',             '2026-04-18', 'Ongoing',   'Medium'),
('Computer Science',  'PHP CRUD Project',  'Build a simple task management app.',  '2026-04-25', 'Ongoing',   'High'),
('Physics',           'Lab Report',        'Document the pendulum experiment.',    '2026-04-10', 'Completed', 'Low'),
('English',           'Book Review',       'Review "Noli Me Tangere".',            '2026-04-14', 'Pending',   'Medium');

-- ── Sample grades ────────────────────────────────────────────
INSERT IGNORE INTO records (subject_name, grade) VALUES
('Mathematics',      '1.50'),
('Filipino 101',     '1.25'),
('Computer Science', '1.00');
