<?php
require_once 'config/koneksi.php';

$password = md5('123');

$query = "UPDATE users SET password = '$password'";

if (mysqli_query($conn, $query)) {
    echo "Successfully reset passwords for ALL users to '123'.\n";
    echo "Affected rows: " . mysqli_affected_rows($conn);
} else {
    echo "Error updating records: " . mysqli_error($conn);
}
?>