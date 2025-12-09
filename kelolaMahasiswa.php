<?php
session_start();
require_once 'config/koneksi.php';

if (!isset($_SESSION['login'])) {
    header('Location: Login.php');
    exit;
}

// Fetch data mahasiswa
$query = "SELECT * FROM mahasiswa ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

// Hitung Statistik
$total_mhs = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mahasiswa"));
$aktif_mhs = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE status='Aktif'"));
$cuti_mhs = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE status='Cuti'"));
$nonaktif_mhs = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mahasiswa WHERE status='Non-Aktif'"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mahasiswa - MyPresensi</title>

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
                    <a href="kelolaMahasiswa.php" class="nav-link active">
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
                <h4 class="fw-normal">Manajemen Data</h4>
                <h1 class="display-6 fw-bold">Kelola Mahasiswa</h1>
                <p class="text-white-50 mb-0">Kelola data mahasiswa, tambah, edit, dan hapus data mahasiswa</p>
            </div>

            <!-- STATISTIK MAHASISWA -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="info-card p-3 rounded-4" style="background-color: #0d6efd;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Total Mahasiswa</p>
                                <h3 class="fw-bold mb-0"><?= number_format($total_mhs) ?></h3>
                            </div>
                            <i class="bi bi-people-fill" style="font-size: 2rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card p-3 rounded-4" style="background-color: #198754;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Mahasiswa Aktif</p>
                                <h3 class="fw-bold mb-0"><?= number_format($aktif_mhs) ?></h3>
                            </div>
                            <i class="bi bi-check-circle-fill" style="font-size: 2rem; opacity: 0.5;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card p-3 rounded-4" style="background-color: #ffc107;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Cuti</p>
                                <h3 class="fw-bold mb-0"><?= number_format($cuti_mhs) ?></h3>
                            </div>
                            <i class="bi bi-pause-circle-fill" style="font-size: 2rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="info-card p-3 rounded-4" style="background-color: #dc3545;">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <p class="mb-1 text-white-50 small">Non-Aktif</p>
                                <h3 class="fw-bold mb-0"><?= number_format($nonaktif_mhs) ?></h3>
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
                            <input type="text" class="form-control border-start-0" id="searchMahasiswa"
                                placeholder="Cari mahasiswa berdasarkan nama, NIM, atau kelas...">
                        </div>
                    </div>
                    <div class="col-md-4 text-end mt-3 mt-md-0">
                        <button class="btn btn-primary fw-bold px-4" data-bs-toggle="modal"
                            data-bs-target="#tambahMahasiswaModal">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Mahasiswa
                        </button>
                    </div>
                </div>
            </div>

            <!-- TABEL MAHASISWA -->
            <div class="card p-4 rounded-4" style="background-color: #ffffff;">
                <h5 class="fw-bold mb-3 text-dark">
                    <i class="bi bi-table me-2"></i>Daftar Mahasiswa
                </h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>NIM</th>
                                <th>Nama Lengkap</th>
                                <th>Program Studi</th>
                                <th>Kelas</th>
                                <th>Angkatan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tabelMahasiswa">
                            <?php 
                            $no = 1;
                            while($row = mysqli_fetch_assoc($result)): 
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-bold"><?= $row['nim'] ?></td>
                                <td><?= $row['nama_lengkap'] ?></td>
                                <td><?= $row['program_studi'] ?></td>
                                <td><?= $row['kelas'] ?></td>
                                <td><?= $row['angkatan'] ?></td>
                                <td class="text-center">
                                    <?php 
                                    $badge_color = 'bg-success';
                                    if($row['status'] == 'Cuti') $badge_color = 'bg-warning text-dark';
                                    if($row['status'] == 'Non-Aktif') $badge_color = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $badge_color ?>"><?= $row['status'] ?></span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary me-1 btn-edit" 
                                            title="Edit"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editMahasiswaModal"
                                            data-id="<?= $row['mahasiswa_id'] ?>"
                                            data-nim="<?= $row['nim'] ?>"
                                            data-nama="<?= $row['nama_lengkap'] ?>"
                                            data-email="<?= $row['email'] ?>"
                                            data-telepon="<?= $row['no_telepon'] ?>"
                                            data-prodi="<?= $row['program_studi'] ?>"
                                            data-kelas="<?= $row['kelas'] ?>"
                                            data-angkatan="<?= $row['angkatan'] ?>"
                                            data-status="<?= $row['status'] ?>"
                                            data-alamat="<?= $row['alamat'] ?>">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <a href="functions/delete_student.php?id=<?= $row['mahasiswa_id'] ?>" 
                                       class="btn btn-sm btn-outline-danger" 
                                       title="Hapus"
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

    <!-- MODAL TAMBAH MAHASISWA -->
    <div class="modal fade" id="tambahMahasiswaModal" tabindex="-1" aria-labelledby="tambahMahasiswaLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-white rounded-4 border border-primary">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="tambahMahasiswaLabel">
                        <i class="bi bi-person-plus-fill me-2"></i>Tambah Mahasiswa Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formTambahMahasiswa" action="functions/add_student.php" method="POST">
                        <div class="alert alert-info small mb-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Akun login akan otomatis dibuat dengan Username dan Password di bawah ini.
                        </div>
                        
                        <!-- AKUN LOGIN SECTION -->
                        <h6 class="text-primary fw-bold mb-3 border-bottom border-secondary pb-2">1. Buat Akun Login</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="Buat username unik" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Buat password" required>
                            </div>
                        </div>

                        <!-- BIODATA SECTION -->
                        <h6 class="text-primary fw-bold mb-3 border-bottom border-secondary pb-2">2. Biodata Mahasiswa</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NIM</label>
                                <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="tel" name="telepon" class="form-control" placeholder="08xxxxxxxxxx" required>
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
                                <label class="form-label">Kelas</label>
                                <input type="text" name="kelas" class="form-control" placeholder="Contoh: SI 2024 D" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Angkatan</label>
                                <select class="form-select" name="angkatan" required>
                                    <option value="">Pilih Angkatan</option>
                                    <option value="2024">2024</option>
                                    <option value="2023">2023</option>
                                    <option value="2022">2022</option>
                                    <option value="2021">2021</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Cuti">Cuti</option>
                                    <option value="Non-Aktif">Non-Aktif</option>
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

    <!-- MODAL EDIT MAHASISWA -->
    <div class="modal fade" id="editMahasiswaModal" tabindex="-1" aria-labelledby="editMahasiswaLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content bg-dark text-white rounded-4 border border-warning">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="editMahasiswaLabel">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data Mahasiswa
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formEditMahasiswa" action="functions/edit_student.php" method="POST">
                        <input type="hidden" name="id" id="edit_id">
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NIM</label>
                                <input type="text" name="nim" id="edit_nim" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" id="edit_nama" class="form-control" required>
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
                                <label class="form-label">Kelas</label>
                                <input type="text" name="kelas" id="edit_kelas" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Angkatan</label>
                                <select class="form-select" name="angkatan" id="edit_angkatan" required>
                                    <option value="2024">2024</option>
                                    <option value="2023">2023</option>
                                    <option value="2022">2022</option>
                                    <option value="2021">2021</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select class="form-select" name="status" id="edit_status" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Cuti">Cuti</option>
                                    <option value="Non-Aktif">Non-Aktif</option>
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
        document.getElementById('searchMahasiswa').addEventListener('input', function (e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#tabelMahasiswa tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Edit Modal Population
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('edit_id').value = this.getAttribute('data-id');
                document.getElementById('edit_nim').value = this.getAttribute('data-nim');
                document.getElementById('edit_nama').value = this.getAttribute('data-nama');
                document.getElementById('edit_email').value = this.getAttribute('data-email');
                document.getElementById('edit_telepon').value = this.getAttribute('data-telepon');
                document.getElementById('edit_prodi').value = this.getAttribute('data-prodi');
                document.getElementById('edit_kelas').value = this.getAttribute('data-kelas');
                document.getElementById('edit_angkatan').value = this.getAttribute('data-angkatan');
                document.getElementById('edit_status').value = this.getAttribute('data-status');
                document.getElementById('edit_alamat').value = this.getAttribute('data-alamat');
            });
        });
    </script>
</body>

</html>