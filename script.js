// Ambil semua tombol izin
document.querySelectorAll(".izin-btn-trigger").forEach(function (btn) {
  btn.addEventListener("click", function () {
    // Saat salah satu tombol izin diklik, tampilkan modal
    const izinModal = new bootstrap.Modal(document.getElementById("izinModal"));
    izinModal.show();

    // Simpan referensi tombol izin yang diklik (kalau nanti perlu)
    document.getElementById("izinModal").setAttribute("data-source-btn", this.dataset.rowId || "");
  });
});

// Event listener untuk tombol di dalam modal (izin sakit / kegiatan)
document.querySelectorAll("#izinModal .izin-btn").forEach(function (button) {
  button.addEventListener("click", function () {
    const alasan = this.getAttribute("data-type");

    // Tutup modal
    const izinModal = bootstrap.Modal.getInstance(document.getElementById("izinModal"));
    izinModal.hide();

    // Setelah modal tertutup, buka jendela file explorer
    const inputFile = document.createElement("input");
    inputFile.type = "file";
    inputFile.accept = ".jpg,.jpeg,.png,.pdf";
    inputFile.onchange = function () {
      const file = this.files[0];
      if (file) {
        alert(`File ${file.name} diunggah untuk izin ${alasan}`);
      }
    };
    inputFile.click();
  });
});


  document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();

    // Simulasi login sederhana
    if (username === 'mahasiswa' && password === '123') {
      window.location.href = 'beranda.php';
    }
      else if (username === 'dosen' && password === '123') {
      window.location.href = 'berandaDosen.php'; // Dosen
    } 
      else if (username === 'admin' && password === '123') {
      window.location.href = 'berandaAdmin.php'; // Dosen
    }
    else {
      alert('Username atau password salah!');
    }
  });
