<?php
session_start();
if (isset($_SESSION['status_login']) && $_SESSION['status_login'] === true) {
    header("location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM Peminjaman Sarpras & Lab</title>
    <link href="index.css" rel="stylesheet">
</head>
<body>

<div class="login-card">
    <div class="brand-header">
        <h1>SIM Sarpras & Lab</h1>
        <p>Silakan masuk menggunakan akun terdaftar</p>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
        <?php if($_GET['pesan'] == "gagal"): ?>
            <div class="alert-box">Username atau Password salah!</div>
        <?php elseif($_GET['pesan'] == "belum_login"): ?>
            <div class="alert-box">Akses ditolak, silakan login terlebih dahulu.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="proseslogin.php" method="POST">
        <div class="input-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username..." required autocomplete="off">
        </div>
        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password..." required>
        </div>
        <button type="submit" class="btn-submit">Masuk ke Sistem</button>
    </form>

    <div class="demo-credentials">
        <b>Akun Uji Coba (Password: password123)</b>
        <div class="demo-badges">
            <span class="badge">admin: admin_demo</span>
            <span class="badge">guru: guru_demo</span>
            <span class="badge">siswa: siswa_demo</span>
        </div>
    </div>
</div>

</body>
</html>