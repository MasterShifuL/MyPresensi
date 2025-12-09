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

// 1. Fetch Schedule Info for Header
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

// 2. Determine Next Meeting Number (Optional Helper)
$q_count = "SELECT MAX(pertemuan_ke) as last_meet FROM pertemuan WHERE jadwal_id = '$jadwal_id'";
$r_count = mysqli_query($conn, $q_count);
$row_count = mysqli_fetch_assoc($r_count);
$next_meet = $row_count['last_meet'] ? $row_count['last_meet'] + 1 : 1;
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buat Pertemuan - MyPresensi</title>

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
        <h4 class="fw-normal">Buat Pertemuan Baru</h4>
        <h1 class="display-6 fw-bold"><?= $jadwal['nama_matkul'] ?></h1>
        <p class="text-white-50 mb-0"><?= $jadwal['nama_kelas'] ?></p>
      </div>

      <div class="card p-4 rounded-4 shadow-sm">
        <form action="functions/save_meeting.php" method="POST">
          <input type="hidden" name="jadwal_id" value="<?= $jadwal_id ?>">

          <div class="mb-3">
            <label class="form-label fw-semibold">Pertemuan ke</label>
            <input type="number" name="pertemuan_ke" class="form-control" placeholder="Masukkan nomor pertemuan"
              value="<?= $next_meet ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Topik Pertemuan</label>
            <input type="text" name="topik" class="form-control" placeholder="Masukkan topik pertemuan" required>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Tanggal</label>
              <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label fw-semibold">Waktu Mulai</label>
              <input type="time" name="waktu_mulai" class="form-control"
                value="<?= date('H:i', strtotime($jadwal['waktu_mulai'])) ?>" required>
            </div>
            <div class="col-md-3 mb-3">
              <label class="form-label fw-semibold">Waktu Selesai</label>
              <input type="time" name="waktu_selesai" class="form-control"
                value="<?= date('H:i', strtotime($jadwal['waktu_selesai'])) ?>" required>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Deskripsi Pertemuan (Opsional)</label>
            <textarea name="deskripsi" class="form-control" rows="3"
              placeholder="Tambahkan catatan atau deskripsi pertemuan"></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Kode Presensi (Opsional)</label>
            <input type="text" name="kode_presensi" class="form-control" placeholder="Masukkan kode unik presensi">
          </div>

          <div class="d-flex justify-content-end">
            <a href="Pertemuan.php?jadwal_id=<?= $jadwal_id ?>"
              class="btn btn-outline-danger me-2 fw-semibold">Batal</a>
            <button type="submit" class="btn btn-primary fw-semibold">Simpan Pertemuan</button>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>