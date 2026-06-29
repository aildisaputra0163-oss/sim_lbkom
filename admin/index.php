<?php

session_start();
include '../config/koneksi.php';
if ($_SESSION['role'] != 'admin') {
    header("Location: ../home.php");
    exit;
}

$totalKomputer = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM komputer"
    )
);

$tersedia = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM komputer
WHERE status='Tersedia'"
    )
);

$rusak = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM komputer
WHERE status='Rusak'"
    )
);

$totalPeminjaman = mysqli_num_rows(
    mysqli_query(
        $conn,
        "SELECT * FROM peminjaman"
    )
);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <h2>Dashboard Admin</h2>
        <div class="row">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Komputer</h5>
                        <h2><?= $totalKomputer ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Tersedia</h5>
                        <h2><?= $tersedia ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <h5>Rusak</h5>
                        <h2><?= $rusak ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning">
                    <div class="card-body">
                        <h5>Peminjaman</h5>
                        <h2><?= $totalPeminjaman ?></h2>
                    </div>
                </div>
            </div>
        </div>
        <br>
        <a href="../komputer/index.php"
            class="btn btn-success">
            Data Komputer
        </a>
        <a href="../peminjaman/index.php"
            class="btn btn-primary">
            Data Peminjaman
        </a>

        <a href="../laporan.php"
            target="_blank"
            class="btn btn-danger">
            Cetak Laporan
        </a>
    </div>
</body>
</html>