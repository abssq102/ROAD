-- قاعدة بيانات منصة ROAD
-- Database Schema for ROAD Platform

-- قاعدة بيانات منصة ROAD
-- Database Schema for ROAD Platform

-- إنشاء قاعدة البيانات

-- جدول المستخدمين
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) UNIQUE NOT NULL,
    role ENUM('citizen', 'contractor', 'admin') NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    company VARCHAR(100) DEFAULT NULL,
    license VARCHAR(50) DEFAULT NULL,
    points INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_user_id (user_id),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول البلاغات
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_id VARCHAR(50) UNIQUE NOT NULL,
    citizen_id VARCHAR(50) NOT NULL,
    citizen_name VARCHAR(100) NOT NULL,
    citizen_phone VARCHAR(20) NOT NULL,
    description TEXT NOT NULL,
    location VARCHAR(200) NOT NULL,
    coordinates VARCHAR(50) DEFAULT NULL,
    image TEXT DEFAULT NULL,
    status ENUM('pending', 'in-progress', 'completed') DEFAULT 'pending',
    contractor_id VARCHAR(50) DEFAULT NULL,
    contractor_name VARCHAR(100) DEFAULT NULL,
    before_image TEXT DEFAULT NULL,
    after_image TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    accepted_at TIMESTAMP NULL DEFAULT NULL,
    completed_at TIMESTAMP NULL DEFAULT NULL,
    INDEX idx_report_id (report_id),
    INDEX idx_citizen_id (citizen_id),
    INDEX idx_contractor_id (contractor_id),
    INDEX idx_status (status),
    FOREIGN KEY (citizen_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول الشكاوى
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    complaint_id VARCHAR(50) UNIQUE NOT NULL,
    report_id VARCHAR(50) NOT NULL,
    citizen_id VARCHAR(50) NOT NULL,
    citizen_name VARCHAR(100) NOT NULL,
    complaint_text TEXT NOT NULL,
    status ENUM('pending', 'resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL DEFAULT NULL,
    INDEX idx_complaint_id (complaint_id),
    INDEX idx_report_id (report_id),
    INDEX idx_citizen_id (citizen_id),
    INDEX idx_status (status),
    FOREIGN KEY (report_id) REFERENCES reports(report_id) ON DELETE CASCADE,
    FOREIGN KEY (citizen_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- جدول إخفاء البلاغات (للمستخدمين)
CREATE TABLE IF NOT EXISTS hidden_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    report_id VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_hide (user_id, report_id),
    INDEX idx_user_id (user_id),
    INDEX idx_report_id (report_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (report_id) REFERENCES reports(report_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إدراج حسابات تجريبية
INSERT INTO users (user_id, role, fullname, phone, email, password, company, license, points) VALUES
('user_citizen_demo', 'citizen', 'أحمد المواطن', '0501234567', 'citizen@road.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, NULL, 25),
('user_contractor_demo', 'contractor', 'محمد المقاول', '0507654321', 'contractor@road.sa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'شركة الطرق المتطورة', 'LIC-2024-001', 150),
('user_admin_demo', 'admin', 'مدير النظام', '0500000000', 'admin@road.sa', '$2y$10$EfcY.T8pKQMJHvLvbx8fCOKNDoz/Q0bVGHd8NG8ksGhI8NMR5xmwG', NULL, NULL, 0);

-- إدراج بلاغات تجريبية
INSERT INTO reports (report_id, citizen_id, citizen_name, citizen_phone, description, location, coordinates, status) VALUES
('report_demo_1', 'user_citizen_demo', 'أحمد المواطن', '0501234567', 'حفرة كبيرة في الشارع الرئيسي تسبب خطورة على السيارات', 'الباحة - حي النزهة', '20.0129, 41.4677', 'pending'),
('report_demo_2', 'user_citizen_demo', 'أحمد المواطن', '0501234567', 'تشققات في الأسفلت بحاجة للإصلاح', 'الباحة - شارع الملك فهد', '20.0148, 41.4685', 'pending');

-- ملاحظة: كلمات المرور المشفرة هي:
-- citizen@road.sa = 123456
-- contractor@road.sa = 123456
-- admin@road.sa = admin123
