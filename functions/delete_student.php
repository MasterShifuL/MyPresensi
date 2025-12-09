<?php
require_once '../config/koneksi.php';

if (isset($_GET['id'])) {
    $mahasiswa_id = escape($_GET['id']);

    // Ambil user_id sebelum menghapus data mahasiswa
    $get_user = mysqli_query($conn, "SELECT user_id FROM mahasiswa WHERE mahasiswa_id = '$mahasiswa_id'");
    $row = mysqli_fetch_assoc($get_user);
    $user_id = $row['user_id'];

    // Hapus data mahasiswa
    $delete_mhs = mysqli_query($conn, "DELETE FROM mahasiswa WHERE mahasiswa_id = '$mahasiswa_id'");

    if ($delete_mhs) {
        // Hapus akun user terkait
        mysqli_query($conn, "DELETE FROM users WHERE user_id = '$user_id'");

        echo "<script>
            alert('Data mahasiswa berhasil dihapus!');
            window.location.href = '../kelolaMahasiswa.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaMahasiswa.php';
        </script>";
    }
}
?>