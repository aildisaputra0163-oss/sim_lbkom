<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SESSION['role'] != 'admin') {
    header("Location: ../home.php");
    exit;
}

$data = mysqli_query(
    $conn,
    "SELECT * FROM komputer ORDER BY id ASC"
);

?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4">
        <h3>Data Komputer Laboratorium</h3>
        <a href="../dashboard.php"
            class="btn btn-secondary mb-3">
            Kembali

        </a>
        <table class="table table-bordered table-striped">
            <tr>
                <th>No</th>
                <th>Nama Komputer</th>
                <th>Laboratorium</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php
            $no = 1;
            while ($d = mysqli_fetch_array($data)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['nama_komputer']; ?></td>
                    <td><?= $d['lokasi_lab']; ?></td>
                    <td>
                        <?php
                        if ($d['status'] == "Tersedia") {
                            echo "<span class='badge bg-success'>Tersedia</span>";
                        } elseif ($d['status'] == "Digunakan") {
                            echo "<span class='badge bg-warning'>Digunakan</span>";
                        } elseif ($d['status'] == "Rusak") {
                            echo "<span class='badge bg-danger'>Rusak</span>";
                        } else {
                            echo "<span class='badge bg-info'>Siap Digunakan</span>";
                        }
                        ?>
                    </td>
                    <td>
                        <a
                            href="edit.php?id=<?= $d['id']; ?>"
                            class="btn btn-primary btn-sm">
                            Ubah Status

                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>