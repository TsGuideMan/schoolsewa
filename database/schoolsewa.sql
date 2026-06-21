-- SchoolSewa - Multi-School Management System
-- ECD-12, Multi-Year, Multi-School
-- XAMPP MySQL 3306

CREATE DATABASE IF NOT EXISTS schoolsewa DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE schoolsewa;

-- ============================================================
-- CORE TABLES
-- ============================================================

-- Schools
CREATE TABLE schools (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    address VARCHAR(255),
    phone VARCHAR(50),
    email VARCHAR(100),
    website VARCHAR(100),
    logo VARCHAR(255),
    established_year VARCHAR(20),
    principal_name VARCHAR(100),
    about_school TEXT,
    vision TEXT,
    mission TEXT,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Academic Years
CREATE TABLE academic_years (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    year_name VARCHAR(50) NOT NULL,
    start_date DATE,
    end_date DATE,
    is_current TINYINT DEFAULT 0,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT DEFAULT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('superadmin', 'admin', 'teacher', 'student', 'parent') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(50),
    photo VARCHAR(255),
    status TINYINT DEFAULT 1,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Classes (ECD, 1-12)
CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    grade_level INT DEFAULT 0,
    description TEXT,
    status TINYINT DEFAULT 1,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sections
CREATE TABLE sections (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    class_id INT NOT NULL,
    academic_year_id INT NOT NULL,
    name VARCHAR(50) NOT NULL,
    teacher_id INT DEFAULT NULL,
    status TINYINT DEFAULT 1,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- PEOPLE TABLES
-- ============================================================

-- Students
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    user_id INT DEFAULT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    dob DATE,
    gender ENUM('male', 'female', 'other') DEFAULT 'male',
    blood_group VARCHAR(10),
    religion VARCHAR(50),
    caste VARCHAR(50),
    nationality VARCHAR(50) DEFAULT 'Nepali',
    mother_tongue VARCHAR(50),
    address VARCHAR(255),
    city VARCHAR(100),
    district VARCHAR(100),
    province VARCHAR(50),
    phone VARCHAR(50),
    email VARCHAR(100),
    photo VARCHAR(255),
    guardian_name VARCHAR(100),
    guardian_relation VARCHAR(50),
    guardian_phone VARCHAR(50),
    guardian_occupation VARCHAR(100),
    reg_no VARCHAR(50) UNIQUE NOT NULL,
    admission_date DATE,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Student Enrollments (Multi-Year key)
CREATE TABLE enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    class_id INT NOT NULL,
    section_id INT DEFAULT NULL,
    academic_year_id INT NOT NULL,
    roll_no VARCHAR(20),
    status ENUM('active', 'promoted', 'graduated', 'transferred', 'dropped') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE SET NULL,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Teachers
CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    user_id INT DEFAULT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    dob DATE,
    gender ENUM('male', 'female', 'other') DEFAULT 'male',
    qualification VARCHAR(255),
    specialization VARCHAR(255),
    phone VARCHAR(50),
    email VARCHAR(100),
    address VARCHAR(255),
    photo VARCHAR(255),
    join_date DATE,
    salary DECIMAL(10,2) DEFAULT 0,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Teacher Assignments
CREATE TABLE teacher_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    class_id INT NOT NULL,
    section_id INT DEFAULT NULL,
    subject_id INT DEFAULT NULL,
    academic_year_id INT NOT NULL,
    is_class_teacher TINYINT DEFAULT 0,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE SET NULL,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- ACADEMIC TABLES
-- ============================================================

-- Subjects
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    class_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(50),
    full_mark DECIMAL(5,1) DEFAULT 100,
    pass_mark DECIMAL(5,1) DEFAULT 40,
    credit_hour DECIMAL(3,1) DEFAULT 0,
    is_optional TINYINT DEFAULT 0,
    status TINYINT DEFAULT 1,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Exam Types
CREATE TABLE exam_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    weightage DECIMAL(5,2) DEFAULT 0,
    status TINYINT DEFAULT 1,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Exams
CREATE TABLE exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    class_id INT NOT NULL,
    academic_year_id INT NOT NULL,
    exam_type_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    start_date DATE,
    end_date DATE,
    status ENUM('pending', 'ongoing', 'completed') DEFAULT 'pending',
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_type_id) REFERENCES exam_types(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Exam Results
CREATE TABLE exam_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT NOT NULL,
    enrollment_id INT NOT NULL,
    subject_id INT NOT NULL,
    marks_obtained DECIMAL(5,1) DEFAULT 0,
    grade VARCHAR(5),
    remark TEXT,
    entered_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (entered_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attendance
CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'leave') DEFAULT 'present',
    remark VARCHAR(255),
    marked_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (marked_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- FINANCE TABLES
-- ============================================================

-- Fee Categories
CREATE TABLE fee_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    is_optional TINYINT DEFAULT 0,
    status TINYINT DEFAULT 1,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Fee Structure
CREATE TABLE fee_structures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    class_id INT NOT NULL,
    academic_year_id INT NOT NULL,
    fee_category_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    frequency ENUM('monthly', 'yearly', 'one_time') DEFAULT 'monthly',
    status TINYINT DEFAULT 1,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
    FOREIGN KEY (academic_year_id) REFERENCES academic_years(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_category_id) REFERENCES fee_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Payments
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    fee_category_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount DECIMAL(10,2) DEFAULT 0,
    fine DECIMAL(10,2) DEFAULT 0,
    paid_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    payment_date DATE NOT NULL,
    payment_method ENUM('cash', 'bank', 'online') DEFAULT 'cash',
    receipt_no VARCHAR(50) UNIQUE NOT NULL,
    remark TEXT,
    collected_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    FOREIGN KEY (fee_category_id) REFERENCES fee_categories(id) ON DELETE CASCADE,
    FOREIGN KEY (collected_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- CONTENT TABLES
-- ============================================================

-- Notices
CREATE TABLE notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    file VARCHAR(255),
    is_public TINYINT DEFAULT 1,
    publish_date DATE,
    expire_date DATE,
    created_by INT,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Events
CREATE TABLE events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE,
    venue VARCHAR(255),
    type ENUM('academic', 'sports', 'cultural', 'meeting', 'holiday', 'other') DEFAULT 'other',
    is_public TINYINT DEFAULT 1,
    created_by INT,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Gallery
CREATE TABLE gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    caption VARCHAR(255),
    album VARCHAR(100),
    uploaded_by INT,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contacts
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT DEFAULT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(50),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read TINYINT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- INDEXES
-- ============================================================
CREATE INDEX idx_enrollments_student ON enrollments(student_id);
CREATE INDEX idx_enrollments_academic ON enrollments(academic_year_id);
CREATE INDEX idx_enrollments_class ON enrollments(class_id);
CREATE INDEX idx_attendance_date ON attendance(date);
CREATE INDEX idx_attendance_enrollment ON attendance(enrollment_id);
CREATE INDEX idx_payments_enrollment ON payments(enrollment_id);
CREATE INDEX idx_payments_date ON payments(payment_date);
CREATE INDEX idx_results_exam ON exam_results(exam_id);
CREATE INDEX idx_results_enrollment ON exam_results(enrollment_id);
CREATE INDEX idx_notices_school ON notices(school_id);
CREATE INDEX idx_notices_publish ON notices(publish_date);
CREATE INDEX idx_events_date ON events(event_date);

-- ============================================================
-- DEFAULT DATA
-- ============================================================

-- Default Super Admin (password: admin123)
INSERT INTO schools (id, name, address, phone, email) VALUES
(1, 'Demo School', 'Kathmandu, Nepal', '01-4XXXXX', 'demo@school.edu.np');

INSERT INTO users (school_id, username, password, role, full_name, email, phone) VALUES
(NULL, 'superadmin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin', 'Super Admin', 'super@schoolsewa.edu.np', '9800000000'),
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'School Admin', 'admin@demo.edu.np', '9800000001');

-- Default Academic Years
INSERT INTO academic_years (school_id, year_name, start_date, end_date, is_current) VALUES
(1, '2081/2082', '2024-04-13', '2025-04-12', 1),
(1, '2082/2083', '2025-04-13', '2026-04-12', 0);

-- Default Classes (ECD + 1-12)
INSERT INTO classes (school_id, name, grade_level, description) VALUES
(1, 'ECD', 0, 'Early Childhood Development'),
(1, '1', 1, 'Grade 1'),
(1, '2', 2, 'Grade 2'),
(1, '3', 3, 'Grade 3'),
(1, '4', 4, 'Grade 4'),
(1, '5', 5, 'Grade 5'),
(1, '6', 6, 'Grade 6'),
(1, '7', 7, 'Grade 7'),
(1, '8', 8, 'Grade 8'),
(1, '9', 9, 'Grade 9'),
(1, '10', 10, 'Grade 10'),
(1, '11', 11, 'Grade 11'),
(1, '12', 12, 'Grade 12');

-- Default Exam Types
INSERT INTO exam_types (school_id, name, description, weightage) VALUES
(1, 'First Terminal', 'First Terminal Examination', 25.00),
(1, 'Second Terminal', 'Second Terminal Examination', 25.00),
(1, 'Pre-Board', 'Pre-Board Examination', 20.00),
(1, 'Board Exam', 'Final Board Examination', 30.00);

-- Default Fee Categories
INSERT INTO fee_categories (school_id, name, description, is_optional) VALUES
(1, 'Tuition Fee', 'Monthly tuition fee', 0),
(1, 'Exam Fee', 'Examination fee', 0),
(1, 'Sports Fee', 'Sports and extracurricular', 0),
(1, 'Library Fee', 'Library and resources', 0);
