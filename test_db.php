<?php
// test-db.php - Test koneksi database
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Test Koneksi Database</h1>";

// Konfigurasi
$host = 'localhost';
$dbname = 'cultural_day';
$username = 'root';
$password = '';  // Kosong untuk XAMPP default

try {
    // Coba koneksi
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p style='color:green; font-size:20px;'>✅ <strong>KONEKSI BERHASIL!</strong></p>";
    echo "<p>Host: $host</p>";
    echo "<p>Database: $dbname</p>";
    echo "<p>Username: $username</p>";
    
    // Test query
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<h3>Tabel yang ada di database:</h3>";
    if(count($tables) > 0) {
        echo "<ul>";
        foreach($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
    } else {
        echo "<p style='color:orange;'>⚠️ Database masih kosong. Silakan import database.sql</p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color:red; font-size:18px;'>❌ <strong>KONEKSI GAGAL!</strong></p>";
    echo "<p style='color:red;'>Error: " . $e->getMessage() . "</p>";
    
    echo "<h3>Troubleshooting:</h3>";
    echo "<ol>";
    echo "<li>Pastikan MySQL di XAMPP sudah Start (hijau)</li>";
    echo "<li>Pastikan database 'cultural_day' sudah dibuat</li>";
    echo "<li>Cek username = 'root' dan password = '' (kosong)</li>";
    echo "<li>Coba buka: <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>";
    echo "</ol>";
}
?>