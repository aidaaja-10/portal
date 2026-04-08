<?php
$conn = mysqli_connect('localhost', 'root', '', 'portal_akademik');

if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

mysqli_set_charset($conn, 'utf8mb4');
?>