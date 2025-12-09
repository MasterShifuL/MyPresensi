<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: Login.php');
    exit;
}

// Fetch data dosen
$query = "SELECT * FROM dosen ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Hitung Statistik
$total_dosen = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM dosen"));
$aktif_dosen = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM dosen WHERE status='Aktif'"));
$nonaktif_dosen = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM dosen WHERE status='Non-Aktif'"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dosen - MyPresensi</title>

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
                    <a href="kelolaDosen.php" class="nav-link active">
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
                <h4 class="fw-normal">Manajemen Data</h4>
                <h1 class="display-6 fw-bold">Kelola Dosen</h1>
                <p class="text-white-50 mb-0">Kelola data dosen, tambah, edit, dan hapus data dosen</p>
            </div>

            <!-- STATISTIK DOSEN -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="info-card p-3 rounded-4" style="background-color: #0d6efd;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Total Dosen</p>
                                <h3 class="fw-bold mb-0"><?= number_format($total_dosen) ?></h3>
                            </div>
                            <i class="bi bi-person-badge-fill" style="font-size: 2rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card p-3 rounded-4" style="background-color: #198754;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Dosen Aktif</p>
                                <h3 class="fw-bold mb-0"><?= number_format($aktif_dosen) ?></h3>
                            </div>
                            <i class="bi bi-check-circle-fill" style="font-size: 2rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-card p-3 rounded-4" style="background-color: #dc3545;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Non-Aktif</p>
                                <h3 class="fw-bold mb-0"><?= number_format($nonaktif_dosen) ?></h3>
                            </div>
                            <i class="bi bi-x-circle-fill" style="font-size: 2rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SEARCH & ADD BUTTON -->
            <div class="card p-4 rounded-4 mb-4" style="background-color: #ffffff;">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" id="searchDosen"
                                placeholder="Cari dosen berdasarkan nama, NIDN, atau program studi...">
                        </div>
                    </div>
                    <div class="col-md-4 text-end mt-3 mt-md-0">
                        <button class="btn btn-primary fw-bold px-4" data-bs-toggle="modal"
                            data-bs-target="#tambahDosenModal">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Dosen
                        </button>
                    </div>
                </div>
            </div>

            <!-- TABEL DOSEN -->
            <div class="card p-4 rounded-4" style="background-color: #ffffff;">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-table me-2"></i>Daftar Dosen
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>NIDN</th>
                                <th>Nama Lengkap</th>
                                <th>Gelar</th>
                                <th>Program Studi</th>
                                <th>Email</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelDosen">
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($result)):
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td class="fw-bold"><?= $row['nidn'] ?></td>
                                    <td><?= $row['nama_lengkap'] ?></td>
                                    <td><?= $row['gelar_depan'] . ' ' . $row['gelar_belakang'] ?></td>
                                    <td><?= $row['program_studi'] ?></td>
                                    <td><?= $row['email'] ?></td>
                                    <td class="text-center">
                                        <?php
                                        $badge_color = 'bg-success';
                                        if ($row['status'] == 'Non-Aktif')
                                            $badge_color = 'bg-danger';
                                        ?>
                                        <span class="badge <?= $badge_color ?>"><?= $row['status'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary me-1 btn-edit" title="Edit"
                                            data-bs-toggle="modal" data-bs-target="#editDosenModal"
                                            data-id="<?= $row['dosen_id'] ?>" data-nidn="<?= $row['nidn'] ?>"
                                            data-nama="<?= $row['nama_lengkap'] ?>"
                                            data-gelardepan="<?= $row['gelar_depan'] ?>"
                                            data-gelarbelakang="<?= $row['gelar_belakang'] ?>"
                                            data-email="<?= $row['email'] ?>" data-telepon="<?= $row['no_telepon'] ?>"
                                            data-prodi="<?= $row['program_studi'] ?>"
                                            data-pendidikan="<?= $row['pendidikan_terakhir'] ?>"
                                            data-jabatan="<?= $row['jabatan_fungsional'] ?>"
                                            data-status="<?= $row['status'] ?>" data-alamat="<?= $row['alamat'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        <a href="functions/delete_dosen.php?id=<?= $row['dosen_id'] ?>"
                                            class="btn btn-sm btn-outline-danger" title="Hapus"
                                            onclick="return confirm('Yakin ingin menghapus data ini? Akun login juga akan terhapus.')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <!-- MODAL TAMBAH DOSEN -->
    <div class="modal fade" id="tambahDosenModal" tabindex="-1" aria-labelledby="tambahDosenLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-white rounded-4 border border-primary">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="tambahDosenLabel">
                        <i class="bi bi-person-plus-fill me-2"></i>Tambah Dosen Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formTambahDosen" action="functions/add_dosen.php" method="POST">
                        <div class="alert alert-info small mb-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Akun login akan otomatis dibuat dengan Username dan Password di bawah ini.
                        </div>

                        <!-- AKUN LOGIN SECTION -->
                        <h6 class="text-primary fw-bold mb-3 border-bottom border-secondary pb-2">1. Buat Akun Login
                        </h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Buat username unik"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Buat password"
                                    required>
                            </div>
                        </div>

                        <!-- BIODATA SECTION -->
                        <h6 class="text-primary fw-bold mb-3 border-bottom border-secondary pb-2">2. Biodata Dosen</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NIDN</label>
                                <input type="text" name="nidn" class="form-control" placeholder="Masukkan NIDN"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gelar Depan</label>
                                <input type="text" name="gelar_depan" class="form-control"
                                    placeholder="Contoh: Dr., Prof.">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gelar Belakang</label>
                                <input type="text" name="gelar_belakang" class="form-control"
                                    placeholder="Contoh: S.Kom., M.Kom." required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="email@univ.ac.id"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="tel" name="telepon" class="form-control" placeholder="08xxxxxxxxxx"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Program Studi</label>
                                <select class="form-select" name="prodi" required>
                                    <option value="">Pilih Program Studi</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Manajemen Informatika">Manajemen Informatika</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Non-Aktif">Non-Aktif</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pendidikan Terakhir</label>
                                <select class="form-select" name="pendidikan" required>
                                    <option value="">Pilih Pendidikan</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jabatan Fungsional</label>
                                <select class="form-select" name="jabatan">
                                    <option value="">Pilih Jabatan</option>
                                    <option value="Asisten Ahli">Asisten Ahli</option>
                                    <option value="Lektor">Lektor</option>
                                    <option value="Lektor Kepala">Lektor Kepala</option>
                                    <option value="Guru Besar">Guru Besar</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2"
                                    placeholder="Masukkan alamat lengkap"></textarea>
                            </div>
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

    <!-- MODAL EDIT DOSEN -->
    <div class="modal fade" id="editDosenModal" tabindex="-1" aria-labelledby="editDosenLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-white rounded-4 border border-warning">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="editDosenLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data Dosen
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formEditDosen" action="functions/edit_dosen.php" method="POST">
                        <input type="hidden" name="id" id="edit_id">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NIDN</label>
                                <input type="text" name="nidn" id="edit_nidn" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" id="edit_nama" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gelar Depan</label>
                                <input type="text" name="gelar_depan" id="edit_gelardepan" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Gelar Belakang</label>
                                <input type="text" name="gelar_belakang" id="edit_gelarbelakang" class="form-control"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" id="edit_email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="tel" name="telepon" id="edit_telepon" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Program Studi</label>
                                <select class="form-select" name="prodi" id="edit_prodi" required>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Manajemen Informatika">Manajemen Informatika</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="edit_status" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Non-Aktif">Non-Aktif</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pendidikan Terakhir</label>
                                <select class="form-select" name="pendidikan" id="edit_pendidikan" required>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Jabatan Fungsional</label>
                                <select class="form-select" name="jabatan" id="edit_jabatan">
                                    <option value="">Pilih Jabatan</option>
                                    <option value="Asisten Ahli">Asisten Ahli</option>
                                    <option value="Lektor">Lektor</option>
                                    <option value="Lektor Kepala">Lektor Kepala</option>
                                    <option value="Guru Besar">Guru Besar</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" id="edit_alamat" class="form-control" rows="2"></textarea>
                            </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality
        document.getElementById('searchDosen').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelDosen tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Edit Modal Population
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                document.getElementById('edit_id').value = this.getAttribute('data-id');
                document.getElementById('edit_nidn').value = this.getAttribute('data-nidn');
                document.getElementById('edit_nama').value = this.getAttribute('data-nama');
                document.getElementById('edit_gelardepan').value = this.getAttribute('data-gelardepan');
                document.getElementById('edit_gelarbelakang').value = this.getAttribute('data-gelarbelakang');
                document.getElementById('edit_email').value = this.getAttribute('data-email');
                document.getElementById('edit_telepon').value = this.getAttribute('data-telepon');
                document.getElementById('edit_prodi').value = this.getAttribute('data-prodi');
                document.getElementById('edit_pendidikan').value = this.getAttribute('data-pendidikan');
                document.getElementById('edit_jabatan').value = this.getAttribute('data-jabatan');
                document.getElementById('edit_status').value = this.getAttribute('data-status');
                document.getElementById('edit_alamat').value = this.getAttribute('data-alamat');
            });
        });
    </script>
</body>

</html>