<?php
include 'php/auth_check.php';
include 'php/db.php';

$user_id = (int)$_SESSION['user_id'];

$stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$jadwal = mysqli_query($conn, 'SELECT * FROM kalender_akademik ORDER BY tanggal ASC LIMIT 5');

$totalKrsQuery = mysqli_query($conn, "
    SELECT COALESCE(SUM(mk.sks),0) AS total_sks_krs
    FROM krs_mahasiswa km
    JOIN kelas_kuliah kk ON km.kelas_kuliah_id = kk.id
    JOIN mata_kuliah mk ON kk.mata_kuliah_id = mk.id
    WHERE km.user_id = {$user_id}
");
$totalKrs = mysqli_fetch_assoc($totalKrsQuery);

$krsAktif = mysqli_query($conn, "
    SELECT mk.kode, mk.nama_mk, kk.kelas, mk.sks, kk.dosen_pengajar
    FROM krs_mahasiswa km
    JOIN kelas_kuliah kk ON km.kelas_kuliah_id = kk.id
    JOIN mata_kuliah mk ON kk.mata_kuliah_id = mk.id
    WHERE km.user_id = {$user_id}
    ORDER BY mk.kode ASC
    LIMIT 5
");

$nilai = mysqli_query($conn, "SELECT semester, ips, ipk FROM riwayat_nilai WHERE user_id = {$user_id} ORDER BY semester ASC");
$labels = [];
$ipsData = [];
$ipkData = [];
while ($row = mysqli_fetch_assoc($nilai)) {
    $labels[] = 'Semester ' . $row['semester'];
    $ipsData[] = (float)$row['ips'];
    $ipkData[] = (float)$row['ipk'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Portal Akademik Yonsei</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <?php include 'partials/sidebar.php'; ?>
    <main class="col-lg-10 p-4 main-panel">
      <div class="hero-box p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between gap-3 align-items-center">
          <div>
            <h2 class="mb-2">Selamat datang, <?= htmlspecialchars($user['nama']) ?></h2>
            <p class="mb-0">Dashboard ini menampilkan data mahasiswa, grafik nilai, KRS aktif, dan agenda akademik dari database MySQL.</p>
          </div>
          <span class="badge text-bg-light px-3 py-2 fs-6">Status: <?= htmlspecialchars($user['status_akademik']) ?></span>
        </div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-md-3"><div class="card dashboard-card border-0 shadow-sm"><div class="card-body"><p class="small text-muted mb-2">IPK</p><h3 class="mb-0"><?= htmlspecialchars($user['ipk']) ?></h3></div></div></div>
        <div class="col-md-3"><div class="card dashboard-card border-0 shadow-sm"><div class="card-body"><p class="small text-muted mb-2">Total SKS Profil</p><h3 class="mb-0"><?= htmlspecialchars($user['total_sks']) ?></h3></div></div></div>
        <div class="col-md-3"><div class="card dashboard-card border-0 shadow-sm"><div class="card-body"><p class="small text-muted mb-2">Semester</p><h3 class="mb-0"><?= htmlspecialchars($user['semester']) ?></h3></div></div></div>
        <div class="col-md-3"><div class="card dashboard-card border-0 shadow-sm"><div class="card-body"><p class="small text-muted mb-2">SKS KRS Aktif</p><h3 class="mb-0"><?= htmlspecialchars($totalKrs['total_sks_krs']) ?></h3></div></div></div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Grafik Perkembangan IPK</h5>
                <span class="badge badge-soft">Chart.js</span>
              </div>
              <canvas id="ipkChart" height="110"></canvas>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Grafik IPS</h5>
                <span class="badge badge-soft">Chart.js</span>
              </div>
              <canvas id="ipsChart" height="110"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-7">
          <div class="card border-0 shadow-sm">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Mata Kuliah Aktif</h5>
                <span class="badge badge-soft">KRS</span>
              </div>
              <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                  <thead>
                    <tr>
                      <th>Kode</th>
                      <th>Mata Kuliah</th>
                      <th>Kelas</th>
                      <th>SKS</th>
                      <th>Dosen</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php while($mk = mysqli_fetch_assoc($krsAktif)): ?>
                    <tr>
                      <td><?= htmlspecialchars($mk['kode']) ?></td>
                      <td><?= htmlspecialchars($mk['nama_mk']) ?></td>
                      <td><?= htmlspecialchars($mk['kelas']) ?></td>
                      <td><?= htmlspecialchars($mk['sks']) ?></td>
                      <td><?= htmlspecialchars($mk['dosen_pengajar']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Agenda Terdekat</h5>
                <span class="badge badge-soft">Kalender</span>
              </div>
              <?php while($row = mysqli_fetch_assoc($jadwal)): ?>
                <div class="timeline-item">
                  <strong><?= htmlspecialchars($row['judul']) ?></strong><br>
                  <small><?= htmlspecialchars($row['tanggal']) ?> | <?= htmlspecialchars($row['kategori']) ?></small>
                  <div><?= htmlspecialchars($row['deskripsi']) ?></div>
                </div>
              <?php endwhile; ?>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</div>
<script>
window.chartLabels = <?= json_encode($labels) ?>;
window.chartIPK = <?= json_encode($ipkData) ?>;
window.chartIPS = <?= json_encode($ipsData) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
