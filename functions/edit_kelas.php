<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = escape($_POST['id']);
    $kode_kelas = escape($_POST['kode_kelas']);
    $nama_kelas = escape($_POST['nama_kelas']);
    $prodi = escape($_POST['prodi']);
    $angkatan = escape($_POST['angkatan']);

    $query = "UPDATE kelas SET 
              kode_kelas = '$kode_kelas',
              nama_kelas = '$nama_kelas',
              program_studi = '$prodi',
              angkatan = '$angkatan'
              WHERE kelas_id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Data kelas berhasil diperbarui!');
            window.location.href = '../kelolaKelas.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal memperbarui data: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaKelas.php';
        </script>";
    }
}
?>