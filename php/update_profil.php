<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php?error=unauthorized');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$prodi = trim($_POST['prodi'] ?? '');
$fakultas = trim($_POST['fakultas'] ?? '');
$semester = (int)($_POST['semester'] ?? 1);
$ipk = (float)($_POST['ipk'] ?? 0);
$total_sks = (int)($_POST['total_sks'] ?? 0);
$status_akademik = trim($_POST['status_akademik'] ?? 'Aktif');
$dosen_wali = trim($_POST['dosen_wali'] ?? '');
$no_hp = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');

if ($nama === '' || $email === '') {
    header('Location: ../profil.php?error=empty');
    exit;
}

$stmt = mysqli_prepare($conn, 'UPDATE users SET nama=?, email=?, nim=?, prodi=?, fakultas=?, semester=?, ipk=?, total_sks=?, status_akademik=?, dosen_wali=?, no_hp=?, alamat=? WHERE id=?');
mysqli_stmt_bind_param($stmt, 'sssssidiissssi', $nama, $email, $nim, $prodi, $fakultas, $semester, $ipk, $total_sks, $status_akademik, $dosen_wali, $no_hp, $alamat, $user_id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['nama'] = $nama;
    header('Location: ../profil.php?success=update');
    exit;
}

header('Location: ../profil.php?error=failed');
exit;
?>
