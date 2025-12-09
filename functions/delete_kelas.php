<?php
require_once '../config/koneksi.php';

if (isset($_GET['id'])) {
    $kelas_id = escape($_GET['id']);

    // Hapus data kelas
    $delete = mysqli_query($conn, "DELETE FROM kelas WHERE kelas_id = '$kelas_id'");

    if ($delete) {
        echo "<script>
            alert('Data kelas berhasil dihapus!');
            window.location.href = '../kelolaKelas.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus data: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaKelas.php';
        </script>";
    }
}
?>