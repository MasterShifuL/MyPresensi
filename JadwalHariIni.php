<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: Login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data mahasiswa
$query_mhs = "SELECT m.*, k.kelas_id 
              FROM mahasiswa m 
              JOIN kelas k ON m.kelas = k.kode_kelas 
              WHERE m.user_id = '$user_id'";
$result_mhs = mysqli_query($conn, $query_mhs);
$mahasiswa = mysqli_fetch_assoc($result_mhs);

if (!$mahasiswa) {
    echo "Data mahasiswa tidak ditemukan.";
    exit;
}

$kelas_id = $mahasiswa['kelas_id'];

// Set Bahasa Indonesia untuk Hari
$days = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu'
];
$hari_ini = $days[date('l')];
$tanggal_ini = date('d F Y');

// Fetch jadwal hari ini
$query_jadwal = "SELECT j.*, mk.nama_matkul, mk.sks, r.nama_ruangan 
                 FROM jadwal j
                 JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
                 JOIN ruangan r ON j.ruangan_id = r.ruangan_id
                 WHERE j.kelas_id = '$kelas_id' AND j.hari = '$hari_ini'
                 ORDER BY j.waktu_mulai ASC";
$result_jadwal = mysqli_query($conn, $query_jadwal);

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Hari Ini - MyPresensi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-body">

    <div class="d-flex">

        <aside class="sidebar d-flex flex-column p-3">
            <h2 class="h4 text-white fw-bold mb-4">MyPresensi</h2>

            <span class="sidebar-heading">Menu</span>
            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="beranda.php" class="nav-link">
                        <i class="bi bi-house-door-fill me-2"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link active">
                        <i class="bi bi-calendar-check me-2"></i> Jadwal Hari Ini
                    </a>
                </li>
                <li class="nav-item">
                    <a href="jadwalSeminggu.php" class="nav-link">
                        <i class="bi bi-calendar3 me-2"></i> Jadwal Semester
                    </a>
                </li>
            </ul>

            <hr class="text-secondary">

            <span class="sidebar-heading">Insight</span>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-gear me-2"></i> Settings
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="bi bi-power me-2"></i> Log Out
                    </a>
                </li>
            </ul>
        </aside>

        <main class="main-content p-4">

            <div class="welcome-banner text-white p-4 rounded-4 mb-4">
                <h4 class="fw-normal">Jadwal Hari Ini,</h4>
                <h1 class="display-6 fw-bold"><?= $hari_ini ?>, <?= $tanggal_ini ?></h1>
            </div>

            <div class="schedule-list">

                <?php if (mysqli_num_rows($result_jadwal) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result_jadwal)): ?>
                        <a href="detail-jadwal.php?id=<?= $row['jadwal_id'] ?>"
                            class="schedule-card d-flex align-items-start py-3 px-3 rounded-4 mb-3 text-decoration-none text-white">
                            <i class="bi bi-journal-text fs-2 me-3 mt-3"></i>
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-2"><?= strtoupper($row['nama_matkul']) ?></h5>
                                <p class="text-white-50 mb-2">
                                    <?= date('H:i', strtotime($row['waktu_mulai'])) ?> -
                                    <?= date('H:i', strtotime($row['waktu_selesai'])) ?>
                                </p>
                                <p class="text-white-50 mb-0"><?= $row['sks'] ?> SKS</p>
                            </div>
                            <div class="text-end" style="width: 200px;">
                                <span
                                    class="badge schedule-room-badge fw-bold mb-2"><?= strtoupper($row['nama_ruangan']) ?></span>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="text-white-50 small">Progress</span>
                                    <span class="small fw-bold">0%</span> <!-- Placeholder Progress -->
                                </div>
                                <div class="progress" role="progressbar" style="height: 8px;">
                                    <div class="progress-bar bg-success" style="width: 0%"></div>
                                </div>
                            </div>
                        </a>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="alert alert-info text-center rounded-4">
                        <i class="bi bi-info-circle me-2"></i> Tidak ada jadwal kuliah hari ini.
                    </div>
                <?php endif; ?>

            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>