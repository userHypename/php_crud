-- Run this SQL in phpMyAdmin or MySQL CLI to set up the database

CREATE DATABASE IF NOT EXISTS student_db;

USE student_db;

CREATE TABLE IF NOT EXISTS students (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(100)  NOT NULL,
    course     VARCHAR(50)   NOT NULL,
    year_level TINYINT       NOT NULL,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- Optional: Insert sample data to test
INSERT INTO students (name, email, course, year_level) VALUES
('Juan Dela Cruz',   'juan@email.com',   'BSIT',  2),
('Maria Santos',     'maria@email.com',  'BSCS',  3),
('Pedro Reyes',      'pedro@email.com',  'BSIS',  1);
