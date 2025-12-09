<?php
require_once 'config/koneksi.php';

$tables = ['dosen', 'mata_kuliah', 'pertemuan', 'presensi', 'mahasiswa'];

foreach ($tables as $table) {
    echo "TABLE: $table\n";
    $result = mysqli_query($conn, "DESCRIBE $table");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "  - {$row['Field']} ({$row['Type']})\n";
        }
    } else {
        echo "  Error: " . mysqli_error($conn) . "\n";
    }
    echo "\n";
}
?>