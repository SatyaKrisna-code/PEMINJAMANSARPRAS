<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = trim($_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    
    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        if (password_verify($password, $data['password'])) {
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
            $_SESSION['role'] = $data['role'];
            $_SESSION['status_login'] = true;

            header("location: dashboard.php");
            exit;
        } else {
            header("location: index.php?pesan=gagal");
            exit;
        }
    } else {
        header("location: index.php?pesan=gagal");
        exit;
    }
} else {
    header("location: index.php");
    exit;
}
?>