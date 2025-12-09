<?php
require_once 'config/koneksi.php';
$table = 'jadwal';
echo "TABLE: $table\n";
$columns = mysqli_query($conn, "DESCRIBE $table");
while ($col = mysqli_fetch_assoc($columns)) {
    echo "  - " . $col['Field'] . " (" . $col['Type'] . ")\n";
}
?>