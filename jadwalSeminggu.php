<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: Login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data mahasiswa
$query_mhs = "SELECT m.*, k.kelas_id, k.nama_kelas 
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
$nama_kelas = $mahasiswa['nama_kelas'];

// Fetch jadwal seminggu
$query_jadwal = "SELECT j.*, mk.nama_matkul, mk.sks 
                 FROM jadwal j
                 JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
                 WHERE j.kelas_id = '$kelas_id'
                 ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), j.waktu_mulai ASC";
$result_jadwal = mysqli_query($conn, $query_jadwal);

// Group jadwal by hari
$jadwal_by_day = [];
while ($row = mysqli_fetch_assoc($result_jadwal)) {
    $jadwal_by_day[$row['hari']][] = $row;
}

$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$colors = ['primary', 'success', 'danger', 'warning', 'info', 'secondary'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Seminggu - MyPresensi</title>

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
            <h2 class="h4 text-white fw-bold mb-4">MyPresensi</h2>

            <span class="sidebar-heading">Menu</span>
            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="beranda.php" class="nav-link">
                        <i class="bi bi-house-door-fill me-2"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a href="JadwalHariIni.php" class="nav-link">
                        <i class="bi bi-calendar-check me-2"></i> Jadwal Hari Ini
                    </a>
                </li>
                <li class="nav-item">
                    <a href="JadwalSeminggu.php" class="nav-link active">
                        <i class="bi bi-calendar3-week me-2"></i> Jadwal Seminggu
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

        <!-- MAIN CONTENT -->
        <main class="main-content p-4">

            <div class="welcome-banner text-white p-4 rounded-4 mb-4">
                <h4 class="fw-normal">Jadwal Semester Ini,</h4>
                <h1 class="display-6 fw-bold"><?= $nama_kelas ?></h1>
            </div>

            <div class="schedule-list">
                <?php
                $has_schedule = false;
                foreach ($days as $index => $day):
                    if (isset($jadwal_by_day[$day])):
                        $has_schedule = true;
                        $color = $colors[$index % count($colors)];
                        ?>
                        <div class="schedule-card p-3 rounded-4 mb-3">
                            <h5 class="fw-bold mb-3 text-<?= $color ?>"><i class="bi bi-calendar-event me-2"></i><?= $day ?>
                            </h5>

                            <?php foreach ($jadwal_by_day[$day] as $jadwal): ?>
                                <a href="detail-jadwal.php?id=<?= $jadwal['jadwal_id'] ?>"
                                    class="d-block text-decoration-none text-white border-start border-3 border-<?= $color ?> ps-3 mb-3">
                                    <p class="fw-bold mb-1"><?= $jadwal['nama_matkul'] ?></p>
                                    <p class="text-white-50 mb-0">
                                        <?= date('H:i', strtotime($jadwal['waktu_mulai'])) ?> -
                                        <?= date('H:i', strtotime($jadwal['waktu_selesai'])) ?> • <?= $jadwal['sks'] ?> SKS
                                    </p>
                                </a>
                            <?php endforeach; ?>
                        </div>
                        <?php
                    endif;
                endforeach;

                if (!$has_schedule):
                    ?>
                    <div class="alert alert-info text-center rounded-4">
                        <i class="bi bi-info-circle me-2"></i> Belum ada jadwal perkuliahan untuk kelas ini.
                    </div>
                <?php endif; ?>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>