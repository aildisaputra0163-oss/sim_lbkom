<?php
include '../config/koneksi.php';
$id = $_GET['id'];
mysqli_query(
    $conn,
    "UPDATE peminjaman
SET status='Disetujui'
WHERE id='$id'"
);
header("Location: index.php");
