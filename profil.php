<?php
include 'php/auth_check.php';
include 'php/db.php';

$user_id = (int)$_SESSION['user_id'];
$stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$swalType = '';
$swalTitle = '';
$swalText = '';
if (isset($_GET['success'])) {
    $swalType = 'success';
    if ($_GET['success'] === 'update') {
        $swalTitle = 'Profil diperbarui';
        $swalText = 'Data profil berhasil disimpan.';
    } elseif ($_GET['success'] === 'foto') {
        $swalTitle = 'Foto diperbarui';
        $swalText = 'Foto profil berhasil diupload.';
    }
}
if (isset($_GET['error'])) {
    $swalType = 'error';
    $swalTitle = 'Gagal';
    $map = [
        'empty' => 'Nama dan email wajib diisi.',
        'format' => 'Format foto harus jpg, jpeg, atau png.',
        'size' => 'Ukuran foto maksimal 2 MB.',
        'file' => 'Pilih file foto terlebih dahulu.',
        'upload' => 'Upload foto gagal.',
        'failed' => 'Gagal menyimpan data profil.'
    ];
    $swalText = $map[$_GET['error']] ?? 'Terjadi kesalahan.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil - Portal Akademik Yonsei</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="swal-data" data-type="<?= htmlspecialchars($swalType) ?>" data-title="<?= htmlspecialchars($swalTitle) ?>" data-text="<?= htmlspecialchars($swalText) ?>"></div>
<div class="container-fluid">
  <div class="row">
    <?php include 'partials/sidebar.php'; ?>
    <main class="col-lg-10 p-4 main-panel">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card border-0 shadow-sm text-center h-100">
            <div class="card-body p-4">
              <img src="uploads/profile/<?= htmlspecialchars($user['foto'] ?: 'default-profile.png') ?>" class="profile-large mb-3" alt="Foto profil">
              <h4><?= htmlspecialchars($user['nama']) ?></h4>
              <p class="text-muted mb-3"><?= htmlspecialchars($user['email']) ?></p>
              <form action="php/upload_foto.php" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="mb-3 text-start">
                  <label class="form-label">Upload Foto Profil</label>
                  <input type="file" name="foto" class="form-control" accept=".jpg,.jpeg,.png" required>
                  <div class="invalid-feedback">Pilih file foto.</div>
                </div>
                <button class="btn btn-primary w-100">Upload Foto</button>
              </form>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
              <h4 class="mb-3">Edit Profil</h4>
              <form action="php/update_profil.php" method="POST" class="needs-validation" novalidate>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" value="<?= htmlspecialchars($user['nim']) ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Program Studi</label>
                    <input type="text" name="prodi" class="form-control" value="<?= htmlspecialchars($user['prodi']) ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Fakultas</label>
                    <input type="text" name="fakultas" class="form-control" value="<?= htmlspecialchars($user['fakultas']) ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Semester</label>
                    <input type="number" name="semester" class="form-control" value="<?= htmlspecialchars($user['semester']) ?>">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">IPK</label>
                    <input type="number" step="0.01" name="ipk" class="form-control" value="<?= htmlspecialchars($user['ipk']) ?>">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Total SKS</label>
                    <input type="number" name="total_sks" class="form-control" value="<?= htmlspecialchars($user['total_sks']) ?>">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?= htmlspecialchars($user['no_hp']) ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Status Akademik</label>
                    <input type="text" name="status_akademik" class="form-control" value="<?= htmlspecialchars($user['status_akademik']) ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Dosen Wali</label>
                    <input type="text" name="dosen_wali" class="form-control" value="<?= htmlspecialchars($user['dosen_wali']) ?>">
                  </div>
                  <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($user['alamat']) ?></textarea>
                  </div>
                </div>
                <button class="btn btn-primary mt-4">Simpan Perubahan</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
