<?php

session_start();
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $user = $_SESSION['id'];
    $lab = $_POST['lab'];
    $tanggal = $_POST['tanggal'];
    $mulai = $_POST['mulai'];
    $selesai = $_POST['selesai'];
    $keperluan = $_POST['keperluan'];
    mysqli_query($conn, "
INSERT INTO peminjaman
(
user_id,
laboratorium,
tanggal,
jam_mulai,
jam_selesai,
keperluan
)
VALUES
(
'$user',
'$lab',
'$tanggal',
'$mulai',
'$selesai',
'$keperluan'
)
");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Peminjaman Lab</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h3>Form Peminjaman Lab</h3>
        <form method="POST">
            <input
                type="text"
                name="lab"
                class="form-control mb-2"
                placeholder="Nama Laboratorium"
                required>
            <input
                type="date"
                name="tanggal"
                class="form-control mb-2"
                required>
            <input
                type="time"
                name="mulai"
                class="form-control mb-2"
                required>
            <input
                type="time"
                name="selesai"
                class="form-control mb-2"
                required>
            <textarea
                name="keperluan"
                class="form-control mb-2"
                placeholder="Keperluan"
                required></textarea>
            <button
                name="simpan"
                class="btn btn-primary">
                Ajukan

            </button>
        </form>
    </div>
</body>
</html>