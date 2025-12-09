<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
  header('Location: Login.php');
  exit;
}

$jadwal_id = isset($_GET['jadwal_id']) ? $_GET['jadwal_id'] : null;

if (!$jadwal_id) {
  echo "ID Jadwal tidak ditemukan.";
  exit;
}

// 1. Fetch Schedule Info
$query_jadwal = "SELECT j.*, mk.nama_matkul, k.nama_kelas 
                 FROM jadwal j
                 JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
                 JOIN kelas k ON j.kelas_id = k.kelas_id
                 WHERE j.jadwal_id = '$jadwal_id'";
$result_jadwal = mysqli_query($conn, $query_jadwal);
$jadwal = mysqli_fetch_assoc($result_jadwal);

if (!$jadwal) {
  echo "Data jadwal tidak ditemukan.";
  exit;
}

// 2. Fetch Meetings
$query_pertemuan = "SELECT * FROM pertemuan WHERE jadwal_id = '$jadwal_id' ORDER BY pertemuan_ke ASC";
$result_pertemuan = mysqli_query($conn, $query_pertemuan);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pertemuan - MyPresensi</title>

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
          <a href="#" class="nav-link"><i class="bi bi-gear me-2"></i> Pengaturan</a>
        </li>
        <li class="nav-item">
          <a href="logout.php"><i class="bi bi-power me-2"></i> Log Out</a>
        </li>
      </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content p-4">
      <div class="welcome-banner text-white p-4 rounded-4 mb-4">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <h4 class="fw-normal">Mata Kuliah</h4>
            <h1 class="display-6 fw-bold"><?= $jadwal['nama_matkul'] ?></h1>
            <p class="text-white-50 mb-0"><?= $jadwal['nama_kelas'] ?></p>
          </div>
          <a href="jadwalMengajar.php" class="btn btn-outline-light btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
          </a>
        </div>
      </div>

      <!-- Tombol Buat Pertemuan -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-primary mb-0">
          <i class="bi bi-list-task me-2"></i>Daftar Pertemuan
        </h5>
        <a href="BuatPertemuan.php?jadwal_id=<?= $jadwal_id ?>" class="btn btn-primary fw-semibold">
          <i class="bi bi-plus-circle me-1"></i> Buat Pertemuan
        </a>
      </div>

      <!-- Daftar Pertemuan -->
      <div class="schedule-list">
        <?php if (mysqli_num_rows($result_pertemuan) > 0): ?>
          <?php while ($p = mysqli_fetch_assoc($result_pertemuan)): ?>
            <div class="schedule-card d-flex justify-content-between align-items-center p-3 rounded-4 mb-3">
              <div>
                <h6 class="fw-bold mb-1">Pertemuan ke-<?= $p['pertemuan_ke'] ?>: <?= $p['topik'] ?></h6>
                <p class="text-white-50 mb-0">Tanggal: <?= date('d F Y', strtotime($p['tanggal'])) ?> •
                  <?= date('H:i', strtotime($p['waktu_mulai'])) ?> - <?= date('H:i', strtotime($p['waktu_selesai'])) ?></p>
              </div>
              <a href="PresensiKelas.php?id=<?= $p['pertemuan_id'] ?>"
                class="btn btn-outline-light btn-sm fw-semibold">Lihat Presensi</a>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <div class="alert alert-info text-center">Belum ada pertemuan yang dibuat. Silakan buat pertemuan baru.</div>
        <?php endif; ?>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>