<?php
require_once '../config/koneksi.php';

if (isset($_GET['id'])) {
    $dosen_id = escape($_GET['id']);

    // Ambil user_id sebelum menghapus data dosen
    $get_user = mysqli_query($conn, "SELECT user_id FROM dosen WHERE dosen_id = '$dosen_id'");
    $row = mysqli_fetch_assoc($get_user);
    $user_id = $row['user_id'];

    // Hapus data dosen
    $delete_dosen = mysqli_query($conn, "DELETE FROM dosen WHERE dosen_id = '$dosen_id'");

    if ($delete_dosen) {
        // Hapus akun user terkait
        mysqli_query($conn, "DELETE FROM users WHERE user_id = '$user_id'");

        echo "<script>
            alert('Data dosen berhasil dihapus!');
            window.location.href = '../kelolaDosen.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaDosen.php';
        </script>";
    }
}
?>