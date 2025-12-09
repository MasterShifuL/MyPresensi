<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = escape($_POST['id']);
    $nidn = escape($_POST['nidn']);
    $nama = escape($_POST['nama']);
    $gelar_depan = escape($_POST['gelar_depan']);
    $gelar_belakang = escape($_POST['gelar_belakang']);
    $email = escape($_POST['email']);
    $telepon = escape($_POST['telepon']);
    $prodi = escape($_POST['prodi']);
    $pendidikan = escape($_POST['pendidikan']);
    $jabatan = escape($_POST['jabatan']);
    $status = escape($_POST['status']);
    $alamat = escape($_POST['alamat']);

    $query = "UPDATE dosen SET 
              nidn = '$nidn',
              nama_lengkap = '$nama',
              gelar_depan = '$gelar_depan',
              gelar_belakang = '$gelar_belakang',
              email = '$email',
              no_telepon = '$telepon',
              program_studi = '$prodi',
              pendidikan_terakhir = '$pendidikan',
              jabatan_fungsional = '$jabatan',
              status = '$status',
              alamat = '$alamat'
              WHERE dosen_id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Data dosen berhasil diperbarui!');
            window.location.href = '../kelolaDosen.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal memperbarui data: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaDosen.php';
        </script>";
    }
}
?>