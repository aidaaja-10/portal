<?php
$swalType = '';
$swalTitle = '';
$swalText = '';
if (isset($_GET['error'])) {
    $swalType = 'error';
    $swalTitle = 'Registrasi gagal';
    $map = [
        'empty' => 'Semua field wajib diisi.',
        'email' => 'Format email tidak valid.',
        'match' => 'Konfirmasi password tidak sama.',
        'exists' => 'NIM, email, atau username sudah digunakan.',
        'failed' => 'Gagal menyimpan data.'
    ];
    $swalText = $map[$_GET['error']] ?? 'Terjadi kesalahan.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Portal Akademik Yonsei</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="register-page">
<div id="swal-data" data-type="<?= htmlspecialchars($swalType) ?>" data-title="<?= htmlspecialchars($swalTitle) ?>" data-text="<?= htmlspecialchars($swalText) ?>"></div>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
      <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header register-header text-center py-4 border-0">
          <img src="assets/images/yonsei-logo.png" alt="Yonsei" class="register-logo mb-3">
          <h2 class="fw-bold mb-1">Registrasi Mahasiswa</h2>
          <p class="mb-0 text-light-emphasis">Buat akun untuk masuk ke portal akademik.</p>
        </div>
        <div class="card-body p-4 p-md-5">
          <form action="php/register_process.php" method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
                <div class="invalid-feedback">Nama wajib diisi.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" required>
                <div class="invalid-feedback">NIM wajib diisi.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
                <div class="invalid-feedback">Email wajib diisi.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
                <div class="invalid-feedback">Username wajib diisi.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-select" required>
                  <option value="">Pilih</option>
                  <option>Laki-laki</option>
                  <option>Perempuan</option>
                </select>
                <div class="invalid-feedback">Pilih jenis kelamin.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Program Studi</label>
                <input type="text" name="prodi" class="form-control" value="Sistem Informasi" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Fakultas</label>
                <input type="text" name="fakultas" class="form-control" value="Fakultas Teknik" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required minlength="6">
                <div class="invalid-feedback">Password minimal 6 karakter.</div>
              </div>
              <div class="col-md-12">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="konfirmasi_password" class="form-control" required minlength="6">
                <div class="invalid-feedback">Konfirmasi password wajib diisi.</div>
              </div>
            </div>
            <button class="btn btn-primary w-100 mt-4 btn-lg">Daftar</button>
          </form>
          <p class="text-center mt-4 mb-0">Sudah punya akun? <a href="index.php" class="fw-semibold text-decoration-none">Login di sini</a></p>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
