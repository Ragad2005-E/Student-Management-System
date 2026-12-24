CREATE DATABASE IF NOT EXISTS student_management
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_management;

CREATE TABLE students (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(255) NOT NULL UNIQUE,
    major      VARCHAR(100) NOT NULL,
    gpa        DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, major, gpa) VALUES
('Ahmad Hassan',   'ahmad@mail.com',   'Computer Science',       3.85),
('Sara Ali',       'sara@mail.com',    'Information Technology',  3.92),
('Omar Khalid',    'omar@mail.com',    'Computer Science',       3.45),
('Layla Ahmed',   'layla@mail.com',   'Data Science',           3.78),
('Khaled Naser',   'khaled@mail.com',  'Cybersecurity',          3.60),
('Fatima Yousef',  'fatima@mail.com',  'Computer Science',       3.95),
('Mohammed Ali',   'mohammed@mail.com','Information Technology',  3.30),
('Noor Ibrahim',   'noor@mail.com',    'Data Science',           3.70),
('Yasser Mahmoud', 'yasser@mail.com',  'Cybersecurity',          3.55),
('Huda Salem',     'huda@mail.com',    'Computer Science',       3.88),
('Ali Kamal',      'ali@mail.com',     'Information Technology',  3.42),
('Rana Adel',      'rana@mail.com',    'Data Science',           3.65);
