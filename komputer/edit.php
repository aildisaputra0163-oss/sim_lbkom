<?php

session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM komputer
WHERE id='$id'"
    )
);

if (isset($_POST['update'])) {
    $status = $_POST['status'];
    mysqli_query(
        $conn,
        "UPDATE komputer
SET status='$status'
WHERE id='$id'"
    );

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Ubah Status Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h3>Ubah Status Komputer</h3>
        <div class="card">
            <div class="card-body">
                <p>
                    <b>Nama Komputer :</b>
                    <?= $data['nama_komputer']; ?>
                </p>
                <p>
                    <b>Laboratorium :</b>
                    <?= $data['lokasi_lab']; ?>
                </p>
                <form method="POST">
                    <label>Status Komputer</label>
                    <select
                        name="status"
                        class="form-control mb-3">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Digunakan">Digunakan</option>
                        <option value="Rusak">Rusak</option>
                        <option value="Siap Digunakan">Siap Digunakan</option>
                    </select>
                    <button
                        name="update"
                        class="btn btn-primary">
                        Simpan

                    </button>
                    <a
                        href="index.php"
                        class="btn btn-secondary">
                        Kembali

                    </a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>