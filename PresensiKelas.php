<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
  header('Location: Login.php');
  exit;
}

$pertemuan_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$pertemuan_id) {
  echo "ID Pertemuan tidak ditemukan.";
  exit;
}

// 1. Fetch Meeting & Class Info
$query_info = "SELECT p.*, j.kelas_id, k.nama_kelas, mk.nama_matkul 
               FROM pertemuan p
               JOIN jadwal j ON p.jadwal_id = j.jadwal_id
               JOIN kelas k ON j.kelas_id = k.kelas_id
               JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
               WHERE p.pertemuan_id = '$pertemuan_id'";
$result_info = mysqli_query($conn, $query_info);
$info = mysqli_fetch_assoc($result_info);

if (!$info) {
  echo "Data pertemuan tidak ditemukan.";
  exit;
}

$kelas_id = $info['kelas_id'];

// 2. Fetch Students and their Presensi Status
// Left join presensi to get status if it exists.
$query_mhs = "SELECT m.mahasiswa_id, m.nama_lengkap, m.nim, pr.status_kehadiran, pr.bukti_izin, pr.keterangan
              FROM mahasiswa m
              LEFT JOIN presensi pr ON m.mahasiswa_id = pr.mahasiswa_id AND pr.pertemuan_id = '$pertemuan_id'
              WHERE m.kelas = (SELECT kode_kelas FROM kelas WHERE kelas_id = '$kelas_id') 
              ORDER BY m.nama_lengkap ASC";

// Note: m.kelas matches kelas.kode_kelas based on previous files linkage logic.
// Let's verify schema relationship earlier: mahasiswa.kelas = kelas.kode_kelas?
// In JadwalHariIni.php: JOIN kelas k ON m.kelas = k.kode_kelas. Correct.
// So WHERE clause should be: m.kelas = (SELECT kode_kelas FROM kelas WHERE kelas_id = '$kelas_id')

$result_mhs = mysqli_query($conn, $query_mhs);
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Presensi Kelas - MyPresensi Dosen</title>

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
            <i class="bi bi-house-door me-2"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a href="#" class="nav-link active">
            <i class="bi bi-clipboard-check me-2"></i> Presensi Kelas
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
        <h4 class="fw-normal">Presensi Kelas Pertemuan Ke-<?= $info['pertemuan_ke'] ?></h4>
        <h1 class="display-6 fw-bold"><?= $info['nama_matkul'] ?></h1>
        <p class="text-white-50 mb-0"><?= $info['nama_kelas'] ?> - <?= date('d F Y', strtotime($info['tanggal'])) ?></p>
      </div>

      <!-- DAFTAR PRESENSI -->
      <div class="card p-4 rounded-4 shadow-sm bg-white">
        <h5 class="fw-bold mb-3 text-primary">
          <i class="bi bi-people-fill me-2"></i> Daftar Presensi Mahasiswa
        </h5>

        <form action="functions/save_presensi.php" method="POST">
          <input type="hidden" name="pertemuan_id" value="<?= $pertemuan_id ?>">

          <div class="table-responsive">
            <table class="table table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th class="text-center">No</th>
                  <th class="text-center">Nama Mahasiswa</th>
                  <th class="text-center">NIM</th>
                  <th class="text-center">Status Kehadiran</th>
                  <th class="text-center">Bukti Izin</th>
                </tr>
              </thead>
              <tbody id="tabelMahasiswa">
                <?php
                $no = 1;
                while ($mhs = mysqli_fetch_assoc($result_mhs)):
                  $status = $mhs['status_kehadiran']; // can be null
                  ?>
                  <tr class="<?= ($status == 'Izin' || $status == 'Sakit') && $mhs['bukti_izin'] ? 'izin-row' : '' ?>">
                    <td class="text-center"><?= $no++ ?></td>
                    <td>
                      <?= $mhs['nama_lengkap'] ?>
                      <?php if ($mhs['keterangan']): ?>
                        <br><small class="text-muted fst-italic"><?= $mhs['keterangan'] ?></small>
                      <?php endif; ?>
                    </td>
                    <td class="text-center"><?= $mhs['nim'] ?></td>
                    <td>
                      <div class="d-flex justify-content-center gap-3">
                        <?php foreach (['Hadir', 'Izin', 'Sakit', 'Alfa'] as $st): ?>
                          <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status[<?= $mhs['mahasiswa_id'] ?>]"
                              id="<?= $st ?>_<?= $mhs['mahasiswa_id'] ?>" value="<?= $st ?>" <?= $status == $st ? 'checked' : '' ?>>
                            <label class="form-check-label <?= strtolower($st) ?>-label fw-semibold"
                              for="<?= $st ?>_<?= $mhs['mahasiswa_id'] ?>"><?= $st ?></label>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    </td>
                    <td class="text-center">
                      <?php if ($mhs['bukti_izin']): ?>
                        <button type="button" class="btn btn-sm btn-outline-primary lihat-bukti" data-bs-toggle="modal"
                          data-bs-target="#modalBukti" data-gambar="<?= $mhs['bukti_izin'] ?>"
                          data-keterangan="<?= $mhs['keterangan'] ?>" data-nama="<?= $mhs['nama_lengkap'] ?>">
                          <i class="bi bi-eye"></i> Lihat Bukti
                        </button>
                      <?php else: ?>
                        -
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>

          <!-- Tombol bawah -->
          <div class="d-flex justify-content-between mt-4">
            <a href="javascript:history.back()" class="btn btn-outline-secondary fw-bold px-4 py-2 rounded-pill">
              <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>

            <div class="d-flex gap-2">
              <button type="button" id="btnHadirSemua" class="btn btn-success fw-bold px-4 py-2 rounded-pill">
                <i class="bi bi-check-circle me-2"></i> Hadir Semua
              </button>
              <button type="submit" id="btnSimpan" class="btn btn-primary fw-bold px-4 py-2 rounded-pill">
                <i class="bi bi-save me-2"></i> Simpan Presensi
              </button>
            </div>
          </div>
        </form>

      </div>

      <!-- MODAL BUKTI IZIN -->
      <div class="modal fade" id="modalBukti" tabindex="-1" aria-labelledby="modalBuktiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content bg-dark text-white rounded-4 border border-primary">
            <div class="modal-header border-0">
              <h5 class="modal-title" id="modalBuktiLabel"><i class="bi bi-file-earmark-image me-2"></i>Bukti Izin
                Mahasiswa</h5>
              <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
              <img id="gambarBukti" src="" alt="Bukti Izin" class="img-fluid rounded-3">
              <p class="mt-3 text-white-50" id="keteranganBukti"></p>
            </div>
            <div class="modal-footer border-0">
              <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Tutup</button>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Modal bukti izin setup
    const modalBukti = document.getElementById('modalBukti');
    if (modalBukti) {
      modalBukti.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const gambar = button.getAttribute('data-gambar');
        const keterangan = button.getAttribute('data-keterangan');
        const nama = button.getAttribute('data-nama');

        document.getElementById('gambarBukti').src = gambar;
        document.getElementById('keteranganBukti').textContent = keterangan ? keterangan : 'Tidak ada keterangan';
        document.getElementById('modalBuktiLabel').textContent = `Bukti Izin - ${nama}`;
      });
    }

    // Tombol hadir semua
    document.getElementById("btnHadirSemua").addEventListener("click", () => {
      document.querySelectorAll('input[value="Hadir"]').forEach(radio => {
        radio.checked = true;
      });
    });
  </script>

</body>

</html>