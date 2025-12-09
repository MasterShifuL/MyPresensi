<?php
require_once 'config/koneksi.php';

echo "DOSEN:\n";
$d = mysqli_query($conn, "SELECT dosen_id, nama_lengkap FROM dosen");
$dosens = [];
while ($row = mysqli_fetch_assoc($d)) {
    echo $row['dosen_id'] . ": " . $row['nama_lengkap'] . "\n";
    $dosens[] = $row;
}

echo "\nMATA KULIAH:\n";
$mk = mysqli_query($conn, "SELECT matkul_id, nama_matkul FROM mata_kuliah");
$matkuls = [];
while ($row = mysqli_fetch_assoc($mk)) {
    echo $row['matkul_id'] . ": " . $row['nama_matkul'] . "\n";
    $matkuls[] = $row;
}

echo "\nJADWAL CURRENT:\n";
$j = mysqli_query($conn, "SELECT jadwal_id, dosen_id, matkul_id FROM jadwal");
while ($row = mysqli_fetch_assoc($j)) {
    echo "Jadwal " . $row['jadwal_id'] . ": Dosen " . $row['dosen_id'] . " -> Matkul " . $row['matkul_id'] . "\n";
}
?>