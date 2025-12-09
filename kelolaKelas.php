<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: Login.php');
    exit;
}

// Fetch data kelas
$query = "SELECT * FROM kelas ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Fetch data mata kuliah
$query_matkul = "SELECT * FROM mata_kuliah ORDER BY semester ASC, nama_matkul ASC";
$result_matkul = mysqli_query($conn, $query_matkul);

// Fetch data dosen
$query_dosen = "SELECT * FROM dosen WHERE status='Aktif' ORDER BY nama_lengkap ASC";
$result_dosen = mysqli_query($conn, $query_dosen);

// Fetch data ruangan
$query_ruangan = "SELECT * FROM ruangan ORDER BY nama_ruangan ASC";
$result_ruangan = mysqli_query($conn, $query_ruangan);

// Fetch data jadwal
$query_jadwal = "SELECT j.*, mk.nama_matkul, mk.kode_matkul, mk.sks, d.nama_lengkap AS nama_dosen, k.nama_kelas, r.nama_ruangan 
                 FROM jadwal j
                 JOIN mata_kuliah mk ON j.matkul_id = mk.matkul_id
                 JOIN dosen d ON j.dosen_id = d.dosen_id
                 JOIN kelas k ON j.kelas_id = k.kelas_id
                 JOIN ruangan r ON j.ruangan_id = r.ruangan_id
                 ORDER BY FIELD(j.hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'), j.waktu_mulai ASC";
$result_jadwal = mysqli_query($conn, $query_jadwal);

// Hitung Statistik
$total_kelas = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM kelas"));
$total_matkul = mysqli_num_rows($result_matkul);
$total_ruang = mysqli_num_rows($result_ruangan);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kelas - MyPresensi</title>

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
                    <a href="berandaAdmin.php" class="nav-link">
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
                    <a href="kelolaKelas.php" class="nav-link active">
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
                <h4 class="fw-normal">Manajemen Data</h4>
                <h1 class="display-6 fw-bold">Kelola Kelas & Mata Kuliah</h1>
                <p class="text-white-50 mb-0">Kelola data kelas, mata kuliah, dan jadwal perkuliahan</p>
            </div>

            <!-- STATISTIK KELAS -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="info-card p-3 rounded-4" style="background-color: #0d6efd;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Total Kelas</p>
                                <h3 class="fw-bold mb-0"><?= number_format($total_kelas) ?></h3>
                            </div>
                            <i class="bi bi-door-open-fill" style="font-size: 2rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card p-3 rounded-4" style="background-color: #198754;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Mata Kuliah</p>
                                <h3 class="fw-bold mb-0"><?= number_format($total_matkul) ?></h3>
                            </div>
                            <i class="bi bi-book-fill" style="font-size: 2rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card p-3 rounded-4" style="background-color: #ffc107;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Ruang Kuliah</p>
                                <h3 class="fw-bold mb-0"><?= number_format($total_ruang) ?></h3>
                            </div>
                            <i class="bi bi-building" style="font-size: 2rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB NAVIGATION -->
            <ul class="nav nav-tabs mb-4" id="kelasTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="kelas-tab" data-bs-toggle="tab" data-bs-target="#kelas"
                        type="button" role="tab">
                        <i class="bi bi-door-open me-2"></i>Daftar Kelas
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="matkul-tab" data-bs-toggle="tab" data-bs-target="#matkul" type="button"
                        role="tab">
                        <i class="bi bi-book me-2"></i>Mata Kuliah
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="jadwal-tab" data-bs-toggle="tab" data-bs-target="#jadwal" type="button"
                        role="tab">
                        <i class="bi bi-calendar-week me-2"></i>Jadwal
                    </button>
                </li>
            </ul>

            <!-- TAB CONTENT -->
            <div class="tab-content" id="kelasTabContent">

                <!-- TAB KELAS -->
                <div class="tab-pane fade show active" id="kelas" role="tabpanel">

                    <!-- SEARCH & ADD BUTTON -->
                    <div class="card p-4 rounded-4 mb-4" style="background-color: #ffffff;">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0" id="searchKelas"
                                        placeholder="Cari kelas berdasarkan nama kelas atau program studi...">
                                </div>
                            </div>
                            <div class="col-md-4 text-end mt-3 mt-md-0">
                                <button class="btn btn-primary fw-bold px-4" data-bs-toggle="modal"
                                    data-bs-target="#tambahKelasModal">
                                    <i class="bi bi-plus-circle me-2"></i>Tambah Kelas
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- TABEL KELAS -->
                    <div class="card p-4 rounded-4" style="background-color: #ffffff;">
                        <h5 class="fw-bold mb-3 text-dark">
                            <i class="bi bi-table me-2"></i>Daftar Kelas
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Kelas</th>
                                        <th>Nama Kelas</th>
                                        <th>Program Studi</th>
                                        <th>Angkatan</th>
                                        <th class="text-center">Jumlah Mahasiswa</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelKelas">
                                    <?php
                                    $no = 1;
                                    mysqli_data_seek($result, 0);
                                    while ($row = mysqli_fetch_assoc($result)):
                                        ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td class="fw-bold"><?= $row['kode_kelas'] ?></td>
                                            <td><?= $row['nama_kelas'] ?></td>
                                            <td><?= $row['program_studi'] ?></td>
                                            <td><?= $row['angkatan'] ?></td>
                                            <td class="text-center"><?= $row['jumlah_mahasiswa'] ?></td>
                                            <td class="text-center">
                                                <button class="btn btn-sm btn-outline-primary me-1 btn-edit-kelas"
                                                    title="Edit" data-bs-toggle="modal" data-bs-target="#editKelasModal"
                                                    data-id="<?= $row['kelas_id'] ?>" data-kode="<?= $row['kode_kelas'] ?>"
                                                    data-nama="<?= $row['nama_kelas'] ?>"
                                                    data-prodi="<?= $row['program_studi'] ?>"
                                                    data-angkatan="<?= $row['angkatan'] ?>">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                                <a href="functions/delete_kelas.php?id=<?= $row['kelas_id'] ?>"
                                                    class="btn btn-sm btn-outline-danger" title="Hapus"
                                                    onclick="return confirm('Yakin ingin menghapus kelas ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB MATA KULIAH -->
                <div class="tab-pane fade" id="matkul" role="tabpanel">

                    <!-- SEARCH & ADD BUTTON -->
                    <div class="card p-4 rounded-4 mb-4" style="background-color: #ffffff;">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0" id="searchMatkul"
                                        placeholder="Cari mata kuliah berdasarkan kode atau nama...">
                                </div>
                            </div>
                            <div class="col-md-4 text-end mt-3 mt-md-0">
                                <button class="btn btn-primary fw-bold px-4" data-bs-toggle="modal"
                                    data-bs-target="#tambahMatkulModal">
                                    <i class="bi bi-plus-circle me-2"></i>Tambah Mata Kuliah
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- TABEL MATA KULIAH -->
                    <div class="card p-4 rounded-4" style="background-color: #ffffff;">
                        <h5 class="fw-bold mb-3 text-dark">
                            <i class="bi bi-table me-2"></i>Daftar Mata Kuliah
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode MK</th>
                                        <th>Nama Mata Kuliah</th>
                                        <th class="text-center">SKS</th>
                                        <th>Program Studi</th>
                                        <th class="text-center">Semester</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelMatkul">
                                    <?php 
                                    $no_mk = 1;
                                    mysqli_data_seek($result_matkul, 0); // Reset pointer
                                    while($row = mysqli_fetch_assoc($result_matkul)): 
                                    ?>
                                    <tr>
                                        <td><?= $no_mk++ ?></td>
                                        <td class="fw-bold"><?= $row['kode_matkul'] ?></td>
                                        <td><?= $row['nama_matkul'] ?></td>
                                        <td class="text-center"><?= $row['sks'] ?></td>
                                        <td><?= $row['program_studi'] ?></td>
                                        <td class="text-center"><?= $row['semester'] ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1 btn-edit-matkul" 
                                                    title="Edit"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editMatkulModal"
                                                    data-id="<?= $row['matkul_id'] ?>"
                                                    data-kode="<?= $row['kode_matkul'] ?>"
                                                    data-nama="<?= $row['nama_matkul'] ?>"
                                                    data-sks="<?= $row['sks'] ?>"
                                                    data-prodi="<?= $row['program_studi'] ?>"
                                                    data-semester="<?= $row['semester'] ?>"
                                                    data-deskripsi="<?= $row['deskripsi'] ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <a href="functions/delete_matkul.php?id=<?= $row['matkul_id'] ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               title="Hapus"
                                               onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB JADWAL -->
                <div class="tab-pane fade" id="jadwal" role="tabpanel">
                    
                    <!-- SEARCH & ADD BUTTON -->
                    <div class="card p-4 rounded-4 mb-4" style="background-color: #ffffff;">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0" id="searchJadwal"
                                        placeholder="Cari jadwal berdasarkan kelas, dosen, atau mata kuliah...">
                                </div>
                            </div>
                            <div class="col-md-4 text-end mt-3 mt-md-0">
                                <button class="btn btn-primary fw-bold px-4" data-bs-toggle="modal"
                                    data-bs-target="#tambahJadwalModal">
                                    <i class="bi bi-plus-circle me-2"></i>Tambah Jadwal
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- TABEL JADWAL -->
                    <div class="card p-4 rounded-4" style="background-color: #ffffff;">
                        <h5 class="fw-bold mb-3 text-dark">
                            <i class="bi bi-table me-2"></i>Daftar Jadwal Perkuliahan
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Hari</th>
                                        <th>Waktu</th>
                                        <th>Kelas</th>
                                        <th>Mata Kuliah</th>
                                        <th>Dosen</th>
                                        <th>Ruangan</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="tabelJadwal">
                                    <?php 
                                    while($row = mysqli_fetch_assoc($result_jadwal)): 
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?= $row['hari'] ?></td>
                                        <td><?= date('H:i', strtotime($row['waktu_mulai'])) ?> - <?= date('H:i', strtotime($row['waktu_selesai'])) ?></td>
                                        <td><span class="badge bg-info text-dark"><?= $row['nama_kelas'] ?></span></td>
                                        <td>
                                            <div class="fw-bold"><?= $row['nama_matkul'] ?></div>
                                            <small class="text-muted"><?= $row['kode_matkul'] ?> (<?= $row['sks'] ?> SKS)</small>
                                        </td>
                                        <td><?= $row['nama_dosen'] ?></td>
                                        <td><?= $row['nama_ruangan'] ?></td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary me-1 btn-edit-jadwal" 
                                                    title="Edit"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editJadwalModal"
                                                    data-id="<?= $row['jadwal_id'] ?>"
                                                    data-matkul="<?= $row['matkul_id'] ?>"
                                                    data-dosen="<?= $row['dosen_id'] ?>"
                                                    data-kelas="<?= $row['kelas_id'] ?>"
                                                    data-ruangan="<?= $row['ruangan_id'] ?>"
                                                    data-hari="<?= $row['hari'] ?>"
                                                    data-mulai="<?= $row['waktu_mulai'] ?>"
                                                    data-selesai="<?= $row['waktu_selesai'] ?>"
                                                    data-semester="<?= $row['semester'] ?>"
                                                    data-tahun="<?= $row['tahun_ajaran'] ?>">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <a href="functions/delete_jadwal.php?id=<?= $row['jadwal_id'] ?>" 
                                               class="btn btn-sm btn-outline-danger" 
                                               title="Hapus"
                                               onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- MODAL TAMBAH KELAS -->
    <div class="modal fade" id="tambahKelasModal" tabindex="-1" aria-labelledby="tambahKelasLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white rounded-4 border border-primary">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="tambahKelasLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Kelas Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formTambahKelas" action="functions/add_kelas.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Kelas</label>
                            <input type="text" name="kode_kelas" class="form-control" placeholder="Contoh: SI-2024-A"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control"
                                placeholder="Contoh: Sistem Informasi 2024 A" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <select class="form-select" name="prodi" required>
                                <option value="">Pilih Program Studi</option>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Manajemen Informatika">Manajemen Informatika</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Angkatan</label>
                            <select class="form-select" name="angkatan" required>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                                <option value="2021">2021</option>
                            </select>
                        </div>

                        <div class="modal-footer border-0 mt-3 px-0 pb-0">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT KELAS -->
    <div class="modal fade" id="editKelasModal" tabindex="-1" aria-labelledby="editKelasLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white rounded-4 border border-warning">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="editKelasLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data Kelas
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formEditKelas" action="functions/edit_kelas.php" method="POST">
                        <input type="hidden" name="id" id="edit_id">

                        <div class="mb-3">
                            <label class="form-label">Kode Kelas</label>
                            <input type="text" name="kode_kelas" id="edit_kode" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Kelas</label>
                            <input type="text" name="nama_kelas" id="edit_nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <select class="form-select" name="prodi" id="edit_prodi" required>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Manajemen Informatika">Manajemen Informatika</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Angkatan</label>
                            <select class="form-select" name="angkatan" id="edit_angkatan" required>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                                <option value="2021">2021</option>
                            </select>
                        </div>

                        <div class="modal-footer border-0 mt-3 px-0 pb-0">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH MATA KULIAH -->
    <div class="modal fade" id="tambahMatkulModal" tabindex="-1" aria-labelledby="tambahMatkulLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white rounded-4 border border-primary">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="tambahMatkulLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Mata Kuliah
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="functions/add_matkul.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Kode Mata Kuliah</label>
                            <input type="text" name="kode_matkul" class="form-control" placeholder="Contoh: SI-101" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Mata Kuliah</label>
                            <input type="text" name="nama_matkul" class="form-control" placeholder="Contoh: Algoritma Pemrograman" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SKS</label>
                                <input type="number" name="sks" class="form-control" min="1" max="6" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester</label>
                                <input type="number" name="semester" class="form-control" min="1" max="8" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <select class="form-select" name="prodi" required>
                                <option value="">Pilih Program Studi</option>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Manajemen Informatika">Manajemen Informatika</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="modal-footer border-0 mt-3 px-0 pb-0">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT MATA KULIAH -->
    <div class="modal fade" id="editMatkulModal" tabindex="-1" aria-labelledby="editMatkulLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-dark text-white rounded-4 border border-warning">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="editMatkulLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Mata Kuliah
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="functions/edit_matkul.php" method="POST">
                        <input type="hidden" name="id" id="edit_matkul_id">
                        <div class="mb-3">
                            <label class="form-label">Kode Mata Kuliah</label>
                            <input type="text" name="kode_matkul" id="edit_matkul_kode" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Mata Kuliah</label>
                            <input type="text" name="nama_matkul" id="edit_matkul_nama" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">SKS</label>
                                <input type="number" name="sks" id="edit_matkul_sks" class="form-control" min="1" max="6" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester</label>
                                <input type="number" name="semester" id="edit_matkul_semester" class="form-control" min="1" max="8" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Program Studi</label>
                            <select class="form-select" name="prodi" id="edit_matkul_prodi" required>
                                <option value="Sistem Informasi">Sistem Informasi</option>
                                <option value="Teknik Informatika">Teknik Informatika</option>
                                <option value="Manajemen Informatika">Manajemen Informatika</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" id="edit_matkul_deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="modal-footer border-0 mt-3 px-0 pb-0">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH JADWAL -->
    <div class="modal fade" id="tambahJadwalModal" tabindex="-1" aria-labelledby="tambahJadwalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-white rounded-4 border border-primary">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="tambahJadwalLabel">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Jadwal Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="functions/add_jadwal.php" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelas</label>
                                <select class="form-select" name="kelas_id" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php 
                                    mysqli_data_seek($result, 0);
                                    while($k = mysqli_fetch_assoc($result)): ?>
                                        <option value="<?= $k['kelas_id'] ?>"><?= $k['nama_kelas'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mata Kuliah</label>
                                <select class="form-select" name="matkul_id" required>
                                    <option value="">Pilih Mata Kuliah</option>
                                    <?php 
                                    mysqli_data_seek($result_matkul, 0);
                                    while($m = mysqli_fetch_assoc($result_matkul)): ?>
                                        <option value="<?= $m['matkul_id'] ?>"><?= $m['kode_matkul'] ?> - <?= $m['nama_matkul'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Dosen Pengampu</label>
                                <select class="form-select" name="dosen_id" required>
                                    <option value="">Pilih Dosen</option>
                                    <?php 
                                    mysqli_data_seek($result_dosen, 0);
                                    while($d = mysqli_fetch_assoc($result_dosen)): ?>
                                        <option value="<?= $d['dosen_id'] ?>"><?= $d['nama_lengkap'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ruangan</label>
                                <select class="form-select" name="ruangan_id" required>
                                    <option value="">Pilih Ruangan</option>
                                    <?php 
                                    mysqli_data_seek($result_ruangan, 0);
                                    while($r = mysqli_fetch_assoc($result_ruangan)): ?>
                                        <option value="<?= $r['ruangan_id'] ?>"><?= $r['nama_ruangan'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Hari</label>
                                <select class="form-select" name="hari" required>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Waktu Mulai</label>
                                <input type="time" name="waktu_mulai" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Waktu Selesai</label>
                                <input type="time" name="waktu_selesai" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester</label>
                                <input type="text" name="semester" class="form-control" placeholder="Contoh: Ganjil 2024/2025" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" class="form-control" placeholder="Contoh: 2024/2025" required>
                            </div>
                        </div>

                        <div class="modal-footer border-0 mt-3 px-0 pb-0">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT JADWAL -->
    <div class="modal fade" id="editJadwalModal" tabindex="-1" aria-labelledby="editJadwalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-white rounded-4 border border-warning">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="editJadwalLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Jadwal
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="functions/edit_jadwal.php" method="POST">
                        <input type="hidden" name="id" id="edit_jadwal_id">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelas</label>
                                <select class="form-select" name="kelas_id" id="edit_jadwal_kelas" required>
                                    <option value="">Pilih Kelas</option>
                                    <?php 
                                    mysqli_data_seek($result, 0);
                                    while($k = mysqli_fetch_assoc($result)): ?>
                                        <option value="<?= $k['kelas_id'] ?>"><?= $k['nama_kelas'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mata Kuliah</label>
                                <select class="form-select" name="matkul_id" id="edit_jadwal_matkul" required>
                                    <option value="">Pilih Mata Kuliah</option>
                                    <?php 
                                    mysqli_data_seek($result_matkul, 0);
                                    while($m = mysqli_fetch_assoc($result_matkul)): ?>
                                        <option value="<?= $m['matkul_id'] ?>"><?= $m['kode_matkul'] ?> - <?= $m['nama_matkul'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Dosen Pengampu</label>
                                <select class="form-select" name="dosen_id" id="edit_jadwal_dosen" required>
                                    <option value="">Pilih Dosen</option>
                                    <?php 
                                    mysqli_data_seek($result_dosen, 0);
                                    while($d = mysqli_fetch_assoc($result_dosen)): ?>
                                        <option value="<?= $d['dosen_id'] ?>"><?= $d['nama_lengkap'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ruangan</label>
                                <select class="form-select" name="ruangan_id" id="edit_jadwal_ruangan" required>
                                    <option value="">Pilih Ruangan</option>
                                    <?php 
                                    mysqli_data_seek($result_ruangan, 0);
                                    while($r = mysqli_fetch_assoc($result_ruangan)): ?>
                                        <option value="<?= $r['ruangan_id'] ?>"><?= $r['nama_ruangan'] ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Hari</label>
                                <select class="form-select" name="hari" id="edit_jadwal_hari" required>
                                    <option value="Senin">Senin</option>
                                    <option value="Selasa">Selasa</option>
                                    <option value="Rabu">Rabu</option>
                                    <option value="Kamis">Kamis</option>
                                    <option value="Jumat">Jumat</option>
                                    <option value="Sabtu">Sabtu</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Waktu Mulai</label>
                                <input type="time" name="waktu_mulai" id="edit_jadwal_mulai" class="form-control" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Waktu Selesai</label>
                                <input type="time" name="waktu_selesai" id="edit_jadwal_selesai" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Semester</label>
                                <input type="text" name="semester" id="edit_jadwal_semester" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" id="edit_jadwal_tahun" class="form-control" required>
                            </div>
                        </div>

                        <div class="modal-footer border-0 mt-3 px-0 pb-0">
                            <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchKelas').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelKelas tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Edit Modal Population
        const editButtons = document.querySelectorAll('.btn-edit-kelas');
        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('edit_id').value = this.getAttribute('data-id');
                document.getElementById('edit_kode').value = this.getAttribute('data-kode');
                document.getElementById('edit_nama').value = this.getAttribute('data-nama');
                document.getElementById('edit_prodi').value = this.getAttribute('data-prodi');
                document.getElementById('edit_angkatan').value = this.getAttribute('data-angkatan');
            });
        });

        // Search Matkul
        document.getElementById('searchMatkul').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelMatkul tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Edit Matkul Modal Population
        const editMatkulButtons = document.querySelectorAll('.btn-edit-matkul');
        editMatkulButtons.forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('edit_matkul_id').value = this.getAttribute('data-id');
                document.getElementById('edit_matkul_kode').value = this.getAttribute('data-kode');
                document.getElementById('edit_matkul_nama').value = this.getAttribute('data-nama');
                document.getElementById('edit_matkul_sks').value = this.getAttribute('data-sks');
                document.getElementById('edit_matkul_semester').value = this.getAttribute('data-semester');
                document.getElementById('edit_matkul_prodi').value = this.getAttribute('data-prodi');
                document.getElementById('edit_matkul_deskripsi').value = this.getAttribute('data-deskripsi');
            });
        });

        // Search Jadwal
        document.getElementById('searchJadwal').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelJadwal tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Edit Jadwal Modal Population
        const editJadwalButtons = document.querySelectorAll('.btn-edit-jadwal');
        editJadwalButtons.forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('edit_jadwal_id').value = this.getAttribute('data-id');
                document.getElementById('edit_jadwal_kelas').value = this.getAttribute('data-kelas');
                document.getElementById('edit_jadwal_matkul').value = this.getAttribute('data-matkul');
                document.getElementById('edit_jadwal_dosen').value = this.getAttribute('data-dosen');
                document.getElementById('edit_jadwal_ruangan').value = this.getAttribute('data-ruangan');
                document.getElementById('edit_jadwal_hari').value = this.getAttribute('data-hari');
                document.getElementById('edit_jadwal_mulai').value = this.getAttribute('data-mulai');
                document.getElementById('edit_jadwal_selesai').value = this.getAttribute('data-selesai');
                document.getElementById('edit_jadwal_semester').value = this.getAttribute('data-semester');
                document.getElementById('edit_jadwal_tahun').value = this.getAttribute('data-tahun');
            });
        });
    </script>
</body>

</html>