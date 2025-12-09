<?php
require_once 'config/koneksi.php';

$tables = [];
$result = mysqli_query($conn, "SHOW TABLES");
while ($row = mysqli_fetch_row($result)) {
    $tables[] = $row[0];
}

foreach ($tables as $table) {
    echo "TABLE: $table\n";
    $columns = mysqli_query($conn, "DESCRIBE $table");
    while ($col = mysqli_fetch_assoc($columns)) {
        echo "  - " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
    echo "\n";
}
?>