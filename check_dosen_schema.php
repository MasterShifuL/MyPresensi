<?php
require_once 'config/koneksi.php';
function desc($conn, $table)
{
    echo "TABLE: $table\n";
    $r = mysqli_query($conn, "DESCRIBE $table");
    while ($row = mysqli_fetch_array($r)) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
    echo "\n";
}
desc($conn, 'dosen');
desc($conn, 'jadwal');
?>