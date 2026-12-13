<?php
include 'session_guard.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'siswa') {
    header("location: dashboard.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$nama    = $_SESSION['nama_lengkap'];
$role    = $_SESSION['role'];
$menu    = isset($_GET['menu']) ? $_GET['menu'] : 'dashboard';

// PROSES SISWA MENGAJUKAN BARANG
if (isset($_POST['ajukan_siswa'])) {
    $nama_barang = mysqli_real_escape_string($koneksi, trim($_POST['nama_barang']));
    $jumlah      = (int)$_POST['jumlah'];
    $kondisi     = mysqli_real_escape_string($koneksi, $_POST['kondisi']);

    if ($nama_barang !== '' && $jumlah > 0) {
        mysqli_query(
            $koneksi,
            "INSERT INTO pengajuan_barang (user_id, role_pengaju, nama_barang, jumlah, kondisi, status_guru, status_sarpras)
             VALUES ($user_id, 'siswa', '$nama_barang', $jumlah, '$kondisi', 'menunggu', 'menunggu_guru')"
        );
    }
    header("location: dashboard_siswa.php?menu=ajukan_siswa");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - SIM Sarpras & Lab</title>
    <link rel="stylesheet" href="ds.css">
</head>
<body>

<div class="layout">
    <aside class="sidebar">
        <div class="brand-box">
            <span class="brand-pill">SIM</span>
            <span>Sarpras &amp; Lab</span>
        </div>

        <nav class="nav-card">
            <div class="nav-list">
                <a href="dashboard_siswa.php?menu=dashboard" class="nav-link <?php echo ($menu == 'dashboard') ? 'active' : ''; ?>">
                    <span class="nav-icon">&#8862;</span>
                    <span>dashboard</span>
                </a>
                <a href="dashboard_siswa.php?menu=ajukan_siswa" class="nav-link <?php echo ($menu == 'ajukan_siswa') ? 'active' : ''; ?>">
                    <span class="nav-icon">+</span>
                    <span>ajukan barang</span>
                </a>
            </div>

            <a href="logout.php" class="logout-link" onclick="return confirm('Yakin ingin logout?')">
                <span class="nav-icon">&#8682;</span>
                <span>logout</span>
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <div class="topbar">
            <h1>SIM Peminjaman Sarpras &amp; Lab Komputer</h1>
            <div class="user-info">
                <span>Selamat datang, <b><?php echo htmlspecialchars($nama); ?></b></span>
                <span class="role-badge role-siswa"><?php echo htmlspecialchars($role); ?></span>
            </div>
        </div>

        <div class="card">
            <h2>Dashboard Utama</h2>
            <p>Anda berhasil login sebagai <b><?php echo htmlspecialchars($role); ?></b>.</p>
            <div class="box-role siswa-box">
                <h3>Panel Siswa</h3>
                <p>Ajukan barang yang Anda butuhkan. Pengajuan akan diverifikasi Guru terlebih dahulu sebelum masuk ke Sarpras.</p>
            </div>
        </div>

        <div class="card">
            <h2>Ajukan Barang (Perlu Persetujuan Guru)</h2>
            <form action="" method="POST" class="form-inline">
                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="nama_barang" required>
                </div>
                <div class="form-group">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah" min="1" required>
                </div>
                <div class="form-group">
                    <label>Kondisi</label>
                    <select name="kondisi">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                </div>
                <button type="submit" name="ajukan_siswa" class="btn btn-primary">+ Ajukan Barang</button>
            </form>

            <h3 style="margin-top:24px; margin-bottom:8px;">Riwayat Pengajuan Saya</h3>
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Barang</th>
                        <th width="12%">Jumlah</th>
                        <th width="15%">Kondisi</th>
                        <th width="18%">Status Guru</th>
                        <th width="20%">Status Sarpras</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q_siswa_hist = mysqli_query($koneksi, "SELECT * FROM pengajuan_barang WHERE user_id=$user_id AND role_pengaju='siswa' ORDER BY id DESC");
                    if ($q_siswa_hist && mysqli_num_rows($q_siswa_hist) > 0) {
                        while ($r = mysqli_fetch_assoc($q_siswa_hist)) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($r['nama_barang']) . "</td>";
                            echo "<td>" . (int)$r['jumlah'] . "</td>";
                            echo "<td>" . htmlspecialchars($r['kondisi']) . "</td>";

                            if ($r['status_guru'] == 'disetujui') {
                                echo "<td><span class='role-badge role-admin'>Disetujui Guru</span></td>";
                            } elseif ($r['status_guru'] == 'ditolak') {
                                echo "<td><span class='role-badge' style='background:#fee2e2; color:#991b1b;'>Ditolak Guru</span></td>";
                            } else {
                                echo "<td><span class='role-badge role-siswa'>Menunggu Guru</span></td>";
                            }

                            if ($r['status_guru'] == 'ditolak') {
                                echo "<td><span class='role-badge' style='background:#e2e8f0; color:#475569;'>Tidak Masuk Sarpras</span></td>";
                            } elseif ($r['status_sarpras'] == 'disetujui') {
                                echo "<td><span class='role-badge role-admin'>Disetujui Sarpras</span></td>";
                            } elseif ($r['status_sarpras'] == 'ditolak') {
                                echo "<td><span class='role-badge' style='background:#fee2e2; color:#991b1b;'>Ditolak Sarpras</span></td>";
                            } elseif ($r['status_sarpras'] == 'menunggu') {
                                echo "<td><span class='role-badge role-guru'>Menunggu Sarpras</span></td>";
                            } else {
                                echo "<td><span class='role-badge' style='background:#e2e8f0; color:#475569;'>Menunggu Guru</span></td>";
                            }

                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='empty-row'>Belum ada pengajuan barang dari Anda.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>