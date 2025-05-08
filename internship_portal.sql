-- internship_portal.sql

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS internship_portal;
USE internship_portal;

-- Optional: Drop existing tables (useful for a fresh import during development)
DROP TABLE IF EXISTS applications;
DROP TABLE IF EXISTS internships;
DROP TABLE IF EXISTS users;

-- Users table (for students, companies, and admin)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'company', 'admin') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Internships table (updated with additional fields)
CREATE TABLE IF NOT EXISTS internships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(255) NOT NULL,
    stipend VARCHAR(100) DEFAULT NULL,
    duration VARCHAR(100) NOT NULL,
    requirements TEXT DEFAULT NULL,
    company_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Applications table
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    internship_id INT NOT NULL,
    student_id INT NOT NULL,
    cv VARCHAR(255) NOT NULL,
    status ENUM('pending', 'accept', 'reject') DEFAULT 'pending',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (internship_id) REFERENCES internships(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin user (Email: admin@portal.com, Password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@portal.com', '$2y$10$9kaEJPNnIt5W7wD2kUwtbeZ5sZPO85XzR6gL8sgZ/JjJqlV.5ThkK', 'admin');

ALTER TABLE users 
  ADD COLUMN dob DATE,
  ADD COLUMN address VARCHAR(255),
  ADD COLUMN area_of_interest VARCHAR(255),
  ADD COLUMN phone VARCHAR(20);

ALTER TABLE users 
  ADD COLUMN gender ENUM('male', 'female', 'other') AFTER dob;

-- Create a table to store contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE users 
  ADD COLUMN description TEXT,
  ADD COLUMN website VARCHAR(255);

ALTER TABLE internships 
  ADD COLUMN expiry_date DATE AFTER requirements;

ALTER TABLE internships ADD COLUMN qualifications VARCHAR(255);

ALTER TABLE internships ADD COLUMN mode_of_internship VARCHAR(50);

ALTER TABLE internships ADD COLUMN available_vacancies INT;

CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_role ENUM('student','company','admin') NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE notifications ADD COLUMN receiver_id INT DEFAULT NULL;

CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_id INT NOT NULL,
    reported_id INT NOT NULL,
    reported_role ENUM('student','company') NOT NULL,
    reason VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending','reviewed','resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE users ADD COLUMN is_active TINYINT(1) DEFAULT 1;
