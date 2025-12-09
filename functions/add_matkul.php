<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_matkul = escape($_POST['kode_matkul']);
    $nama_matkul = escape($_POST['nama_matkul']);
    $sks = escape($_POST['sks']);
    $semester = escape($_POST['semester']);
    $prodi = escape($_POST['prodi']);
    $deskripsi = escape($_POST['deskripsi']);

    // Cek kode matkul
    $check = mysqli_query($conn, "SELECT * FROM mata_kuliah WHERE kode_matkul = '$kode_matkul'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>
            alert('Kode Mata Kuliah sudah terdaftar!');
            window.location.href = '../kelolaKelas.php';
        </script>";
        exit;
    }

    $query = "INSERT INTO mata_kuliah (kode_matkul, nama_matkul, sks, semester, program_studi, deskripsi) 
              VALUES ('$kode_matkul', '$nama_matkul', '$sks', '$semester', '$prodi', '$deskripsi')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Mata Kuliah berhasil ditambahkan!');
            window.location.href = '../kelolaKelas.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menambahkan: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaKelas.php';
        </script>";
    }
}
?>