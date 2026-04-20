-- Archival and Retrieval System Database Schema
-- Location: Kogi State Polytechnic Lokoja Case Study

CREATE DATABASE IF NOT EXISTS ksp_archive;
USE ksp_archive;

-- 1. Schools Table
CREATE TABLE IF NOT EXISTS schools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Departments Table
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    name VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
);

-- 3. Users Table (Admins and Students)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    department_id INT DEFAULT NULL,
    is_approved BOOLEAN DEFAULT FALSE, -- Important for registration flow
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- 4. Projects Table
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    abstract TEXT NOT NULL,
    year YEAR NOT NULL,
    supervisor_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    views INT DEFAULT 0,
    downloads INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SEED DATA: Initial Schools
INSERT INTO schools (name) VALUES 
('School of Art and Design'),
('School of Applied Sciences'),
('School of Management Studies'),
('School of Preliminary Studies');

-- SEED DATA: Admin (Password: admin123)
-- Note: In production, this should be set via more secure means.
INSERT INTO users (full_name, username, email, password, role, is_approved) 
VALUES ('System Administrator', 'admin', 'admin@ksp.edu.ng', '$2y$10$wS2NqEpxLgVfksr4hB08yeL.G.r1Yy2h0GxF50p72fTdfF4yZ46Hq', 'admin', TRUE);

-- SEED DATA: Example Departments for Applied Sciences
SET @applied_science_id = (SELECT id FROM schools WHERE name = 'School of Applied Sciences');
INSERT INTO departments (school_id, name) VALUES 
(@applied_science_id, 'Computer Science'),
(@applied_science_id, 'Statistics'),
(@applied_science_id, 'Science Laboratory Technology');
