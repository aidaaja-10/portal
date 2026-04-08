<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$nim = trim($_POST['nim'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$konfirmasi = $_POST['konfirmasi_password'] ?? '';
$gender = trim($_POST['gender'] ?? '');
$prodi = trim($_POST['prodi'] ?? 'Sistem Informasi');
$fakultas = trim($_POST['fakultas'] ?? 'Fakultas Teknik');

if ($nama === '' || $nim === '' || $email === '' || $username === '' || $password === '' || $gender === '') {
    header('Location: ../register.php?error=empty');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../register.php?error=email');
    exit;
}

if ($password !== $konfirmasi) {
    header('Location: ../register.php?error=match');
    exit;
}

$cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE email = ? OR username = ? OR nim = ?');
mysqli_stmt_bind_param($cek, 'sss', $email, $username, $nim);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);
if (mysqli_stmt_num_rows($cek) > 0) {
    header('Location: ../register.php?error=exists');
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, 'INSERT INTO users (nama, nim, email, username, password, gender, prodi, fakultas, semester, ipk, total_sks, status_akademik, dosen_wali, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, 0.00, 0, "Aktif", "Dr. Kim Hana", "default-profile.png")');
mysqli_stmt_bind_param($stmt, 'ssssssss', $nama, $nim, $email, $username, $passwordHash, $gender, $prodi, $fakultas);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../index.php?success=register');
    exit;
}

header('Location: ../register.php?error=failed');
exit;
?>
