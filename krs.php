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
if (isset($_GET['success']) && $_GET['success'] === 'ambil') {
    $swalType = 'success';
    $swalTitle = 'Berhasil';
    $swalText = 'Mata kuliah berhasil ditambahkan ke KRS.';
}
if (isset($_GET['error'])) {
    $swalType = 'error';
    $swalTitle = 'Gagal';
    $map = [
      'exists' => 'Mata kuliah ini sudah ada di KRS.',
      'invalid' => 'Data kelas tidak valid.',
      'full' => 'Kelas sudah penuh.',
      'failed' => 'Gagal mengambil mata kuliah.'
    ];
    $swalText = $map[$_GET['error']] ?? 'Terjadi kesalahan.';
}

$allKelas = mysqli_query($conn, "
SELECT 
    kk.id,
    mk.kode,
    mk.nama_mk,
    kk.kelas,
    mk.sks,
    kk.dosen_pengajar,
    mk.program_studi,
    kk.peserta_terisi,
    kk.kapasitas,
    kk.waktu
FROM kelas_kuliah kk
JOIN mata_kuliah mk ON kk.mata_kuliah_id = mk.id
ORDER BY mk.kode, kk.kelas
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>KRS - Portal Akademik Yonsei</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
  <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div id="swal-data" data-type="<?= htmlspecialchars($swalType) ?>" data-title="<?= htmlspecialchars($swalTitle) ?>" data-text="<?= htmlspecialchars($swalText) ?>"></div>
<div class="container-fluid">
  <div class="row">
    <?php include 'partials/sidebar.php'; ?>
    <main class="col-lg-10 p-4 main-panel">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
              <h4 class="mb-1">Jadwal Reguler KRS</h4>
              <small class="text-muted">Tampilan data menggunakan DataTables.net dengan fitur pencarian, pagination, dan export.</small>
            </div>
            <span class="badge badge-soft">DataTables</span>
          </div>
          <div class="table-responsive">
            <table id="krsTable" class="table table-bordered table-striped align-middle">
              <thead>
                <tr>
                  <th>Kode</th>
                  <th>Nama Mata Kuliah</th>
                  <th>Kelas</th>
                  <th>SKS</th>
                  <th>Dosen</th>
                  <th>Program Studi</th>
                  <th>Kapasitas</th>
                  <th>Waktu</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php while($row = mysqli_fetch_assoc($allKelas)): ?>
                <tr>
                  <td><?= htmlspecialchars($row['kode']) ?></td>
                  <td><?= htmlspecialchars($row['nama_mk']) ?></td>
                  <td><?= htmlspecialchars($row['kelas']) ?></td>
                  <td><?= htmlspecialchars($row['sks']) ?></td>
                  <td><?= htmlspecialchars($row['dosen_pengajar']) ?></td>
                  <td><?= htmlspecialchars($row['program_studi']) ?></td>
                  <td><?= htmlspecialchars($row['peserta_terisi']) ?> / <?= htmlspecialchars($row['kapasitas']) ?></td>
                  <td><?= htmlspecialchars($row['waktu']) ?></td>
                  <td>
                    <form action="php/ambil_krs.php" method="POST" onsubmit="return confirmAmbilKrs(event, this)">
                      <input type="hidden" name="kelas_kuliah_id" value="<?= (int)$row['id'] ?>">
                      <button type="submit" class="btn btn-primary btn-sm">Ambil</button>
                    </form>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
