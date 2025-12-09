<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: Login.php');
    exit;
}

// Ambil ID Mahasiswa dari session
$mahasiswa_id = $_SESSION['id_user'];

// 1. Ambil Data Mahasiswa
$query_mhs = "SELECT * FROM mahasiswa WHERE mahasiswa_id = '$mahasiswa_id'";
$result_mhs = mysqli_query($conn, $query_mhs);
$mhs = mysqli_fetch_assoc($result_mhs);

// 2. Ambil Ringkasan Presensi
$query_presensi = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status_kehadiran = 'Hadir' THEN 1 ELSE 0 END) as hadir,
    SUM(CASE WHEN status_kehadiran = 'Sakit' THEN 1 ELSE 0 END) as sakit,
    SUM(CASE WHEN status_kehadiran = 'Izin' THEN 1 ELSE 0 END) as izin,
    SUM(CASE WHEN status_kehadiran = 'Alfa' THEN 1 ELSE 0 END) as alfa
    FROM presensi 
    WHERE mahasiswa_id = '$mahasiswa_id'";
$result_presensi = mysqli_query($conn, $query_presensi);
$presensi = mysqli_fetch_assoc($result_presensi);

// 3. Ambil Jadwal Hari Ini
$hari_ini = date('N'); // 1 (Senin) - 7 (Minggu)
$nama_hari = [
    1 => 'Senin',
    2 => 'Selasa',
    3 => 'Rabu',
    4 => 'Kamis',
    5 => 'Jumat',
    6 => 'Sabtu',
    7 => 'Minggu'
];
$hari_sekarang = $nama_hari[$hari_ini];

// Query Jadwal
$query_jadwal = "SELECT j.*, mk.nama_matkul, r.kode_ruangan 
                 FROM jadwal j
                 JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
                 JOIN ruangan r ON j.ruangan_id = r.ruangan_id
                 JOIN kelas_mahasiswa km ON j.kelas_id = km.kelas_id
                 WHERE km.mahasiswa_id = '$mahasiswa_id' AND j.hari = '$hari_sekarang'
                 ORDER BY j.waktu_mulai ASC LIMIT 2";
$result_jadwal = mysqli_query($conn, $query_jadwal);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - MyPresensi</title>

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
                    <a href="#" class="nav-link active">
                        <i class="bi bi-house-door-fill me-2"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a href="JadwalHariIni.php" class="nav-link">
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
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="fw-normal">Selamat Pagi,</h4>
                        <h1 class="display-6 fw-bold"><?= $mhs['nama_lengkap'] ?? 'Mahasiswa' ?></h1>
                        <a href="JadwalHariIni.php">
                            <button class="btn btn-light mt-3 fw-bold">Lihat Jadwal Hari Ini</button>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="info-card p-4 rounded-4 d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 text-white-50">Hari ini: <?= $hari_sekarang ?>, <?= date('d F Y') ?></p>
                            <h3 class="fw-bold">Pekan Perkuliahan ke-5</h3>
                        </div>
                        <i class="bi bi-clock card-icon"></i>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card p-4 rounded-4 d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-2 text-white-50">Kuliah yang Akan Datang,</p>
                            <?php if (mysqli_num_rows($result_jadwal) > 0): 
                                $next_class = mysqli_fetch_assoc($result_jadwal);
                            ?>
                                <h3 class="fw-bold"><?= $next_class['nama_matkul'] ?></h3>
                                <p class="mb-0 text-white-50"><?= date('H:i', strtotime($next_class['waktu_mulai'])) ?> - <?= $next_class['kode_ruangan'] ?></p>
                            <?php else: ?>
                                <h3 class="fw-bold">Tidak ada kelas</h3>
                            <?php endif; ?>
                        </div>
                        <i class="bi bi-calendar-event card-icon"></i>
                    </div>
                </div>
            </div>

            <div class="summary-card p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center">

                    <div class="text-start">
                        <p class="summary-title">TOTAL PERKULIAHAN TERLAKSANA</p>
                        <h1 class="summary-number"><?= $presensi['total'] ?? 0 ?></h1>
                    </div>

                    <div class="d-flex text-center gap-lg-5 gap-4 stats-group">
                        <div>
                            <p class="summary-title text-hadir">HADIR</p>
                            <h1 class="summary-number"><?= $presensi['hadir'] ?? 0 ?></h1>
                        </div>
                        <div>
                            <p class="summary-title text-sakit">SAKIT</p>
                            <h1 class="summary-number"><?= $presensi['sakit'] ?? 0 ?></h1>
                        </div>
                        <div>
                            <p class="summary-title text-izin">IZIN</p>
                            <h1 class="summary-number"><?= $presensi['izin'] ?? 0 ?></h1>
                        </div>
                        <div>
                            <p class="summary-title text-alpha">ALPHA</p>
                            <h1 class="summary-number"><?= $presensi['alfa'] ?? 0 ?></h1>
                        </div>
                    </div>

                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>