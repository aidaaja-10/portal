<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    header('Location: ../index.php?error=empty');
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT * FROM users WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user || !password_verify($password, $user['password'])) {
    header('Location: ../index.php?error=login');
    exit;
}

$_SESSION['user_id'] = (int)$user['id'];
$_SESSION['nama'] = $user['nama'];
$_SESSION['foto'] = $user['foto'];

header('Location: ../dashboard.php?success=login');
exit;
?>
