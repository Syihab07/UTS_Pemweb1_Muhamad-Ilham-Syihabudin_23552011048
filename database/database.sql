-- database.sql
-- Script SQL untuk membuat database dan tabel-tabel yang diperlukan
-- Database untuk Student Cultural Day

-- Membuat database
CREATE DATABASE IF NOT EXISTS cultural_day CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cultural_day;

-- ========== TABEL REGISTRATIONS ==========
-- Tabel untuk menyimpan data pendaftaran peserta
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    nim VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    semester VARCHAR(5) NOT NULL,
    category VARCHAR(50) NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    INDEX idx_nim (nim),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========== TABEL CONTACTS ==========
-- Tabel untuk menyimpan pesan dari form kontak
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========== TABEL PROGRAMS ==========
-- Tabel untuk menyimpan data program acara
CREATE TABLE IF NOT EXISTS programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category ENUM('music', 'dance', 'theater', 'art') NOT NULL,
    description TEXT,
    time_start TIME NOT NULL,
    time_end TIME NOT NULL,
    location VARCHAR(100) NOT NULL,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========== TABEL GALLERY ==========
-- Tabel untuk menyimpan data galeri foto
CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    year YEAR NOT NULL,
    description TEXT,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_year (year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========== TABEL USERS (OPSIONAL) ==========
-- Tabel untuk admin dashboard (jika diperlukan)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========== INSERT DATA SAMPLE ==========

-- Sample data untuk programs
INSERT INTO programs (title, category, description, time_start, time_end, location, image_url) VALUES
('Orkestra Angklung', 'music', 'Penampilan orkestra angklung dengan alunan musik tradisional Sunda yang memukau.', '09:00:00', '10:00:00', 'Panggung Utama', 'program-angklung.jpg'),
('Gamelan Jawa', 'music', 'Pertunjukan gamelan Jawa dengan iringan tembang klasik yang syahdu.', '10:00:00', '11:00:00', 'Panggung Utama', 'program-gamelan.jpg'),
('Tari Saman', 'dance', 'Tari tradisional Aceh dengan gerakan kompak yang energik dan memukau.', '13:00:00', '13:30:00', 'Panggung Utama', 'program-saman.jpg'),
('Tari Pendet', 'dance', 'Tari penyambutan khas Bali dengan gerakan lemah gemulai yang anggun.', '13:30:00', '14:00:00', 'Panggung Utama', 'program-pendet.jpg'),
('Wayang Kulit', 'theater', 'Pertunjukan wayang kulit dengan lakon Mahabharata yang legendaris.', '15:00:00', '16:00:00', 'Hall A', 'program-wayang.jpg'),
('Workshop Batik', 'art', 'Belajar membuat batik dengan teknik canting dan cap bersama seniman.', '13:00:00', '15:00:00', 'Ruang Workshop', 'program-batik.jpg');

-- Sample data untuk gallery
INSERT INTO gallery (title, image_url, year, description) VALUES
('Tari Saman 2024', 'gallery-saman-2024.jpg', 2024, 'Penampilan Tari Saman yang memukau di Cultural Day 2024'),
('Angklung Orchestra 2024', 'gallery-angklung-2024.jpg', 2024, 'Orkestra angklung dengan 50 pemain'),
('Gamelan Performance 2023', 'gallery-gamelan-2023.jpg', 2023, 'Gamelan Jawa dengan iringan tembang'),
('Batik Workshop 2023', 'gallery-batik-2023.jpg', 2023, 'Workshop membuat batik tulis'),
('Tari Jaipong 2022', 'gallery-jaipong-2022.jpg', 2022, 'Tari pergaulan Sunda yang energik'),
('Opening Ceremony 2022', 'gallery-opening-2022.jpg', 2022, 'Pembukaan Cultural Day 2022');

-- Sample admin user (password: admin123 - di-hash dengan password_hash PHP)
-- Password harus di-hash menggunakan password_hash() di PHP, ini hanya contoh
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@culturalday.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ========== VIEWS (OPSIONAL) ==========

-- View untuk statistik pendaftaran per jurusan
CREATE OR REPLACE VIEW registration_stats AS
SELECT 
    jurusan,
    category,
    COUNT(*) as total_peserta,
    DATE(registered_at) as tanggal
FROM registrations
GROUP BY jurusan, category, DATE(registered_at);

-- View untuk pesan kontak yang belum dibaca
CREATE OR REPLACE VIEW unread_messages AS
SELECT 
    id,
    name,
    email,
    subject,
    created_at
FROM contacts
WHERE status = 'unread'
ORDER BY created_at DESC;

-- ========== STORED PROCEDURES (OPSIONAL) ==========

-- Procedure untuk konfirmasi pendaftaran
DELIMITER //
CREATE PROCEDURE confirm_registration(IN registration_id INT)
BEGIN
    UPDATE registrations 
    SET status = 'confirmed'
    WHERE id = registration_id;
END //
DELIMITER ;

-- Procedure untuk menghitung total peserta
DELIMITER //
CREATE PROCEDURE get_total_participants(OUT total INT)
BEGIN
    SELECT COUNT(*) INTO total
    FROM registrations
    WHERE status = 'confirmed';
END //
DELIMITER ;

-- ========== TRIGGERS (OPSIONAL) ==========

-- Trigger untuk logging setelah insert registration
CREATE TABLE IF NOT EXISTS registration_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_id INT,
    action VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DELIMITER //
CREATE TRIGGER after_registration_insert
AFTER INSERT ON registrations
FOR EACH ROW
BEGIN
    INSERT INTO registration_logs (registration_id, action)
    VALUES (NEW.id, 'New Registration');
END //
DELIMITER ;

-- ========== INDEXES UNTUK PERFORMA ==========
-- Index sudah dibuat di atas, tapi ini contoh tambahan jika diperlukan

-- Composite index untuk pencarian lebih cepat
CREATE INDEX idx_registration_search ON registrations(nim, email, status);
CREATE INDEX idx_contact_search ON contacts(email, status, created_at);