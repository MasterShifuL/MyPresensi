<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = escape($_POST['id']);
    $matkul_id = escape($_POST['matkul_id']);
    $dosen_id = escape($_POST['dosen_id']);
    $kelas_id = escape($_POST['kelas_id']);
    $ruangan_id = escape($_POST['ruangan_id']);
    $hari = escape($_POST['hari']);
    $waktu_mulai = escape($_POST['waktu_mulai']);
    $waktu_selesai = escape($_POST['waktu_selesai']);
    $semester = escape($_POST['semester']);
    $tahun_ajaran = escape($_POST['tahun_ajaran']);

    // Validasi waktu
    if (strtotime($waktu_selesai) <= strtotime($waktu_mulai)) {
        echo "<script>
            alert('Waktu selesai harus lebih besar dari waktu mulai!');
            window.location.href = '../kelolaKelas.php';
        </script>";
        exit;
    }

    // Cek bentrok jadwal (ruangan yang sama, hari yang sama, waktu beririsan), KECUALI jadwal ini sendiri
    $check_bentrok = mysqli_query($conn, "SELECT * FROM jadwal 
        WHERE ruangan_id = '$ruangan_id' 
        AND hari = '$hari' 
        AND jadwal_id != '$id'
        AND (
            (waktu_mulai <= '$waktu_mulai' AND waktu_selesai > '$waktu_mulai') OR
            (waktu_mulai < '$waktu_selesai' AND waktu_selesai >= '$waktu_selesai') OR
            (waktu_mulai >= '$waktu_mulai' AND waktu_selesai <= '$waktu_selesai')
        )");

    if (mysqli_num_rows($check_bentrok) > 0) {
        echo "<script>
            alert('Jadwal bentrok dengan kelas lain di ruangan yang sama!');
            window.location.href = '../kelolaKelas.php';
        </script>";
        exit;
    }

    $query = "UPDATE jadwal SET 
              matkul_id = '$matkul_id',
              dosen_id = '$dosen_id',
              kelas_id = '$kelas_id',
              ruangan_id = '$ruangan_id',
              hari = '$hari',
              waktu_mulai = '$waktu_mulai',
              waktu_selesai = '$waktu_selesai',
              semester = '$semester',
              tahun_ajaran = '$tahun_ajaran'
              WHERE jadwal_id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Jadwal berhasil diperbarui!');
            window.location.href = '../kelolaKelas.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal memperbarui: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaKelas.php';
        </script>";
    }
}
?>