<?php
require_once 'config/koneksi.php';

$username = '240101001';
$query = "SELECT username, password, LENGTH(password) as pass_len FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    echo "Username: " . $row['username'] . "\n";
    echo "Stored Hash: " . $row['password'] . "\n";
    echo "Hash Length: " . $row['pass_len'] . "\n";
    echo "Expected Hash: " . md5('123') . "\n";

    if ($row['password'] === md5('123')) {
        echo "MATCH: Yes\n";
    } else {
        echo "MATCH: No\n";
    }
} else {
    echo "User not found.\n";
}
?>
