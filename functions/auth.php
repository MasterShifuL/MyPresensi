<?php
require_once __DIR__ . '/../config/koneksi.php';

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi Login
function login($username, $password)
{
    global $conn;

    $username = escape($username);
    $password = MD5($password); // Sesuaikan dengan enkripsi di database

    $query = "SELECT u.*, 
              CASE 
                  WHEN u.role = 'mahasiswa' THEN m.nama_lengkap
                  WHEN u.role = 'dosen' THEN d.nama_lengkap
                  ELSE 'Administrator'
              END as nama,
              CASE 
                  WHEN u.role = 'mahasiswa' THEN m.mahasiswa_id
                  WHEN u.role = 'dosen' THEN d.dosen_id
                  ELSE NULL
              END as id_user
              FROM users u
              LEFT JOIN mahasiswa m ON u.user_id = m.user_id
              LEFT JOIN dosen d ON u.user_id = d.user_id
              WHERE u.username = '$username' AND u.password = '$password'";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Simpan data ke session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['login'] = true;

        return [
            'status' => true,
            'role' => $user['role']
        ];
    }

    return [
        'status' => false,
        'message' => 'Username atau password salah!'
    ];
}

// Fungsi Logout
function logout()
{
    session_start();
    session_unset();
    session_destroy();
    header("Location: Login.php");
    exit;
}

// Fungsi Cek Login
function isLoggedIn()
{
    return isset($_SESSION['login']) && $_SESSION['login'] === true;
}

// Fungsi Cek Role
function checkRole($allowedRoles)
{
    if (!isLoggedIn()) {
        header("Location: Login.php");
        exit;
    }

    if (!in_array($_SESSION['role'], $allowedRoles)) {
        header("Location: Login.php");
        exit;
    }
}
?>