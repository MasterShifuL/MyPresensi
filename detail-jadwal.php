<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: Login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$jadwal_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$jadwal_id) {
    echo "Jadwal ID tidak ditemukan.";
    exit;
}

// 1. Get Student ID
$query_mhs = "SELECT mahasiswa_id FROM mahasiswa WHERE user_id = '$user_id'";
$result_mhs = mysqli_query($conn, $query_mhs);
$mahasiswa = mysqli_fetch_assoc($result_mhs);

if (!$mahasiswa) {
    echo "Data mahasiswa tidak ditemukan.";
    exit;
}
$mahasiswa_id = $mahasiswa['mahasiswa_id'];

// 2. Fetch Schedule, Course, and Lecturer Info
$query_info = "SELECT j.*, mk.nama_matkul, d.nama_lengkap, d.gelar_depan, d.gelar_belakang, k.nama_kelas
               FROM jadwal j
               JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
               JOIN dosen d ON j.dosen_id = d.dosen_id
               JOIN kelas k ON j.kelas_id = k.kelas_id
               WHERE j.jadwal_id = '$jadwal_id'";
$result_info = mysqli_query($conn, $query_info);
$jadwal = mysqli_fetch_assoc($result_info);

if (!$jadwal) {
    echo "Data jadwal tidak ditemukan.";
    exit;
}

$nama_dosen = trim($jadwal['gelar_depan'] . ' ' . $jadwal['nama_lengkap'] . ' ' . $jadwal['gelar_belakang']);

// 3. Fetch Meetings and Attendance
$query_pertemuan = "SELECT p.*, pr.status_kehadiran, pr.waktu_presensi
                    FROM pertemuan p
                    LEFT JOIN presensi pr ON p.pertemuan_id = pr.pertemuan_id AND pr.mahasiswa_id = '$mahasiswa_id'
                    WHERE p.jadwal_id = '$jadwal_id'
                    ORDER BY p.pertemuan_ke ASC";
$result_pertemuan = mysqli_query($conn, $query_pertemuan);

$pertemuans_indexed = [];
$first_meeting_date = null; // Store the date of the first VALID meeting found

while ($row = mysqli_fetch_assoc($result_pertemuan)) {
    $pertemuans_indexed[$row['pertemuan_ke']] = $row;
}

// Logic to find a base date for calculation
$base_date = null;
$base_meeting_ke = null;

foreach ($pertemuans_indexed as $ke => $data) {
    if (!empty($data['tanggal']) && $data['tanggal'] != '0000-00-00') {
        $base_date = $data['tanggal'];
        $base_meeting_ke = $ke;
        break;
    }
}

// 4. Calculate Summary
$total_pertemuan_terlaksana = count($pertemuans_indexed);
$hadir = 0;
$sakit = 0;
$izin = 0;
$alpha = 0;

