<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = escape($_POST['nim']);
    $nama = escape($_POST['nama']);
    $email = escape($_POST['email']);
    $telepon = escape($_POST['telepon']);
    $prodi = escape($_POST['prodi']);
    $kelas = escape($_POST['kelas']);
    $angkatan = escape($_POST['angkatan']);
    $status = escape($_POST['status']);
    $alamat = escape($_POST['alamat']);

    // Data Akun
    $username = escape($_POST['username']);
    $password = md5(escape($_POST['password']));

    // 1. Cek apakah username atau NIM sudah ada
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>
            alert('Username sudah digunakan!');
            window.location.href = '../kelolaMahasiswa.php';
        </script>";
        exit;
    }

    $check_nim = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim = '$nim'");
    if (mysqli_num_rows($check_nim) > 0) {
        echo "<script>
            alert('NIM sudah terdaftar!');
            window.location.href = '../kelolaMahasiswa.php';
        </script>";
        exit;
    }

    // 2. Insert ke tabel users
    $query_user = "INSERT INTO users (username, password, role, status) VALUES ('$username', '$password', 'mahasiswa', 'Aktif')";
    if (mysqli_query($conn, $query_user)) {
        $user_id = mysqli_insert_id($conn);

        // 3. Insert ke tabel mahasiswa
        $query_mhs = "INSERT INTO mahasiswa (user_id, nim, nama_lengkap, email, no_telepon, program_studi, kelas, angkatan, alamat, status) 
                      VALUES ('$user_id', '$nim', '$nama', '$email', '$telepon', '$prodi', '$kelas', '$angkatan', '$alamat', '$status')";

        if (mysqli_query($conn, $query_mhs)) {
            echo "<script>
                alert('Data mahasiswa berhasil ditambahkan!');
                window.location.href = '../kelolaMahasiswa.php';
            </script>";
        } else {
            // Rollback user jika gagal insert mahasiswa
            mysqli_query($conn, "DELETE FROM users WHERE user_id = '$user_id'");
            echo "<script>
                alert('Gagal menambahkan data mahasiswa: " . mysqli_error($conn) . "');
                window.location.href = '../kelolaMahasiswa.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Gagal membuat akun user: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaMahasiswa.php';
        </script>";
    }
}
?>