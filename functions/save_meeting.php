<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: ../Login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jadwal_id = $_POST['jadwal_id'];
    $pertemuan_ke = $_POST['pertemuan_ke'];
    $topik = $_POST['topik'];
    $tanggal = $_POST['tanggal'];
    $waktu_mulai = $_POST['waktu_mulai']; // Format HH:mm
    $waktu_selesai = $_POST['waktu_selesai']; // Format HH:mm
    $deskripsi = $_POST['deskripsi'];
    $kode_presensi = $_POST['kode_presensi'];

    // Basic Validation
    if (empty($jadwal_id) || empty($pertemuan_ke) || empty($topik) || empty($tanggal)) {
        echo "<script>alert('Mohon lengkapi data wajib (Pertemuan ke, Topik, Tanggal).'); window.history.back();</script>";
        exit;
    }

    // Append Seconds to time if needed, assuming input is HH:mm
    if (strlen($waktu_mulai) == 5)
        $waktu_mulai .= ":00";
    if (strlen($waktu_selesai) == 5)
        $waktu_selesai .= ":00";

    $status = 'Belum Dimulai';

    $query = "INSERT INTO pertemuan (jadwal_id, pertemuan_ke, topik, tanggal, waktu_mulai, waktu_selesai, deskripsi, kode_presensi, status)
              VALUES ('$jadwal_id', '$pertemuan_ke', '$topik', '$tanggal', '$waktu_mulai', '$waktu_selesai', '$deskripsi', '$kode_presensi', '$status')";

    if (mysqli_query($conn, $query)) {
        header("Location: ../Pertemuan.php?jadwal_id=$jadwal_id");
    } else {
        echo "Error: " . mysqli_query($conn);
    }
} else {
    header('Location: ../berandaDosen.php');
}
?>