<?php
require_once 'config/koneksi.php';

$query = "SELECT * FROM kelas";
$result = mysqli_query($conn, $query);

echo "Available Classes:\n";
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['kelas_id'] . " | Kode: " . $row['kode_kelas'] . " | Nama: " . $row['nama_kelas'] . "\n";
}
?>