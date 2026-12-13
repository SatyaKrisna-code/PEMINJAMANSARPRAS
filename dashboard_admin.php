<?php
include 'session_guard.php';
include 'koneksi.php';

if ($_SESSION['role'] !== 'admin') {
    header("location: dashboard.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$nama    = $_SESSION['nama_lengkap'];
$role    = $_SESSION['role'];
$menu    = isset($_GET['menu']) ? $_GET['menu'] : 'dashboard';

$edit_pengajuan = null;

// 1. SARPRAS SETUJU -> Masukkan ke tabel barang
if (isset($_GET['setuju_sarpras'])) {
    $id = (int)$_GET['setuju_sarpras'];
    $q = mysqli_query($koneksi, "SELECT * FROM pengajuan_barang WHERE id=$id AND status_guru='disetujui'");
    if ($q && mysqli_num_rows($q) > 0) {
        $item = mysqli_fetch_assoc($q);
        $nb   = mysqli_real_escape_string($koneksi, $item['nama_barang']);
        $jml  = (int)$item['jumlah'];
        $knd  = mysqli_real_escape_string($koneksi, $item['kondisi']);

        $cek_barang = mysqli_query($koneksi, "SELECT * FROM barang WHERE nama_barang='$nb' AND kondisi='$knd' LIMIT 1");
        if ($cek_barang && mysqli_num_rows($cek_barang) > 0) {
            $row_b = mysqli_fetch_assoc($cek_barang);
            $total_jml = (int)$row_b['jumlah'] + $jml;
            mysqli_query($koneksi, "UPDATE barang SET jumlah=$total_jml WHERE id=" . (int)$row_b['id']);
        } else {
            mysqli_query($koneksi, "INSERT INTO barang (nama_barang, jumlah, kondisi) VALUES ('$nb', $jml, '$knd')");
        }

        mysqli_query($koneksi, "UPDATE pengajuan_barang SET status_sarpras='disetujui' WHERE id=$id");
    }
    header("location: dashboard_admin.php?menu=pengajuan");
    exit;
}

// 2. SARPRAS TOLAK
if (isset($_GET['tolak_sarpras'])) {
    $id = (int)$_GET['tolak_sarpras'];
    mysqli_query($koneksi, "UPDATE pengajuan_barang SET status_sarpras='ditolak' WHERE id=$id AND status_guru='disetujui'");
    header("location: dashboard_admin.php?menu=pengajuan");
    exit;
}

// 3. AMBIL DATA PENGAJUAN UNTUK DI-EDIT SARPRAS
if (isset($_GET['edit_pengajuan'])) {
    $id = (int)$_GET['edit_pengajuan'];
    $res = mysqli_query($koneksi, "SELECT * FROM pengajuan_barang WHERE id=$id AND status_guru='disetujui'");
    if ($res && mysqli_num_rows($res) > 0) {
        $edit_pengajuan = mysqli_fetch_assoc($res);
    }
}

// 4. UPDATE DATA PENGAJUAN OLEH SARPRAS
if (isset($_POST['update_pengajuan'])) {
    $id          = (int)$_POST['id'];
    $nama_barang = mysqli_real_escape_string($koneksi, $_POST['nama_barang']);
    $jumlah      = (int)$_POST['jumlah'];
    $kondisi     = mysqli_real_escape_string($koneksi, $_POST['kondisi']);

    mysqli_query($koneksi, "UPDATE pengajuan_barang SET nama_barang='$nama_barang', jumlah=$jumlah, kondisi='$kondisi' WHERE id=$id AND status_guru='disetujui'");
    header("location: dashboard_admin.php?menu=pengajuan");
    exit;
}

// 5. HAPUS DATA PENGAJUAN OLEH SARPRAS
if (isset($_GET['hapus_pengajuan'])) {
    $id = (int)$_GET['hapus_pengajuan'];
    mysqli_query($koneksi, "DELETE FROM pengajuan_barang WHERE id=$id");
    header("location: dashboard_admin.php?menu=pengajuan");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sarpras - SIM Sarpras & Lab</title>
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
                <a href="dashboard_admin.php?menu=dashboard" class="nav-link <?php echo ($menu == 'dashboard') ? 'active' : ''; ?>">
                    <span class="nav-icon">&#8862;</span>
                    <span>dashboard</span>
                </a>
                <a href="dashboard_admin.php?menu=pengajuan" class="nav-link <?php echo ($menu == 'pengajuan' || $edit_pengajuan) ? 'active' : ''; ?>">
                    <span class="nav-icon">&#9776;</span>
                    <span>pengajuan masuk</span>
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
                <span class="role-badge role-admin"><?php echo htmlspecialchars($role); ?></span>
            </div>
        </div>

        <div class="card">
            <h2>Dashboard Utama</h2>
            <p>Anda berhasil login sebagai <b><?php echo htmlspecialchars($role); ?></b>.</p>
            <div class="box-role admin-box">
                <h3>Panel Sarpras (Administrator)</h3>
                <p>Periksa pengajuan barang dari Guru dan Siswa yang telah disetujui guru, lalu berikan persetujuan atau kelola datanya.</p>
            </div>
        </div>

        <div class="card">
            <h2>Daftar Pengajuan Barang (Masuk ke Sarpras)</h2>

            <?php if ($edit_pengajuan) : ?>
                <form action="" method="POST" class="form-inline form-edit">
                    <input type="hidden" name="id" value="<?php echo $edit_pengajuan['id']; ?>">
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" value="<?php echo htmlspecialchars($edit_pengajuan['nama_barang']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah" value="<?php echo $edit_pengajuan['jumlah']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Kondisi</label>
                        <select name="kondisi">
                            <option value="Baik" <?php if($edit_pengajuan['kondisi']=='Baik') echo 'selected'; ?>>Baik</option>
                            <option value="Rusak Ringan" <?php if($edit_pengajuan['kondisi']=='Rusak Ringan') echo 'selected'; ?>>Rusak Ringan</option>
                            <option value="Rusak Berat" <?php if($edit_pengajuan['kondisi']=='Rusak Berat') echo 'selected'; ?>>Rusak Berat</option>
                        </select>
                    </div>
                    <button type="submit" name="update_pengajuan" class="btn btn-success">Simpan</button>
                    <a href="dashboard_admin.php?menu=pengajuan" class="btn btn-cancel">Batal</a>
                </form>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Barang</th>
                        <th width="12%">Jumlah</th>
                        <th width="15%">Kondisi</th>
                        <th width="13%">Pengaju</th>
                        <th width="22%">Persetujuan</th>
                        <th width="18%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql_pengajuan = "SELECT p.*, u.nama_lengkap 
                                      FROM pengajuan_barang p 
                                      JOIN users u ON p.user_id = u.id 
                                      WHERE p.status_guru = 'disetujui' 
                                      ORDER BY p.id DESC";
                    $res_pengajuan = mysqli_query($koneksi, $sql_pengajuan);

                    if ($res_pengajuan && mysqli_num_rows($res_pengajuan) > 0) {
                        while ($row = mysqli_fetch_assoc($res_pengajuan)) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_barang']) . "</td>";
                            echo "<td>" . (int)$row['jumlah'] . "</td>";
                            echo "<td>" . htmlspecialchars($row['kondisi']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nama_lengkap']) . " (" . htmlspecialchars($row['role_pengaju']) . ")</td>";

                            echo "<td>";
                            if ($row['status_sarpras'] == 'menunggu') {
                                echo "<a href='dashboard_admin.php?menu=pengajuan&setuju_sarpras=" . $row['id'] . "' class='btn-warning' style='background:#198754; color:#fff;'>Setuju</a> ";
                                echo "<a href='dashboard_admin.php?menu=pengajuan&tolak_sarpras=" . $row['id'] . "' class='btn-danger'>Tolak</a>";
                            } elseif ($row['status_sarpras'] == 'disetujui') {
                                echo "<span class='role-badge role-admin'>Disetujui</span>";
                            } else {
                                echo "<span class='role-badge' style='background:#fee2e2; color:#991b1b;'>Ditolak</span>";
                            }
                            echo "</td>";

                            echo "<td>";
                            echo "<a href='dashboard_admin.php?menu=pengajuan&edit_pengajuan=" . $row['id'] . "' class='btn-warning'>Edit</a> ";
                            echo "<a href='dashboard_admin.php?menu=pengajuan&hapus_pengajuan=" . $row['id'] . "' class='btn-danger' onclick='return confirm(\"Yakin ingin menghapus data pengajuan ini?\")'>Hapus</a>";
                            echo "</td>";

                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='empty-row'>Belum ada pengajuan yang masuk ke Sarpras.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>