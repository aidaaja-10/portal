<?php
include 'php/auth_check.php';
include 'php/db.php';

$user_id = (int)$_SESSION['user_id'];
$stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$data = mysqli_query($conn, 'SELECT * FROM kalender_akademik ORDER BY tanggal ASC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kalender Akademik - Portal Akademik Yonsei</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container-fluid">
  <div class="row">
    <?php include 'partials/sidebar.php'; ?>
    <main class="col-lg-10 p-4 main-panel">
      <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Kalender Akademik</h4>
            <span class="badge badge-soft">Agenda</span>
          </div>
          <?php while($row = mysqli_fetch_assoc($data)): ?>
            <div class="timeline-item">
              <strong><?= htmlspecialchars($row['judul']) ?></strong><br>
              <small><?= htmlspecialchars($row['tanggal']) ?> | <?= htmlspecialchars($row['kategori']) ?></small>
              <div><?= htmlspecialchars($row['deskripsi']) ?></div>
            </div>
          <?php endwhile; ?>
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
