<?php
session_start();
include '../config/koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: ../login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| QUERY DATA
|--------------------------------------------------------------------------
*/
if ($_SESSION['role'] == 'admin') {
    if (isset($_GET['tanggal']) && $_GET['tanggal'] != '') {
        $tanggal = $_GET['tanggal'];
        $data = mysqli_query(
            $conn,
            "SELECT * FROM peminjaman
             WHERE tanggal='$tanggal'
             ORDER BY tanggal DESC"
        );
    } else {
        $data = mysqli_query(
            $conn,
            "SELECT * FROM peminjaman
             ORDER BY tanggal DESC"
        );
    }
} else {
    $id = $_SESSION['id'];
    $data = mysqli_query(
        $conn,
        "SELECT * FROM peminjaman
         WHERE user_id='$id'
         ORDER BY tanggal DESC"
    );
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-4">
        <h3>Data Peminjaman Lab</h3>
        <a href="../dashboard.php"
            class="btn btn-secondary mb-3">
            Kembali
        </a>
        <?php if ($_SESSION['role'] == "mahasiswa") { ?>
            <a href="tambah.php"
                class="btn btn-primary mb-3">
                Ajukan Peminjaman
            </a>
        <?php } ?>
        <?php if ($_SESSION['role'] == "admin") { ?>
            <form method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input
                            type="date"
                            name="tanggal"
                            class="form-control">
                    </div>
                    <div class="col-md-2">
                        <button
                            class="btn btn-primary">
                            Cari
                        </button>
                    </div>
                </div>
            </form>
        <?php } ?>
        <table class="table table-bordered table-striped">
            <tr>
                <th>No</th>
                <?php if ($_SESSION['role'] == "admin") { ?>
                    <th>User ID</th>
                <?php } ?>
                <th>Laboratorium</th>
                <th>Tanggal</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Keperluan</th>
                <th>Status</th>
                <?php if ($_SESSION['role'] == "admin") { ?>
                    <th>Aksi</th>
                <?php } ?>
            </tr>
            <?php
            $no = 1;
            while ($d = mysqli_fetch_array($data)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <?php if ($_SESSION['role'] == "admin") { ?>
                        <td><?= $d['user_id']; ?></td>
                    <?php } ?>
                    <td><?= $d['laboratorium']; ?></td>
                    <td><?= $d['tanggal']; ?></td>
                    <td><?= $d['jam_mulai']; ?></td>
                    <td><?= $d['jam_selesai']; ?></td>
                    <td><?= $d['keperluan']; ?></td>
                    <td>
                        <?php
                        if ($d['status'] == "Pending") {
                            echo "<span class='badge bg-warning'>Pending</span>";
                        } elseif ($d['status'] == "Disetujui") {
                            echo "<span class='badge bg-success'>Disetujui</span>";
                        } else {
                            echo "<span class='badge bg-danger'>Ditolak</span>";
                        }
                        ?>

                    </td>
                    <?php if ($_SESSION['role'] == "admin") { ?>
                        <td>
                            <a
                                href="approve.php?id=<?= $d['id']; ?>"
                                class="btn btn-success btn-sm">

                                Setujui

                            </a>
                            <a
                                href="tolak.php?id=<?= $d['id']; ?>"
                                class="btn btn-danger btn-sm">

                                Tolak
                            </a>
                        </td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>