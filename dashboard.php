<?php
include 'session_guard.php';

$role = $_SESSION['role'];

if ($role == 'admin') {
    header("location: dashboard_admin.php");
    exit;
} elseif ($role == 'guru') {
    header("location: dashboard_guru.php");
    exit;
} else {
    header("location: dashboard_siswa.php");
    exit;
}
?>