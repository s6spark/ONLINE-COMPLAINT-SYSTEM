-- ============================================
-- DATABASE: Online Student Complaint System
-- ============================================

CREATE DATABASE IF NOT EXISTS student_complaint_db;
USE student_complaint_db;

-- ============================================
-- TABLE 1: Students
-- ============================================
CREATE TABLE IF NOT EXISTS students (
    student_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE 2: Admin
-- ============================================
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- TABLE 3: Complaints
-- ============================================
CREATE TABLE IF NOT EXISTS complaints (
    complaint_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending', 'In Progress', 'Solved', 'Rejected') DEFAULT 'Pending',
    admin_remark TEXT,
    file_attachment VARCHAR(255),
    submitted_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

-- ============================================
-- SAMPLE DATA - Admin Account
-- Password: admin123 (hashed)
-- ============================================
INSERT INTO admin (username, email, password) VALUES 
('admin', 'admin@college.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================
-- SAMPLE DATA - Students (for testing)
-- Password for all: student123
-- ============================================
INSERT INTO students (name, department, email, phone, password) VALUES 
('Rajesh Kumar', 'BCA', 'rajesh@student.com', '9876543210', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Priya Sharma', 'B.Com', 'priya@student.com', '9876543211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Arun Prakash', 'BCA', 'arun@student.com', '9876543212', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- ============================================
-- SAMPLE DATA - Complaints (for testing)
-- ============================================
INSERT INTO complaints (student_id, category, subject, description, status) VALUES 
(1, 'Lab', 'Computer not working in Lab 101', 'The computer at desk 5 is not starting. Need urgent replacement.', 'Pending'),
(2, 'Hostel', 'Water supply issue in Girls Hostel', 'No water supply since morning in Block A', 'In Progress'),
(3, 'Bus', 'Bus route change request', 'Please add stop at Gandhi Nagar', 'Pending');

-- ============================================
-- QUERIES TO CHECK DATA
-- ============================================
-- SELECT * FROM students;
-- SELECT * FROM admin;
-- SELECT * FROM complaints;
