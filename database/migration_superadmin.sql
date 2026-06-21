-- Super Admin Module - Migration
-- Run this after main schoolsewa.sql

-- Packages / Plans
CREATE TABLE IF NOT EXISTS packages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) DEFAULT 0,
    duration_days INT DEFAULT 365,
    max_schools INT DEFAULT 1,
    max_students INT DEFAULT 0,
    max_teachers INT DEFAULT 0,
    features TEXT,
    status TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- School Subscriptions
CREATE TABLE IF NOT EXISTS school_subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    school_id INT NOT NULL,
    package_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    amount DECIMAL(12,2) DEFAULT 0,
    payment_status ENUM('pending','paid','cancelled') DEFAULT 'pending',
    status ENUM('active','expired','cancelled') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    FOREIGN KEY (package_id) REFERENCES packages(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Audit Logs
CREATE TABLE IF NOT EXISTS audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    school_id INT DEFAULT NULL,
    action VARCHAR(255) NOT NULL,
    entity_type VARCHAR(100),
    entity_id INT DEFAULT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- System Settings
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default packages
INSERT INTO packages (name, description, price, duration_days, max_schools, max_students, max_teachers, features) VALUES
('Free', 'Basic school management', 0, 365, 1, 100, 20, '["Student Management","Teacher Management","Attendance","Basic Reports"]'),
('Standard', 'Complete school management', 9999, 365, 1, 500, 50, '["Student Management","Teacher Management","Attendance","Exams","Fees","Library","Reports","SMS Integration"]'),
('Premium', 'All features + multi-branch', 24999, 365, 5, 2000, 200, '["Student Management","Teacher Management","Attendance","Exams","Fees","Library","Transport","Hostel","LMS","Accounting","API Access","Priority Support"]'),
('Enterprise', 'Unlimited everything', 49999, 365, 999, 99999, 9999, '["All Features","Unlimited Schools","Unlimited Users","Dedicated Server","Custom Integration","24/7 Support","SLA Guarantee"]');

-- Insert default system settings
INSERT INTO system_settings (setting_key, setting_value) VALUES
('platform_name', 'SchoolSewa'),
('platform_email', 'info@schoolsewa.com'),
('platform_phone', '01-4XXXXXX'),
('currency', 'NPR'),
('default_language', 'english'),
('maintenance_mode', '0'),
('new_registration', '1'),
('trial_days', '30');
