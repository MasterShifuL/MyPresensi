<?php
require_once 'config/koneksi.php';

$username = 'ghea.sekar';
// password hash for '123' (assuming this is the pass)
$password = '202cb962ac59075b964b07152d234b70';

$query = "SELECT u.*, 
          CASE 
              WHEN u.role = 'mahasiswa' THEN m.nama_lengkap
              WHEN u.role = 'dosen' THEN d.nama_lengkap
              ELSE 'Administrator'
          END as nama,
          CASE 
              WHEN u.role = 'mahasiswa' THEN m.mahasiswa_id
              WHEN u.role = 'dosen' THEN d.dosen_id
              ELSE NULL
          END as id_user
          FROM users u
          LEFT JOIN mahasiswa m ON u.user_id = m.user_id
          LEFT JOIN dosen d ON u.user_id = d.user_id
          WHERE u.username = '$username'";

echo "Query: $query\n\n";

$result = mysqli_query($conn, $query);
if ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
} else {
    echo "No result for user $username";
}
?>