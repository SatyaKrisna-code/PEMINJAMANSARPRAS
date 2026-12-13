<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_sarpras";

// 1. Koneksi dan Buat Database jika belum ada
$koneksi = mysqli_connect($host, $user, $pass);
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS $db");
mysqli_select_db($koneksi, $db);

// 2. Buat Ulang Tabel Users
mysqli_query($koneksi, "DROP TABLE IF EXISTS users");
$buat_tabel = mysqli_query($koneksi, "
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') NOT NULL DEFAULT 'siswa',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

if (!$buat_tabel) {
    die("Gagal membuat tabel: " . mysqli_error($koneksi));
}

// 3. Generate Hash Resmi untuk Password 'password123'
$password_aman = password_hash('password123', PASSWORD_DEFAULT);

// 4. Masukkan Akun Demo
$sql_insert = "INSERT INTO users (username, password, nama_lengkap, role) VALUES 
('admin_demo', '$password_aman', 'Petugas Sarpras Utama', 'admin'),
('guru_demo', '$password_aman', 'Bpk. Budi Santoso, S.Kom', 'guru'),
('siswa_demo', '$password_aman', 'Krisna Putra Satyarama', 'siswa')";

if (mysqli_query($koneksi, $sql_insert)) {
    echo "<div style='font-family: sans-serif; text-align: center; margin-top: 50px;'>";
    echo "<h2 style='color: #16a34a;'>Setup Database & Akun Berhasil!</h2>";
    echo "<p>Semua akun demo telah dibuat dengan password: <b>password123</b></p>";
    echo "<br><a href='index.php' style='background: #6366f1; color: white; padding: 10px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;'>Buka Halaman Login</a>";
    echo "</div>";
} else {
    echo "Gagal memasukkan data: " . mysqli_error($koneksi);
}
?>