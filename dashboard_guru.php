<?php
include 'session_guard.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'guru') {
    header("location: dashboard.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$nama    = $_SESSION['nama_lengkap'];
$role    = $_SESSION['role'];
$menu    = isset($_GET['menu']) ? $_GET['menu'] : 'dashboard';

// 1. GURU MENGAJUKAN BARANG LANGSUNG KE SARPRAS
if (isset($_POST['ajukan_guru'])) {
    $nama_barang = mysqli_real_escape_string($koneksi, trim($_POST['nama_barang']));
    $jumlah      = (int)$_POST['jumlah'];
    $kondisi     = mysqli_real_escape_string($koneksi, $_POST['kondisi']);

    if ($nama_barang !== '' && $jumlah > 0) {
        mysqli_query(
            $koneksi,
            "INSERT INTO pengajuan_barang (user_id, role_pengaju, nama_barang, jumlah, kondisi, status_guru, status_sarpras)
             VALUES ($user_id, 'guru', '$nama_barang', $jumlah, '$kondisi', 'disetujui', 'menunggu')"
        );
    }
    header("location: dashboard_guru.php?menu=ajukan");
    exit;
}

// 2. GURU MENYETUJUI PENGAJUAN SISWA
if (isset($_GET['setuju_siswa'])) {
    $id = (int)$_GET['setuju_siswa'];
    mysqli_query(
        $koneksi,
        "UPDATE pengajuan_barang
         SET status_guru = 'disetujui', status_sarpras = 'menunggu'
         WHERE id = $id AND role_pengaju = 'siswa' AND status_guru = 'menunggu'"
    );
    header("location: dashboard_guru.php?menu=validasi");
    exit;
}

// 3. GURU MENOLAK PENGAJUAN SISWA
if (isset($_GET['tolak_siswa'])) {
    $id = (int)$_GET['tolak_siswa'];
    mysqli_query(
        $koneksi,
        "UPDATE pengajuan_barang
         SET status_guru = 'ditolak', status_sarpras = 'menunggu_guru'
         WHERE id = $id AND role_pengaju = 'siswa' AND status_guru = 'menunggu'"
    );
    header("location: dashboard_guru.php?menu=validasi");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - SIM Sarpras & Lab</title>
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
                <a href="dashboard_guru.php?menu=dashboard" class="nav-link <?php echo ($menu == 'dashboard') ? 'active' : ''; ?>">
                    <span class="nav-icon">&#8862;</span>
                    <span>dashboard</span>
                </a>
                <a href="dashboard_guru.php?menu=ajukan" class="nav-link <?php echo ($menu == 'ajukan') ? 'active' : ''; ?>">
                    <span class="nav-icon">+</span>
                    <span>ajukan barang</span>
                </a>
                <a href="dashboard_guru.php?menu=validasi" class="nav-link <?php echo ($menu == 'validasi') ? 'active' : ''; ?>">
                    <span class="nav-icon">&#10003;</span>
                    <span>validasi siswa</span>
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
                <span class="role-badge role-guru"><?php echo htmlspecialchars($role); ?></span>
            </div>
        </div>

        <div class="card">
            <h2>Dashboard Utama</h2>
            <p>Anda berhasil login sebagai <b><?php echo htmlspecialchars($role); ?></b>.</p>
            <div class="box-role guru-box">
                <h3>Panel Guru</h3>
                <p>Ajukan barang langsung ke Sarpras dan validasi pengajuan barang dari Siswa sebelum diteruskan ke Sarpras.</p>
            </div>
        </div>

        <div class="card">
            <h2>Ajukan Barang ke Sarpras</h2>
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
                <button type="submit" name="ajukan_guru" class="btn btn-primary">+ Ajukan ke Sarpras</button>
            </form>

            <h3 style="margin-top:24px; margin-bottom:8px;">Riwayat Pengajuan Saya</h3>
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Barang</th>
                        <th width="12%">Jumlah</th>
                        <th width="15%">Kondisi</th>
                        <th width="20%">Status Sarpras</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q_guru_hist = mysqli_query($koneksi, "SELECT * FROM pengajuan_barang WHERE user_id=$user_id AND role_pengaju='guru' ORDER BY id DESC");
                    if ($q_guru_hist && mysqli_num_rows($q_guru_hist) > 0) {
                        while ($r = mysqli_fetch_assoc($q_guru_hist)) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($r['nama_barang']) . "</td>";
                            echo "<td>" . (int)$r['jumlah'] . "</td>";
                            echo "<td>" . htmlspecialchars($r['kondisi']) . "</td>";
                            if ($r['status_sarpras'] == 'disetujui') {
                                echo "<td><span class='role-badge role-admin'>Disetujui Sarpras</span></td>";
                            } elseif ($r['status_sarpras'] == 'ditolak') {
                                echo "<td><span class='role-badge' style='background:#fee2e2; color:#991b1b;'>Ditolak Sarpras</span></td>";
                            } else {
                                echo "<td><span class='role-badge role-siswa'>Menunggu Sarpras</span></td>";
                            }
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5' class='empty-row'>Belum ada pengajuan barang dari Anda.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h2>Validasi Pengajuan Barang Siswa</h2>
            <p style="font-size:14px; color:#555; margin-top:0;">Jika disetujui, pengajuan siswa akan langsung diteruskan ke Sarpras. Jika ditolak, tidak akan masuk ke Sarpras.</p>
            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Siswa</th>
                        <th>Nama Barang</th>
                        <th width="12%">Jumlah</th>
                        <th width="15%">Kondisi</th>
                        <th width="20%">Validasi Guru</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $q_siswa = mysqli_query(
                        $koneksi,
                        "SELECT p.*, u.nama_lengkap
                         FROM pengajuan_barang p
                         JOIN users u ON p.user_id = u.id
                         WHERE p.role_pengaju = 'siswa' AND p.status_guru = 'menunggu'
                         ORDER BY p.id DESC"
                    );
                    if ($q_siswa && mysqli_num_rows($q_siswa) > 0) {
                        while ($s = mysqli_fetch_assoc($q_siswa)) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($s['nama_lengkap']) . "</td>";
                            echo "<td>" . htmlspecialchars($s['nama_barang']) . "</td>";
                            echo "<td>" . (int)$s['jumlah'] . "</td>";
                            echo "<td>" . htmlspecialchars($s['kondisi']) . "</td>";
                            echo "<td>
                                    <a href='dashboard_guru.php?menu=validasi&setuju_siswa=" . $s['id'] . "' class='btn-warning' style='background:#198754; color:#fff;'>Setuju</a>
                                    <a href='dashboard_guru.php?menu=validasi&tolak_siswa=" . $s['id'] . "' class='btn-danger'>Tolak</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='empty-row'>Tidak ada pengajuan siswa yang menunggu validasi.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>