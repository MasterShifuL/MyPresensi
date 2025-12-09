<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode_kelas = escape($_POST['kode_kelas']);
    $nama_kelas = escape($_POST['nama_kelas']);
    $prodi = escape($_POST['prodi']);
    $angkatan = escape($_POST['angkatan']);

    // Cek apakah kode kelas sudah ada
    $check = mysqli_query($conn, "SELECT * FROM kelas WHERE kode_kelas = '$kode_kelas'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>
            alert('Kode Kelas sudah terdaftar!');
            window.location.href = '../kelolaKelas.php';
        </script>";
        exit;
    }

    // Insert ke tabel kelas
    // Jumlah mahasiswa default 0, nanti bisa diupdate otomatis jika ada relasi
    $query = "INSERT INTO kelas (kode_kelas, nama_kelas, program_studi, angkatan, jumlah_mahasiswa) 
              VALUES ('$kode_kelas', '$nama_kelas', '$prodi', '$angkatan', 0)";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('Data kelas berhasil ditambahkan!');
            window.location.href = '../kelolaKelas.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menambahkan data kelas: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaKelas.php';
        </script>";
    }
}
?>