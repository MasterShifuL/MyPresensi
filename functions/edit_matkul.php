<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = escape($_POST['id']);
    $kode_matkul = escape($_POST['kode_matkul']);
    $nama_matkul = escape($_POST['nama_matkul']);
    $sks = escape($_POST['sks']);
    $semester = escape($_POST['semester']);
    $prodi = escape($_POST['prodi']);
    $deskripsi = escape($_POST['deskripsi']);

    $query = "UPDATE mata_kuliah SET 
              kode_matkul = '$kode_matkul',
              nama_matkul = '$nama_matkul',
              sks = '$sks',
              semester = '$semester',
              program_studi = '$prodi',
              deskripsi = '$deskripsi'
              WHERE matkul_id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Mata Kuliah berhasil diperbarui!');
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