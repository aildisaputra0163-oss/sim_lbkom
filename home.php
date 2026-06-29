<?php
session_start();
include 'config/koneksi.php';
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

$totalKomputer = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM komputer")
);

$tersedia = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM komputer WHERE status='Tersedia'")
);

$digunakan = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM komputer WHERE status='Digunakan'")
);

$rusak = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM komputer WHERE status='Rusak'")
);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">
    <title>Home | SIM Lab Komputer</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">
    <style>
        body {
            background: #eef2f7;
            font-family: Segoe UI, sans-serif;
        }

        /* Sidebar */

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            height: 100vh;
            background: #0d6efd;
            color: white;
            padding-top: 20px;
            box-shadow: 3px 0 15px rgba(0, 0, 0, .15);
        }

        .sidebar h3 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 15px 25px;
            text-decoration: none;
            transition: .3s;
        }

        .sidebar a:hover {
            background: white;
            color: #0d6efd;
            padding-left: 35px;
        }

        /* Navbar */

        .topbar {
            margin-left: 250px;
            height: 70px;
            background: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .1);
        }

        .topbar img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
        }

        /* Card */

        .card-dashboard {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
            transition: .3s;
        }

        .card-dashboard:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->

    <div class="sidebar">
        <h3>
            <i class="bi bi-pc-display"></i>
            SIM LAB
        </h3>
        <a href="home.php">
            <i class="bi bi-house-door-fill"></i>
            Home
        </a>
        <a href="dashboard.php">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>
        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
    </div>
    <!-- Navbar -->
    <div class="topbar">
        <div>
            <h4>
                Selamat Datang,
                <?= $_SESSION['nama']; ?>
            </h4>
            <small>
                Role :
                <?= strtoupper($_SESSION['role']); ?>
            </small>
        </div>
        <div>
            <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']); ?>&background=0d6efd&color=fff">
        </div>
    </div>
    <!-- Content -->
    <div class="content">
        <h2 class="mb-4">
            Dashboard Home
        </h2>
        <div class="row">
            <!-- CARD STATISTIK -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-dashboard bg-primary text-white">
                    <div class="card-body">
                        <h5>Total Komputer</h5>
                        <h2><?= $totalKomputer; ?></h2>
                        <i class="bi bi-pc-display fs-1 float-end"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-dashboard bg-success text-white">
                    <div class="card-body">
                        <h5>Tersedia</h5>
                        <h2><?= $tersedia; ?></h2>
                        <i class="bi bi-check-circle-fill fs-1 float-end"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-dashboard bg-warning text-dark">
                    <div class="card-body">
                        <h5>Digunakan</h5>
                        <h2><?= $digunakan; ?></h2>
                        <i class="bi bi-clock-history fs-1 float-end"></i>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-dashboard bg-danger text-white">
                    <div class="card-body">
                        <h5>Rusak</h5>
                        <h2><?= $rusak; ?></h2>
                        <i class="bi bi-exclamation-triangle-fill fs-1 float-end"></i>
                    </div>
                </div>
            </div>
        </div>
        <!-- JADWAL LAB -->
        <div class="card card-dashboard mt-4">
            <div class="card-header bg-primary text-white">
                <h5>
                    <i class="bi bi-calendar-event"></i>
                    Jadwal Penggunaan Laboratorium
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Laboratorium</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $data = mysqli_query($conn, "
SELECT *
FROM peminjaman
WHERE status='Disetujui'
ORDER BY tanggal ASC
");

                        while ($d = mysqli_fetch_array($data)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $d['laboratorium']; ?></td>
                                <td><?= date('d-m-Y', strtotime($d['tanggal'])); ?></td>
                                <td>
                                    <?= $d['jam_mulai']; ?>
                                    -
                                    <?= $d['jam_selesai']; ?>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        <?= $d['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- STATUS KOMPUTER -->

        <div class="card card-dashboard mt-4">
            <div class="card-header bg-success text-white">
                <h5>
                    <i class="bi bi-pc-display"></i>
                    Status Komputer
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Komputer</th>
                                <th>Laboratorium</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $komputer = mysqli_query($conn, "
SELECT *
FROM komputer
ORDER BY id ASC
");

                            while ($k = mysqli_fetch_array($komputer)) {
                            ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= $k['nama_komputer']; ?></td>
                                    <td><?= $k['lokasi_lab']; ?></td>
                                    <td>
                                        <?php
                                        if ($k['status'] == "Tersedia") {
                                            echo "<span class='badge bg-success'>Tersedia</span>";
                                        } elseif ($k['status'] == "Digunakan") {
                                            echo "<span class='badge bg-warning text-dark'>Digunakan</span>";
                                        } elseif ($k['status'] == "Rusak") {
                                            echo "<span class='badge bg-danger'>Rusak</span>";
                                        } else {
                                            echo "<span class='badge bg-info text-dark'>Siap Digunakan</span>";
                                        }
                                        ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Footer -->

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>