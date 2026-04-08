<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php?error=unauthorized');
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$kelas_kuliah_id = (int)($_POST['kelas_kuliah_id'] ?? 0);

if ($kelas_kuliah_id <= 0) {
    header('Location: ../krs.php?error=invalid');
    exit;
}

$cek = mysqli_prepare($conn, 'SELECT id FROM krs_mahasiswa WHERE user_id = ? AND kelas_kuliah_id = ?');
mysqli_stmt_bind_param($cek, 'ii', $user_id, $kelas_kuliah_id);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);
if (mysqli_stmt_num_rows($cek) > 0) {
    header('Location: ../krs.php?error=exists');
    exit;
}

$qKelas = mysqli_prepare($conn, 'SELECT kapasitas, peserta_terisi FROM kelas_kuliah WHERE id = ?');
mysqli_stmt_bind_param($qKelas, 'i', $kelas_kuliah_id);
mysqli_stmt_execute($qKelas);
$kelas = mysqli_fetch_assoc(mysqli_stmt_get_result($qKelas));
if (!$kelas || (int)$kelas['peserta_terisi'] >= (int)$kelas['kapasitas']) {
    header('Location: ../krs.php?error=full');
    exit;
}

mysqli_begin_transaction($conn);
try {
    $insert = mysqli_prepare($conn, 'INSERT INTO krs_mahasiswa (user_id, kelas_kuliah_id, semester_aktif, status_krs) VALUES (?, ?, "2025/2026 Genap", "Diambil")');
    mysqli_stmt_bind_param($insert, 'ii', $user_id, $kelas_kuliah_id);
    mysqli_stmt_execute($insert);

    $update = mysqli_prepare($conn, 'UPDATE kelas_kuliah SET peserta_terisi = peserta_terisi + 1 WHERE id = ?');
    mysqli_stmt_bind_param($update, 'i', $kelas_kuliah_id);
    mysqli_stmt_execute($update);

    mysqli_commit($conn);
    header('Location: ../krs.php?success=ambil');
    exit;
} catch (Throwable $e) {
    mysqli_rollback($conn);
    header('Location: ../krs.php?error=failed');
    exit;
}
?>
