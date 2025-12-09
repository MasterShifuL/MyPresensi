<?php
session_start();

// Jika sudah login, redirect ke halaman sesuai role
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    switch ($_SESSION['role']) {
        case 'mahasiswa':
            header("Location: beranda.php");
            break;
        case 'dosen':
            header("Location: berandaDosen.php");
            break;
        case 'admin':
            header("Location: berandaAdmin.php");
            break;
    }
    exit;
}

// Proses Login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once 'functions/auth.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = login($username, $password);

    if ($result['status']) {
        // Redirect sesuai role
        switch ($result['role']) {
            case 'mahasiswa':
                header("Location: beranda.php");
                break;
            case 'dosen':
                header("Location: berandaDosen.php");
                break;
            case 'admin':
                header("Location: berandaAdmin.php");
                break;
        }
        exit;
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di MyPresensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body class="d-flex align-items-center justify-content-center">
    <div class="background-icons"></div>
    <main class="glass-card p-4 p-md-5 rounded-4 text-center text-light">
        <p class="text-white-50 fw-bold">MyPresensi</p>
        <h1 class="fw-bold mb-3">Selamat Datang di MyPresensi</h1>
        <p class="mb-4">Jangan Lupa Presensi Hari Ini!</p>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
            <button type="button" class="btn btn-primary btn-lg px-4 gap-3 fw-bold" data-bs-toggle="modal"
                data-bs-target="#loginModal">
                Login
            </button>
            <button type="button" class="btn btn-outline-light btn-lg px-4 fw-bold">Sign Up</button>
        </div>
    </main>

    <!-- Modal Login -->
    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Masuk ke MyPresensi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-bold">Login</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
