<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: Login.php');
    exit;
}

// 1. Hitung Total Mahasiswa
$result_mhs = mysqli_query($conn, "SELECT COUNT(*) as total FROM mahasiswa");
$total_mhs = mysqli_fetch_assoc($result_mhs)['total'];

// 2. Hitung Total Dosen
$result_dosen = mysqli_query($conn, "SELECT COUNT(*) as total FROM dosen");
$total_dosen = mysqli_fetch_assoc($result_dosen)['total'];

// 3. Hitung Total Kelas
$result_kelas = mysqli_query($conn, "SELECT COUNT(*) as total FROM kelas");
$total_kelas = mysqli_fetch_assoc($result_kelas)['total'];

// 4. Hitung Total Mata Kuliah
$result_matkul = mysqli_query($conn, "SELECT COUNT(*) as total FROM mata_kuliah");
$total_matkul = mysqli_fetch_assoc($result_matkul)['total'];

// 5. Ambil Jadwal Hari Ini (Semua Kelas)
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

$query_jadwal = "SELECT j.*, mk.nama_matkul, d.nama_lengkap as nama_dosen, k.nama_kelas, r.kode_ruangan 
                 FROM jadwal j
                 JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
                 JOIN dosen d ON j.dosen_id = d.dosen_id
                 JOIN kelas k ON j.kelas_id = k.kelas_id
                 JOIN ruangan r ON j.ruangan_id = r.ruangan_id
                 WHERE j.hari = '$hari_sekarang'
                 ORDER BY j.waktu_mulai ASC";
$result_jadwal = mysqli_query($conn, $query_jadwal);
$total_jadwal_hari_ini = mysqli_num_rows($result_jadwal);

// 6. Ringkasan Presensi Hari Ini (Mock data for now as logic is complex)
$kelas_terlaksana = 0; // Placeholder
$kelas_berjalan = 0; // Placeholder
$belum_dimulai = $total_jadwal_hari_ini; // Placeholder

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Admin - MyPresensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-body">

    <div class="d-flex">

        <!-- SIDEBAR -->
        <aside class="sidebar d-flex flex-column p-3">
            <h2 class="h4 text-white fw-bold mb-4">MyPresensi Admin</h2>

            <span class="sidebar-heading">Menu</span>
            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="berandaAdmin.php" class="nav-link active">
                        <i class="bi bi-house-door-fill me-2"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a href="kelolaMahasiswa.php" class="nav-link">
                        <i class="bi bi-people-fill me-2"></i> Kelola Mahasiswa
                    </a>
                </li>
                <li class="nav-item">
                    <a href="kelolaDosen.php" class="nav-link">
                        <i class="bi bi-person-badge me-2"></i> Kelola Dosen
                    </a>
                </li>
                <li class="nav-item">
                    <a href="kelolaKelas.php" class="nav-link">
                        <i class="bi bi-door-open-fill me-2"></i> Kelola Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="laporanPresensi.php" class="nav-link">
                        <i class="bi bi-file-earmark-text me-2"></i> Laporan Presensi
                    </a>
                </li>
            </ul>

            <hr class="text-secondary">

            <span class="sidebar-heading">Akun</span>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="bi bi-gear me-2"></i> Pengaturan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="bi bi-power me-2"></i> Log Out
                    </a>
                </li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="main-content p-4">

            <!-- WELCOME BANNER -->
            <div class="welcome-banner text-white p-4 rounded-4 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="fw-normal">Selamat Datang,</h4>
                        <h1 class="display-6 fw-bold">Administrator MyPresensi</h1>
                        <p class="text-white-50">Panel kontrol sistem presensi akademik</p>
                    </div>
                </div>
            </div>

            <!-- STATISTIK CARDS -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="info-card p-4 rounded-4 position-relative" style="background-color: #0d6efd;">
                        <div>
                            <p class="mb-2 text-white-50">Total Mahasiswa</p>
                            <h2 class="fw-bold"><?= number_format($total_mhs) ?></h2>
                        </div>
                        <i class="bi bi-people-fill card-icon"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card p-4 rounded-4 position-relative" style="background-color: #198754;">
                        <div>
                            <p class="mb-2 text-white-50">Total Dosen</p>
                            <h2 class="fw-bold"><?= number_format($total_dosen) ?></h2>
                        </div>
                        <i class="bi bi-person-badge card-icon" style="color: #198754 !important"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card p-4 rounded-4 position-relative" style="background-color: #ffc107;">
                        <div>
                            <p class="mb-2" style="color: rgba(0,0,0,0.6);">Total Kelas</p>
                            <h2 class="fw-bold"><?= number_format($total_kelas) ?></h2>
                        </div>
                        <i class="bi bi-door-open-fill card-icon" style="color: #ffc107 !important"></i>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card p-4 rounded-4 position-relative" style="background-color: #dc3545;">
                        <div>
                            <p class="mb-2 text-white-50">Mata Kuliah</p>
                            <h2 class="fw-bold"><?= number_format($total_matkul) ?></h2>
                        </div>
                        <i class="bi bi-book-fill card-icon" style="color: #dc3545 !important"></i>
                    </div>
                </div>
            </div>

            <!-- RINGKASAN PRESENSI HARI INI -->
            <div class="summary-card p-4 rounded-4 mb-4">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-calendar-check me-2"></i>Ringkasan Presensi Hari Ini
                </h5>
                <div class="row text-center">
                    <div class="col">
                        <p class="summary-title">TOTAL KELAS HARI INI</p>
                        <h1 class="summary-number"><?= $total_jadwal_hari_ini ?></h1>
                    </div>
                    <div class="col border-start">
                        <p class="summary-title text-hadir">KELAS TERLAKSANA</p>
                        <h1 class="summary-number"><?= $kelas_terlaksana ?></h1>
                    </div>
                    <div class="col border-start">
                        <p class="summary-title text-sakit">KELAS BERJALAN</p>
                        <h1 class="summary-number"><?= $kelas_berjalan ?></h1>
                    </div>
                    <div class="col border-start">
                        <p class="summary-title text-alpha">BELUM DIMULAI</p>
                        <h1 class="summary-number"><?= $belum_dimulai ?></h1>
                    </div>
                </div>
            </div>

            <!-- TABEL KELAS HARI INI -->
            <div class="mt-4 p-4 rounded-4" style="background-color: #ffffff;">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-calendar-event me-2"></i>Jadwal Kelas Hari Ini
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Kelas</th>
                                <th>Ruangan</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($result_jadwal) > 0): ?>
                                <?php while ($jadwal = mysqli_fetch_assoc($result_jadwal)): ?>
                                    <tr>
                                        <td class="fw-bold"><?= date('H:i', strtotime($jadwal['waktu_mulai'])) ?> -
                                            <?= date('H:i', strtotime($jadwal['waktu_selesai'])) ?></td>
                                        <td><?= $jadwal['nama_matkul'] ?></td>
                                        <td><?= $jadwal['nama_dosen'] ?></td>
                                        <td><?= $jadwal['nama_kelas'] ?></td>
                                        <td><?= $jadwal['kode_ruangan'] ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary">Belum Dimulai</span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada jadwal hari ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>