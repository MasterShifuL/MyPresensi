<?php
require_once '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = escape($_GET['id']);

    $delete = mysqli_query($conn, "DELETE FROM jadwal WHERE jadwal_id = '$id'");

    if ($delete) {
        echo "<script>
            alert('Jadwal berhasil dihapus!');
            window.location.href = '../kelolaKelas.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus: " . mysqli_error($conn) . "');
            window.location.href = '../kelolaKelas.php';
        </script>";
    }
}
?>