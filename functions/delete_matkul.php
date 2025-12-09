<?php
require_once '../config/koneksi.php';

if (isset($_GET['id'])) {
    $id = escape($_GET['id']);

    $delete = mysqli_query($conn, "DELETE FROM mata_kuliah WHERE matkul_id = '$id'");

    if ($delete) {
        echo "<script>
            alert('Mata Kuliah berhasil dihapus!');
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