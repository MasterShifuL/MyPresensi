<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: ../Login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $pertemuan_id = isset($_POST['pertemuan_id']) ? $_POST['pertemuan_id'] : '';
    $jadwal_id = isset($_POST['jadwal_id']) ? $_POST['jadwal_id'] : '';
    $pertemuan_ke = isset($_POST['pertemuan_ke']) ? $_POST['pertemuan_ke'] : '';
    $tanggal_calc = isset($_POST['tanggal']) ? $_POST['tanggal'] : '';
    $jenis_izin = $_POST['jenis_izin']; // 'Sakit' or 'Izin' (or 'Kegiatan' mapped to Izin)

    // Validate inputs
    if (empty($pertemuan_id) && (empty($jadwal_id) || empty($pertemuan_ke))) {
        echo "<script>alert('Terjadi kesalahan: ID Pertemuan tidak ditemukan.'); window.history.back();</script>";
        exit;
    }

    // 1. Get Mahasiswa ID
    $query_mhs = "SELECT mahasiswa_id FROM mahasiswa WHERE user_id = '$user_id'";
    $result_mhs = mysqli_query($conn, $query_mhs);
    $mhs = mysqli_fetch_assoc($result_mhs);

    if (!$mhs) {
        echo "<script>alert('Data mahasiswa tidak ditemukan.'); window.history.back();</script>";
        exit;
    }
    $mahasiswa_id = $mhs['mahasiswa_id'];

    // 2. Handle Logic for Empty pertemuan_id (Future Meetings)
    if (empty($pertemuan_id)) {
        // Check if meeting already exists (race condition or just not passed)
        $q_check = "SELECT pertemuan_id FROM pertemuan WHERE jadwal_id = '$jadwal_id' AND pertemuan_ke = '$pertemuan_ke'";
        $r_check = mysqli_query($conn, $q_check);
        if (mysqli_num_rows($r_check) > 0) {
            $row_p = mysqli_fetch_assoc($r_check);
            $pertemuan_id = $row_p['pertemuan_id'];
        } else {
            // Create New Pertemuan
            // Default values: status 'Belum Dimulai', times from jadwal? Or just leave times null?
            // We only really need the ID to link attendance.
            // Let's fetch default times from jadwal to be nice? Not strictly necessary.
            // Just inserting vital info.
            $tanggal = !empty($tanggal_calc) ? $tanggal_calc : date('Y-m-d');

            // Get jadwal times for defaults
            $q_j = "SELECT waktu_mulai, waktu_selesai FROM jadwal WHERE jadwal_id = '$jadwal_id'";
            $r_j = mysqli_query($conn, $q_j);
            $j_times = mysqli_fetch_assoc($r_j);
            $wm = $j_times ? $j_times['waktu_mulai'] : '00:00:00';
            $ws = $j_times ? $j_times['waktu_selesai'] : '00:00:00';

            $q_create = "INSERT INTO pertemuan (jadwal_id, pertemuan_ke, tanggal, waktu_mulai, waktu_selesai, status, topik) 
                         VALUES ('$jadwal_id', '$pertemuan_ke', '$tanggal', '$wm', '$ws', 'Belum Dimulai', 'Pertemuan $pertemuan_ke')";
            if (mysqli_query($conn, $q_create)) {
                $pertemuan_id = mysqli_insert_id($conn);
            } else {
                echo "Error creating meeting: " . mysqli_error($conn);
                exit;
            }
        }
    }

    // 3. Handle File Upload
    $bukti_izin = '';
    if (isset($_FILES['bukti']) && $_FILES['bukti']['error'] === 0) {
        $target_dir = "../images/bukti_izin/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES['bukti']['name'], PATHINFO_EXTENSION);
        // Use time() to ensure uniqueness
        $file_name = "izin_" . $mahasiswa_id . "_" . $pertemuan_id . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $file_name;

        // Basic validation
        $allowed_types = ['jpg', 'jpeg', 'png', 'pdf'];
        if (!in_array(strtolower($file_extension), $allowed_types)) {
            echo "<script>alert('Format file tidak didukung. Gunakan JPG, PNG, atau PDF.'); window.history.back();</script>";
            exit;
        }

        if (move_uploaded_file($_FILES['bukti']['tmp_name'], $target_file)) {
            $bukti_izin = "images/bukti_izin/" . $file_name;
        } else {
            echo "<script>alert('Gagal mengupload file bukti.'); window.history.back();</script>";
            exit;
        }
    } else {
        echo "<script>alert('Bukti foto wajib diupload.'); window.history.back();</script>";
        exit;
    }

    // 4. Map 'Kegiatan' to 'Izin' if needed, though frontend sends 'Sakit' or 'Izin'
    $status_kehadiran = ($jenis_izin == 'Sakit') ? 'Sakit' : 'Izin';
    $keterangan_db = ($jenis_izin == 'Kegiatan') ? 'Izin Kegiatan' : 'Sakit';
    // Append user provided text if any? Frontend doesn't have a specific text field yet, but we can assume 'keterangan' maps to DB 'keterangan'.
    // Logic: if 'Sakit', status=Sakit. If 'Kegiatan', status=Izin.
    // 'keterangan' field in DB can store more detail.

    // 5. Insert or Update Database
    // Check if presensi record exists
    $check_query = "SELECT presensi_id FROM presensi WHERE pertemuan_id = '$pertemuan_id' AND mahasiswa_id = '$mahasiswa_id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $query = "UPDATE presensi SET 
                  status_kehadiran = '$status_kehadiran', 
                  waktu_presensi = NOW(), 
                  bukti_izin = '$bukti_izin',
                  keterangan = '$keterangan_db'
                  WHERE pertemuan_id = '$pertemuan_id' AND mahasiswa_id = '$mahasiswa_id'";
    } else {
        $query = "INSERT INTO presensi (pertemuan_id, mahasiswa_id, status_kehadiran, waktu_presensi, bukti_izin, keterangan)
                  VALUES ('$pertemuan_id', '$mahasiswa_id', '$status_kehadiran', NOW(), '$bukti_izin', '$keterangan_db')";
    }

    if (mysqli_query($conn, $query)) {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header('Location: ../beranda.php');
}
?>