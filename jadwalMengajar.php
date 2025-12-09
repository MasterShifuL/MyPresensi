<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
  header('Location: Login.php');
  exit;
}

$dosen_id = $_SESSION['id_user'];

// 1. Ambil Data Dosen
$query_dosen = "SELECT * FROM dosen WHERE dosen_id = '$dosen_id'";
$result_dosen = mysqli_query($conn, $query_dosen);
$dosen = mysqli_fetch_assoc($result_dosen);

if (!$dosen) {
  echo "Data dosen tidak ditemukan.";
  exit;
}

$nama_dosen = trim($dosen['gelar_depan'] . ' ' . $dosen['nama_lengkap'] . ' ' . $dosen['gelar_belakang']);

// 2. Ambil Jadwal Mengajar
$query_jadwal = "SELECT j.*, mk.nama_matkul, k.nama_kelas, r.kode_ruangan 
                 FROM jadwal j
                 JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
                 JOIN kelas k ON j.kelas_id = k.kelas_id
                 LEFT JOIN ruangan r ON j.ruangan_id = r.ruangan_id
                 WHERE j.dosen_id = '$dosen_id'
                 ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), j.waktu_mulai ASC";
$result_jadwal = mysqli_query($conn, $query_jadwal);

$jadwal_by_day = [];
while ($row = mysqli_fetch_assoc($result_jadwal)) {
  $jadwal_by_day[$row['hari']][] = $row;
}

// Helper colors for days
$colors = [
  'Senin' => 'primary',
  'Selasa' => 'success',
  'Rabu' => 'danger',
  'Kamis' => 'warning',
  'Jumat' => 'info',
  'Sabtu' => 'secondary'
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jadwal Mengajar - MyPresensi Dosen</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="dashboard-body">

  <div class="d-flex">

    <!-- SIDEBAR -->
    <aside class="sidebar d-flex flex-column p-3">
      <h2 class="h4 text-white fw-bold mb-4">MyPresensi Dosen</h2>

      <span class="sidebar-heading">Menu</span>
      <ul class="nav flex-column mb-auto">
        <li class="nav-item">
          <a href="berandaDosen.php" class="nav-link">
            <i class="bi bi-house-door-fill me-2"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a href="jadwalMengajar.php" class="nav-link active">
            <i class="bi bi-calendar-week me-2"></i> Jadwal Mengajar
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

      <!-- HEADER -->
      <div class="welcome-banner text-white p-4 rounded-4 mb-4">
        <h4 class="fw-normal">Jadwal Mengajar Minggu Ini,</h4>
        <h1 class="display-6 fw-bold">Dosen: <?= $nama_dosen ?></h1>
      </div>

      <?php if (empty($jadwal_by_day)): ?>
        <div class="alert alert-info text-center">Belum ada jadwal mengajar yang ditemukan.</div>
      <?php else: ?>
        <?php foreach ($jadwal_by_day as $hari => $jadwals):
          $color = isset($colors[$hari]) ? $colors[$hari] : 'primary';
          ?>
          <!-- <?= strtoupper($hari) ?> -->
          <div class="schedule-card p-3 rounded-4 mb-3">
            <h5 class="fw-bold mb-3 text-light"><i class="bi bi-calendar-event me-2"></i><?= $hari ?></h5>

            <?php foreach ($jadwals as $j): ?>
               <a href="Pertemuan.php?jadwal_id=<?= $j['jadwal_id'] ?>" class="text-decoration-none text-white d-block">
                <div class="border-start border-3 border-<?= $color ?> ps-3 mb-3 bg-dark bg-opacity-10 p-2 rounded">
                  <p class="fw-bold mb-1"><?= $j['nama_matkul'] ?></p>
                  <p class="text-white-50 mb-0">
                    <?= date('H:i', strtotime($j['waktu_mulai'])) ?> - <?= date('H:i', strtotime($j['waktu_selesai'])) ?> •
                    Kelas <?= $j['nama_kelas'] ?>
                    <?php if ($j['kode_ruangan']): ?> • Ruang <?= $j['kode_ruangan'] ?><?php endif; ?>
                  </p>
                </div>
               </a>
            <?php endforeach; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>