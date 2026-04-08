<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php?error=unauthorized');
    exit;
}

$user_id = (int)$_SESSION['user_id'];

if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== 0) {
    header('Location: ../profil.php?error=file');
    exit;
}

$allowed = ['jpg', 'jpeg', 'png'];
$filename = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];
$size = $_FILES['foto']['size'];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed, true)) {
    header('Location: ../profil.php?error=format');
    exit;
}

if ($size > 2 * 1024 * 1024) {
    header('Location: ../profil.php?error=size');
    exit;
}

$newName = 'user_' . $user_id . '_' . time() . '.' . $ext;
$dest = '../uploads/profile/' . $newName;

if (!move_uploaded_file($tmp, $dest)) {
    header('Location: ../profil.php?error=upload');
    exit;
}

$stmt = mysqli_prepare($conn, 'UPDATE users SET foto = ? WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'si', $newName, $user_id);
mysqli_stmt_execute($stmt);
$_SESSION['foto'] = $newName;

header('Location: ../profil.php?success=foto');
exit;
?>
