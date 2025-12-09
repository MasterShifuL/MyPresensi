<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    // Data Akun
    $username = escape($_POST['username']);
    $password = md5(escape($_POST['password']));

    // 1. Cek apakah username atau NIDN sudah ada
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>
            alert('Username sudah digunakan!');
            window.location.href = '../kelolaDosen.php';
        </script>";
        exit;
    }

    $check_nidn = mysqli_query($conn, "SELECT * FROM dosen WHERE nidn = '$nidn'");
    if (mysqli_num_rows($check_nidn) > 0) {
        echo "<script>
            alert('NIDN sudah terdaftar!');
            window.location.href = '../kelolaDosen.php';
        </script>";
        exit;
    }

    // 2. Insert ke tabel users
    $query_user = "INSERT INTO users (username, password, role, status) VALUES ('$username', '$password', 'dosen', 'Aktif')";
    if (mysqli_query($conn, $query_user)) {
        $user_id = mysqli_insert_id($conn);

        // 3. Insert ke tabel dosen
        $query_dosen = "INSERT INTO dosen (user_id, nidn, nama_lengkap, gelar_depan, gelar_belakang, email, no_telepon, program_studi, pendidikan_terakhir, jabatan_fungsional, alamat, status) 
                      VALUES ('$user_id', '$nidn', '$nama', '$gelar_depan', '$gelar_belakang', '$email', '$telepon', '$prodi', '$pendidikan', '$jabatan', '$alamat', '$status')";

        if (mysqli_query($conn, $query_dosen)) {
            echo "<script>
                alert('Data dosen berhasil ditambahkan!');
                window.location.href = '../kelolaDosen.php';
            </script>";
        } else {
            // Rollback user jika gagal insert dosen
            mysqli_query($conn, "DELETE FROM users WHERE user_id = '$user_id'");
            echo "<script>
                alert('Gagal menambahkan data dosen: " . mysqli_error($conn) . "');
                window.location.href = '../kelolaDosen.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Gagal membuat akun user: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaDosen.php';
        </script>";
    }
}
?>