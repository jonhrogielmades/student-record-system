-- Create Database
CREATE DATABASE IF NOT EXISTS school_db;
USE school_db;

-- Create Users Table for Login
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create Students Table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Sample Data
INSERT INTO users (username, password, email) VALUES 
('admin', SHA2('password123', 256), 'admin@school.com');

INSERT INTO students (name, email, course) VALUES 
('Jony Smith', 'jonyos0@gmail.com', 'Computer Science'),
('Janen Canzer', 'boansean@gmail.com', 'Enrollogy'),
('Mark Gelte', 'novamask@gmail.com', 'Computer Science'),
('Karlen Kiron', 'entibilian@gmail.com', 'Enrollogy'),
('John Death', 'boatist@gmail.com', 'Computer Science');
