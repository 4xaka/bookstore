-- Database setup for Internship Portfolio
-- Run this SQL in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS internship_db;
USE internship_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    profile_pic VARCHAR(255) DEFAULT 'assets/uploads/default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create default admin account
-- Email: admin@example.com
-- Password: admin123
-- IMPORTANT: Change this password after first login!
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@example.com', '$2y$10$zX5qF8mVPxqYkR7.T8LJNuGvL6HsQ5pF5j3D4KxR8mV3gH7qL9YZK', 'admin');

-- Alternative admin with simple password for testing
-- Email: test@admin.com  
-- Password: password
INSERT INTO users (name, email, password, role) VALUES 
('Test Admin', 'test@admin.com', '$2y$10$E4qL9mN8pR5tA1bC6dF3gH7jK9lM0nO2pQ4rS6tU8vW0xY2zA4bC6', 'admin');

-- Contact messages table (optional)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add indexes for performance
CREATE INDEX idx_email ON users(email);
CREATE INDEX idx_role ON users(role);
