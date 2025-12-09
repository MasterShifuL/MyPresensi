<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = escape($_POST['id']);
    $nim = escape($_POST['nim']);
    $nama = escape($_POST['nama']);
    $email = escape($_POST['email']);
    $telepon = escape($_POST['telepon']);
    $prodi = escape($_POST['prodi']);
    $kelas = escape($_POST['kelas']);
    $angkatan = escape($_POST['angkatan']);
    $status = escape($_POST['status']);
    $alamat = escape($_POST['alamat']);

    $query = "UPDATE mahasiswa SET 
              nim = '$nim',
              nama_lengkap = '$nama',
              email = '$email',
              no_telepon = '$telepon',
              program_studi = '$prodi',
              kelas = '$kelas',
              angkatan = '$angkatan',
              status = '$status',
              alamat = '$alamat'
              WHERE mahasiswa_id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Data mahasiswa berhasil diperbarui!');
            window.location.href = '../kelolaMahasiswa.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal memperbarui data: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaMahasiswa.php';
        </script>";
    }
}
?>