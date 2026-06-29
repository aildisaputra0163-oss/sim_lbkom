<?php
include '../config/koneksi.php';
$id = $_GET['id'];
mysqli_query(
    $conn,
    "UPDATE peminjaman
SET status='Ditolak'
WHERE id='$id'"
);
header("Location: index.php");
