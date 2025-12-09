<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
  header('Location: Login.php');
  exit;
}

// Ambil ID Dosen dari session
$dosen_id = $_SESSION['id_user'];

// 1. Ambil Data Dosen
$query_dosen = "SELECT * FROM dosen WHERE dosen_id = '$dosen_id'";
$result_dosen = mysqli_query($conn, $query_dosen);
$dosen = mysqli_fetch_assoc($result_dosen);

// 2. Ambil Jadwal Mengajar Hari Ini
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

// Query Jadwal Mengajar
$query_jadwal = "SELECT j.*, mk.nama_matkul, k.nama_kelas, r.kode_ruangan 
                 FROM jadwal j
                 JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
                 JOIN kelas k ON j.kelas_id = k.kelas_id
                 JOIN ruangan r ON j.ruangan_id = r.ruangan_id
                 WHERE j.dosen_id = '$dosen_id' AND j.hari = '$hari_sekarang'
                 ORDER BY j.waktu_mulai ASC";
$result_jadwal = mysqli_query($conn, $query_jadwal);

// Hitung jumlah kelas hari ini
$jumlah_kelas = mysqli_num_rows($result_jadwal);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda Dosen - MyPresensi</title>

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
      <h2 class="h4 text-white fw-bold mb-4">MyPresensi Dosen</h2>

      <span class="sidebar-heading">Menu</span>
      <ul class="nav flex-column mb-auto">
        <li class="nav-item">
          <a href="berandaDosen.php" class="nav-link active">
            <i class="bi bi-house-door-fill me-2"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a href="jadwalMengajar.php" class="nav-link">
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

      <div class="welcome-banner text-white p-4 rounded-4 mb-4">
        <h4 class="fw-normal">Selamat Datang,</h4>
        <h1 class="display-6 fw-bold">Dosen:
          <?= $dosen['gelar_depan'] . ' ' . $dosen['nama_lengkap'] . ', ' . $dosen['gelar_belakang'] ?></h1>
        <p class="text-white-50">Semoga hari Anda produktif dan menyenangkan!</p>
      </div>

      <!-- RINGKASAN HARI INI -->
      <div class="row g-4 mb-4">
        <div class="col-md-6">
          <div class="info-card p-4 rounded-4 position-relative">
            <div>
              <p class="mb-2 text-white-50">Hari ini: <?= $hari_sekarang ?>, <?= date('d F Y') ?></p>
              <h3 class="fw-bold">Pekan Perkuliahan ke-5</h3>
            </div>
            <i class="bi bi-journal-check card-icon"></i>
          </div>
        </div>

        <div class="col-md-6">
          <div class="info-card p-4 rounded-4 position-relative">
            <div>
              <p class="mb-2 text-white-50">Jadwal Kelas Hari Ini</p>
              <h3 class="fw-bold"><?= $jumlah_kelas ?> Kelas</h3>
            </div>
            <i class="bi bi-graph-up-arrow card-icon"></i>
          </div>
        </div>
      </div>

      <!-- DAFTAR KELAS MENGAJAR -->
      <div class="schedule-list">
        <?php if ($jumlah_kelas > 0): ?>
          <?php while ($jadwal = mysqli_fetch_assoc($result_jadwal)): ?>
            <a href="Pertemuan.php?jadwal_id=<?= $jadwal['jadwal_id'] ?>"
              class="schedule-card d-flex align-items-start py-3 px-3 rounded-4 mb-3">
              <i class="bi bi-journal-text fs-2 me-3 mt-3"></i>
              <div class="flex-grow-1">
                <h5 class="fw-bold mb-2"><?= strtoupper($jadwal['nama_matkul']) ?></h5>
                <p class="text-white-50 mb-2"><?= date('H:i', strtotime($jadwal['waktu_mulai'])) ?> -
                  <?= date('H:i', strtotime($jadwal['waktu_selesai'])) ?></p>
                <p class="text-white-50 mb-0"><?= $jadwal['nama_kelas'] ?></p>
              </div>
              <div class="text-end" style="width: 200px;">
                <span class="badge schedule-room-badge fw-bold mb-2">RUANG <?= $jadwal['kode_ruangan'] ?></span>
                <div class="d-flex justify-content-between mb-1">
                  <span class="text-white-50 small">Progress</span>
                  <span class="small fw-bold">0%</span>
                </div>
                <div class="progress" role="progressbar" style="height: 8px;">
                  <div class="progress-bar bg-success" style="width: 0%"></div>
                </div>
              </div>
            </a>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="alert alert-info text-center">Tidak ada jadwal mengajar hari ini.</div>
        <?php endif; ?>

      </div>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>