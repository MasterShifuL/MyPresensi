<?php
require_once 'config/koneksi.php';

echo "USERS:\n";
$u = mysqli_query($conn, "SELECT user_id, username, role FROM users WHERE role='dosen'");
while ($row = mysqli_fetch_assoc($u)) {
    echo "User ID " . $row['user_id'] . ": " . $row['username'] . "\n";
}

echo "\nDOSEN TABLE:\n";
$d = mysqli_query($conn, "SELECT dosen_id, user_id, nama_lengkap FROM dosen");
while ($row = mysqli_fetch_assoc($d)) {
    echo "Dosen ID " . $row['dosen_id'] . " (User ID " . $row['user_id'] . "): " . $row['nama_lengkap'] . "\n";
}
?>