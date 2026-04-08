<?php
if (!isset($user)) {
    $user = [
        'nama' => $_SESSION['nama'] ?? 'Mahasiswa',
        'prodi' => 'Sistem Informasi',
        'foto' => $_SESSION['foto'] ?? 'default-profile.png'
    ];
}
?>
<aside class="col-lg-2 sidebar p-3">
  <div class="brand-box mb-4 text-center">
    <img src="assets/images/yonsei-logo.png" class="brand-logo mb-2" alt="Logo">
    <div class="brand-title">Portal Akademik</div>
    <div class="brand-subtitle">Yonsei University</div>
  </div>
  <div class="text-center mb-4">
    <img src="uploads/profile/<?= htmlspecialchars($user['foto'] ?: 'default-profile.png') ?>" class="profile-mini mb-2" alt="Foto profil">
    <h5 class="text-white mb-1"><?= htmlspecialchars($user['nama']) ?></h5>
    <small class="text-light"><?= htmlspecialchars($user['prodi'] ?? 'Sistem Informasi') ?></small>
  </div>
  <nav class="nav flex-column gap-2">
    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'profil.php' ? 'active' : '' ?>" href="profil.php">Profil</a>
    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'krs.php' ? 'active' : '' ?>" href="krs.php">KRS</a>
    <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'kalender.php' ? 'active' : '' ?>" href="kalender.php">Kalender Akademik</a>
    <a class="nav-link" href="#" onclick="confirmLogout('php/logout.php')">Logout</a>
  </nav>
</aside>
