<?php
$swalType = '';
$swalTitle = '';
$swalText = '';

if (isset($_GET['error'])) {
    $swalType = 'error';
    $swalTitle = 'Login gagal';
    if ($_GET['error'] === 'empty') $swalText = 'Email dan password wajib diisi.';
    elseif ($_GET['error'] === 'login') $swalText = 'Email atau password salah.';
    elseif ($_GET['error'] === 'unauthorized') $swalText = 'Silakan login terlebih dahulu.';
    else $swalText = 'Terjadi kesalahan saat login.';
}
if (isset($_GET['success'])) {
    $swalType = 'success';
    if ($_GET['success'] === 'register') {
        $swalTitle = 'Registrasi berhasil';
        $swalText = 'Akun berhasil dibuat. Silakan login.';
    } elseif ($_GET['success'] === 'logout') {
        $swalTitle = 'Logout berhasil';
        $swalText = 'Anda telah keluar dari sistem.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Portal Akademik Yonsei</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<div id="swal-data" data-type="<?= htmlspecialchars($swalType) ?>" data-title="<?= htmlspecialchars($swalTitle) ?>" data-text="<?= htmlspecialchars($swalText) ?>"></div>
  <main class="container-fluid min-vh-100">
    <div class="row min-vh-100">
      <div class="col-lg-7 d-none d-lg-block auth-hero" style="background-image:url('assets/images/login-bg.jpg');">
        <div class="auth-overlay"></div>
        <div class="auth-hero-content">
          <img src="assets/images/yonsei-logo.png" alt="Yonsei" class="hero-logo">
          <h1>Portal Akademik Yonsei</h1>
          <p>Login untuk mengakses profil mahasiswa, dashboard akademik, KRS, dan kalender pendidikan yang sudah terintegrasi dengan database MySQL.</p>
        </div>
      </div>
      <div class="col-lg-5 d-flex align-items-center justify-content-center p-4 bg-white">
        <div class="auth-card shadow-lg rounded-4 p-4 p-md-5 w-100">
          <div class="text-center mb-4">
            <h2 class="fw-bold mb-2">Login Mahasiswa</h2>
            <p class="text-muted mb-0">Masukkan akun yang sudah terdaftar.</p>
          </div>
          <form action="php/login_process.php" method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control form-control-lg" placeholder="contoh@mail.com" required>
              <div class="invalid-feedback">Email wajib diisi.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control form-control-lg" placeholder="Masukkan password" required>
              <div class="invalid-feedback">Password wajib diisi.</div>
            </div>
            <button class="btn btn-primary w-100 btn-lg">Login</button>
          </form>
          <div class="mt-4 text-center">
            <span class="text-muted">Belum punya akun?</span>
            <a href="register.php" class="fw-semibold text-decoration-none">Daftar di sini</a>
          </div>
          <div class="demo-box mt-4">
            <small class="d-block"><strong>Akun demo</strong></small>
            <small>Email: gaida@example.com</small><br>
            <small>Password: password123</small>
          </div>
        </div>
      </div>
    </div>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="assets/js/app.js"></script>
</body>
</html>