foreach ($pertemuans_indexed as $p) {
    if ($p['status_kehadiran'] == 'Hadir')
        $hadir++;
    elseif ($p['status_kehadiran'] == 'Sakit')
        $sakit++;
    elseif ($p['status_kehadiran'] == 'Izin')
        $izin++;
    elseif ($p['status_kehadiran'] == 'Alfa')
        $alpha++;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Presensi - MyPresensi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
                    <a href="JadwalHariIni.php" class="nav-link">
                        <i class="bi bi-calendar-check me-2"></i> Jadwal Hari Ini
                    </a>
                </li>
                <li class="nav-item">
                    <a href="jadwalSeminggu.php" class="nav-link active">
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
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="mb-1">Daftar Presensi</p>
                        <h1 class="display-6 fw-bold"><?= strtoupper($jadwal['nama_matkul']) ?></h1>
                        <p class="h5 fw-normal mt-2">Dosen Pengampu: <?= $nama_dosen ?></p>
                        <p class="mb-0 mt-1 badge bg-light text-primary"><?= $jadwal['nama_kelas'] ?></p>
                    </div>
                    <a href="javascript:history.back()" class="btn btn-outline-light btn-sm rounded-pill px-3">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="summary-card-dark p-4 rounded-4 mb-4">
                <div class="row text-center align-items-center">
                    <div class="col-md-4 border-end">
                        <p class="summary-title-dark">TOTAL PERKULIAHAN</p>
                        <h1 class="summary-number-dark"><?= $total_pertemuan_terlaksana ?></h1>
                    </div>
                    <div class="col-md-2 border-end">
                        <p class="summary-title-dark text-hadir">HADIR</p>
                        <h1 class="summary-number-dark"><?= $hadir ?></h1>
                    </div>
                    <div class="col-md-2 border-end">
                        <p class="summary-title-dark text-sakit">SAKIT</p>
                        <h1 class="summary-number-dark"><?= $sakit ?></h1>
                    </div>
                    <div class="col-md-2 border-end">
                        <p class="summary-title-dark text-izin">IZIN</p>
                        <h1 class="summary-number-dark"><?= $izin ?></h1>
                    </div>
                    <div class="col-md-2">
                        <p class="summary-title-dark text-alpha">ALPHA</p>
                        <h1 class="summary-number-dark"><?= $alpha ?></h1>
                    </div>
                </div>
            </div>

            <div class="attendance-table-container p-3 rounded-4">
                <table class="table table-hover align-middle text-center">
                    <thead>
                        <tr>
                            <th scope="col">PERTEMUAN</th>
                            <th scope="col">WAKTU</th>
                            <th scope="col">STATUS</th>
                            <th scope="col">KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        for ($i = 1; $i <= 16; $i++):
                            $p = isset($pertemuans_indexed[$i]) ? $pertemuans_indexed[$i] : null;
                            $display_date = '-';
                            $display_time = date('H:i', strtotime($jadwal['waktu_mulai'])) . ' - ' . date('H:i', strtotime($jadwal['waktu_selesai']));
                            if ($p) {
                                $display_date = date('d F Y', strtotime($p['tanggal']));
                                $display_time = date('H:i', strtotime($p['waktu_mulai'])) . ' - ' . date('H:i', strtotime($p['waktu_selesai']));
                            } else {
                                if ($base_date && $base_meeting_ke) {
                                    $weeks_diff = $i - $base_meeting_ke;
                                    $calculated_date = date('Y-m-d', strtotime("$base_date +$weeks_diff weeks"));
                                    $display_date = date('d F Y', strtotime($calculated_date));
                                } else {
                                    $display_date = "Hari " . $jadwal['hari'];
                                }
                            }
                            $status_class = '';
                            $status_text = '-';
                            if ($p) {
                                if ($p['status_kehadiran'] == 'Hadir') {
                                    $status_class = 'text-hadir';
                                    $status_text = 'HADIR';
                                } elseif ($p['status_kehadiran'] == 'Sakit') {
                                    $status_class = 'text-sakit';
                                    $status_text = 'SAKIT';
                                } elseif ($p['status_kehadiran'] == 'Izin') {
                                    $status_class = 'text-izin';
                                    $status_text = 'IZIN';
                                } elseif ($p['status_kehadiran'] == 'Alfa') {
                                    $status_class = 'text-alpha';
                                    $status_text = 'ALFA';
                                }
                            }
                            ?>
                            <tr>
                                <td class="pertemuan-number"><?= $i ?></td>
                                <td>
                                    <?= $display_date ?><br>
                                    <small class="text-muted"><?= $display_time ?></small>
                                </td>
                                <td class="fw-bold <?= $status_class ?>"><?= $status_text ?></td>
                                <td class="text-center">
                                    <div class="d-inline-flex flex-column gap-2">
                                        <?php if ($p): ?>
                                            <?php if ($status_text == 'HADIR'): ?>
                                                <button class="btn btn-primary btn-sm fw-bold rounded-pill action-button">Berita
                                                    Acara</button>
                                            <?php elseif ($status_text == 'SAKIT' || $status_text == 'IZIN'): ?>
                                                <button class="btn btn-primary btn-sm fw-bold rounded-pill action-button">Lihat
                                                    Surat</button>
                                            <?php elseif ($status_text == '-'): ?>
                                                <span class="text-muted small">Belum Presensi</span>
                                            <?php endif; ?>
                                            <button
                                                class="btn btn-outline-primary btn-sm fw-bold rounded-pill action-button">Catatan</button>
                                        <?php else: ?>
                                            <!-- Button Izin untuk Pertemuan Belum Terlaksana (Null) -->
                                            <button class="btn btn-primary btn-sm fw-bold rounded-pill action-button"
                                                data-bs-toggle="modal" data-bs-target="#izinModal"
                                                onclick="setIzinValues('', '<?= $jadwal_id ?>', '<?= $i ?>', '<?= date('Y-m-d', strtotime($display_date)) ?>')">
                                                Izin
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </div>

    <!-- MODAL IZIN -->
    <div class="modal fade" id="izinModal" tabindex="-1" aria-labelledby="izinModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="izinModalLabel">Pilih Alasan Izin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center pt-4 pb-5">
                    <p class="text-muted mb-4">Silakan pilih jenis izin yang ingin diajukan.</p>

                    <div class="d-flex justify-content-center gap-3">
                        <button class="btn btn-danger btn-lg px-4 rounded-4" onclick="triggerUpload('Sakit')">
                            <i class="bi bi-thermometer-half me-2"></i>Izin Sakit
                        </button>
                        <button class="btn btn-warning btn-lg px-4 rounded-4 text-white"
                            onclick="triggerUpload('Kegiatan')">
                            <i class="bi bi-activity me-2"></i>Izin Kegiatan
                        </button>
                    </div>

                    <!-- Hidden Form -->
                    <form id="formIzin" action="functions/submit_izin.php" method="POST" enctype="multipart/form-data"
                        class="d-none">
                        <input type="hidden" name="pertemuan_id" id="inputPertemuanId">
                        <input type="hidden" name="jadwal_id" id="inputJadwalId" value="<?= $jadwal_id ?>">
                        <input type="hidden" name="pertemuan_ke" id="inputPertemuanKe">
                        <input type="hidden" name="tanggal" id="inputTanggal">
                        <input type="hidden" name="jenis_izin" id="inputJenisIzin">
                        <input type="file" name="bukti" id="inputBukti" accept="image/*,.pdf"
                            onchange="submitIzinForm()">
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script>
        function setIzinValues(pertemuanId, jadwalId, pertemuanKe, tanggal) {
            document.getElementById('inputPertemuanId').value = pertemuanId;
            document.getElementById('inputPertemuanKe').value = pertemuanKe;
            document.getElementById('inputTanggal').value = tanggal;
            // jadwalId already set in php value or can be set here
            if (jadwalId) document.getElementById('inputJadwalId').value = jadwalId;
        }

        function triggerUpload(jenis) {
            document.getElementById('inputJenisIzin').value = jenis;
            // Trigger file explorer
            document.getElementById('inputBukti').click();
        }

        function submitIzinForm() {
            const fileInput = document.getElementById('inputBukti');
            if (fileInput.files.length > 0) {
                // Optional: Show loading state or confirm
                document.getElementById('formIzin').submit();
            }
        }
    </script>
</body>

</html>