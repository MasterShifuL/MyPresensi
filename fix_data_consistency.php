<?php
require_once 'config/koneksi.php';

// 1. Update format in mahasiswa table (Space to Hyphen)
$query_update = "UPDATE mahasiswa SET kelas = REPLACE(kelas, ' ', '-')";
if (mysqli_query($conn, $query_update)) {
    echo "Updated mahasiswa table format (Spaces to Hyphens).\n";
} else {
    echo "Error updating mahasiswa table: " . mysqli_error($conn) . "\n";
}

// 2. Check for missing classes
$query_check = "SELECT DISTINCT m.kelas 
                FROM mahasiswa m 
                LEFT JOIN kelas k ON m.kelas = k.kode_kelas 
                WHERE k.kode_kelas IS NULL";
$result_check = mysqli_query($conn, $query_check);

if (mysqli_num_rows($result_check) > 0) {
    echo "Found students with classes not in kelas table. Creating missing classes...\n";
    while ($row = mysqli_fetch_assoc($result_check)) {
        $missing_kelas = $row['kelas'];
        // Infer details from the code (e.g., TI-2023-A)
        $parts = explode('-', $missing_kelas);
        if (count($parts) >= 3) {
            $prodi_code = $parts[0]; // TI
            $angkatan = $parts[1]; // 2023
            $suffix = $parts[2]; // A

            $nama_prodi = "Teknik Informatika"; // Default
            if ($prodi_code == 'SI')
                $nama_prodi = "Sistem Informasi";
            if ($prodi_code == 'MI')
                $nama_prodi = "Manajemen Informatika";

            $nama_kelas = "$nama_prodi $angkatan $suffix";

            $insert_kelas = "INSERT INTO kelas (kode_kelas, nama_kelas, program_studi, angkatan, jumlah_mahasiswa) 
                             VALUES ('$missing_kelas', '$nama_kelas', '$nama_prodi', '$angkatan', 0)";

            if (mysqli_query($conn, $insert_kelas)) {
                echo "Created missing class: $missing_kelas ($nama_kelas)\n";
            } else {
                echo "Failed to create class $missing_kelas: " . mysqli_error($conn) . "\n";
            }
        } else {
            echo "Skipping invalid class format: $missing_kelas\n";
        }
    }
} else {
    echo "All students are assigned to valid classes.\n";
}

echo "Data consistency fix completed.\n";
?>