<?php
require_once 'config/koneksi.php';

// Plan:
// D1: M1 (J1)
// D2: M3 (J2)
// D3: M5 (J3, J7)
// D4: M4 (J4)
// D5: M7 (J5, J6)

$queries = [
    "UPDATE jadwal SET dosen_id = 4 WHERE jadwal_id = 4", // Assign J4(M4) to D4
    "UPDATE jadwal SET dosen_id = 3 WHERE jadwal_id = 7", // Assign J7(M5) from D4 to D3
    "UPDATE jadwal SET dosen_id = 5 WHERE jadwal_id = 5", // Assign J5(M7) from D2 to D5
    "UPDATE jadwal SET matkul_id = 7 WHERE jadwal_id = 6" // Change J6(D5) from M8 to M7 to match D5's new M7
];

foreach ($queries as $q) {
    if (mysqli_query($conn, $q)) {
        echo "Success: $q\n";
    } else {
        echo "Error: " . mysqli_error($conn) . "\n";
    }
}

echo "\nNEW MAPPING:\n";
$j = mysqli_query($conn, "SELECT jadwal_id, dosen_id, matkul_id FROM jadwal");
while ($row = mysqli_fetch_assoc($j)) {
    echo "Jadwal " . $row['jadwal_id'] . ": Dosen " . $row['dosen_id'] . " -> Matkul " . $row['matkul_id'] . "\n";
}
?>