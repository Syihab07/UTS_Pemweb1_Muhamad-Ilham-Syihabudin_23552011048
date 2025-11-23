<?php
/**
 * database.php - File konfigurasi koneksi database
 * Menggunakan PDO untuk koneksi yang lebih aman
 */

// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_NAME', 'cultural_day');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Fungsi untuk membuat koneksi database menggunakan PDO
 * @return PDO object
 */
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
        
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        die("Koneksi database gagal. Silakan hubungi administrator.");
    }
}

/**
 * Fungsi untuk test koneksi database
 * @return boolean
 */
function testDBConnection() {
    try {
        $pdo = getDBConnection();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// ========== CONTOH PENGGUNAAN ==========

/**
 * Contoh fungsi untuk insert data registrasi
 */
function insertRegistration($data) {
    try {
        $pdo = getDBConnection();
        
        $sql = "INSERT INTO registrations (fullname, nim, email, phone, jurusan, semester, category) 
                VALUES (:fullname, :nim, :email, :phone, :jurusan, :semester, :category)";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            ':fullname' => $data['fullname'],
            ':nim'      => $data['nim'],
            ':email'    => $data['email'],
            ':phone'    => $data['phone'],
            ':jurusan'  => $data['jurusan'],
            ':semester' => $data['semester'],
            ':category' => $data['category']
        ]);
        
        return $pdo->lastInsertId();
        
    } catch (PDOException $e) {
        error_log("Registration Insert Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Contoh fungsi untuk insert pesan kontak
 */
function insertContact($data) {
    try {
        $pdo = getDBConnection();
        
        $sql = "INSERT INTO contacts (name, email, phone, subject, message) 
                VALUES (:name, :email, :phone, :subject, :message)";
        
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            ':name'    => $data['name'],
            ':email'   => $data['email'],
            ':phone'   => $data['phone'],
            ':subject' => $data['subject'],
            ':message' => $data['message']
        ]);
        
        return true;
        
    } catch (PDOException $e) {
        error_log("Contact Insert Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Contoh fungsi untuk mendapatkan semua program berdasarkan kategori
 */
function getProgramsByCategory($category = null) {
    try {
        $pdo = getDBConnection();
        
        if ($category) {
            $sql = "SELECT * FROM programs WHERE category = :category ORDER BY time_start";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':category' => $category]);
        } else {
            $sql = "SELECT * FROM programs ORDER BY time_start";
            $stmt = $pdo->query($sql);
        }
        
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get Programs Error: " . $e->getMessage());
        return [];
    }
}

/**
 * Contoh fungsi untuk mendapatkan galeri berdasarkan tahun
 */
function getGalleryByYear($year = null) {
    try {
        $pdo = getDBConnection();
        
        if ($year) {
            $sql = "SELECT * FROM gallery WHERE year = :year ORDER BY uploaded_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':year' => $year]);
        } else {
            $sql = "SELECT * FROM gallery ORDER BY year DESC, uploaded_at DESC";
            $stmt = $pdo->query($sql);
        }
        
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get Gallery Error: " . $e->getMessage());
        return [];
    }
}

/**
 * Contoh fungsi untuk cek apakah NIM sudah terdaftar
 */
function isNIMRegistered($nim) {
    try {
        $pdo = getDBConnection();
        
        $sql = "SELECT COUNT(*) FROM registrations WHERE nim = :nim";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':nim' => $nim]);
        
        return $stmt->fetchColumn() > 0;
        
    } catch (PDOException $e) {
        error_log("Check NIM Error: " . $e->getMessage());
        return false;
    }
}

/**
 * Contoh fungsi untuk mendapatkan statistik pendaftaran
 */
function getRegistrationStats() {
    try {
        $pdo = getDBConnection();
        
        $sql = "SELECT 
                    jurusan,
                    category,
                    COUNT(*) as total
                FROM registrations
                WHERE status != 'cancelled'
                GROUP BY jurusan, category
                ORDER BY jurusan, category";
        
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
        
    } catch (PDOException $e) {
        error_log("Get Stats Error: " . $e->getMessage());
        return [];
    }
}

// ========== SECURITY HELPER FUNCTIONS ==========

/**
 * Fungsi untuk sanitasi input
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Fungsi untuk validasi email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Fungsi untuk hash password (jika diperlukan login)
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Fungsi untuk verify password
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>