<?php
require_once 'config/koneksi.php';

echo "<h2>Check Mahasiswa Data</h2>";
$query_mhs = "SELECT * FROM mahasiswa";
$result_mhs = mysqli_query($conn, $query_mhs);

echo "<table border='1' cellpadding='5'>
<tr>
    <th>ID</th>
    <th>User ID</th>
    <th>Nama</th>
    <th>Kelas (in Mahasiswa)</th>
</tr>";

while ($row = mysqli_fetch_assoc($result_mhs)) {
    echo "<tr>";
    echo "<td>" . $row['mahasiswa_id'] . "</td>";
    echo "<td>" . $row['user_id'] . "</td>";
    echo "<td>" . $row['nama_lengkap'] . "</td>";
    echo "<td>" . $row['kelas'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h2>Check Kelas Data</h2>";
$query_kelas = "SELECT * FROM kelas";
$result_kelas = mysqli_query($conn, $query_kelas);

echo "<table border='1' cellpadding='5'>
<tr>
    <th>Kelas ID</th>
    <th>Kode Kelas</th>
    <th>Nama Kelas</th>
</tr>";

while ($row = mysqli_fetch_assoc($result_kelas)) {
    echo "<tr>";
    echo "<td>" . $row['kelas_id'] . "</td>";
    echo "<td>" . $row['kode_kelas'] . "</td>";
    echo "<td>" . $row['nama_kelas'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h2>Check Join Result</h2>";
$query_join = "SELECT m.nama_lengkap, m.kelas, k.kode_kelas 
               FROM mahasiswa m 
               LEFT JOIN kelas k ON m.kelas = k.kode_kelas";
$result_join = mysqli_query($conn, $query_join);

echo "<table border='1' cellpadding='5'>
<tr>
    <th>Nama</th>
    <th>Kelas (Mahasiswa)</th>
    <th>Kode Kelas (Kelas) - Should not be NULL</th>
</tr>";

while ($row = mysqli_fetch_assoc($result_join)) {
    echo "<tr>";
    echo "<td>" . $row['nama_lengkap'] . "</td>";
    echo "<td>" . $row['kelas'] . "</td>";
    echo "<td>" . ($row['kode_kelas'] ? $row['kode_kelas'] : '<span style="color:red">NULL (Mismatch)</span>') . "</td>";
    echo "</tr>";
}
echo "</table>";
?>