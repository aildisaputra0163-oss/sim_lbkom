<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1">
    <title>Dashboard | SIM Lab Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: #eef2f7;
            font-family: 'Segoe UI', sans-serif;
        }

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
            padding: 15px 25px;
            color: white;
            text-decoration: none;
            transition: .3s;
        }

        .sidebar a:hover {
            background: white;
            color: #0d6efd;
            padding-left: 35px;
        }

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

        .content {
            margin-left: 250px;
            padding: 30px;
        }

        .menu-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .1);
            transition: .3s;
            cursor: pointer;
        }

        .menu-card:hover {
            transform: translateY(-8px);
        }

        .icon {
            font-size: 50px;
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>
            <i class="bi bi-pc-display"></i>
            SIM LAB
        </h3>
        <a href="home.php">
            <i class="bi bi-house-fill"></i>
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
    <div class="topbar">
        <div>
            <h4>Dashboard</h4>
            <small>
                <?= $_SESSION['nama']; ?>
                (<?= strtoupper($_SESSION['role']); ?>)
            </small>
        </div>
        <div>
            <img
                src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['nama']); ?>&background=0d6efd&color=fff"
                width="45"
                class="rounded-circle">
        </div>
    </div>
    <div class="content">
        <h2 class="mb-4">
            Menu Dashboard
        </h2>
        <div class="row">
            <?php if ($_SESSION['role'] == "admin") { ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card menu-card">
                        <div class="card-body text-center">
                            <i class="bi bi-bar-chart-fill icon"></i>
                            <h4 class="mt-3">
                                Dashboard Admin
                            </h4>
                            <p class="text-muted">
                                Lihat statistik laboratorium
                            </p>
                            <a href="admin/index.php"
                                class="btn btn-primary">
                                Masuk
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card menu-card">
                        <div class="card-body text-center">
                            <i class="bi bi-pc-display-horizontal icon"></i>
                            <h4 class="mt-3">
                                Data Komputer
                            </h4>
                            <p class="text-muted">
                                Kelola status 30 komputer
                            </p>
                            <a href="komputer/index.php"
                               class="btn btn-success">
                                Masuk
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card menu-card">
                        <div class="card-body text-center">
                            <i class="bi bi-calendar-week-fill icon"></i>
                            <h4 class="mt-3">
                                Peminjaman Lab
                            </h4>
                            <p class="text-muted">
                                Kelola data peminjaman
                            </p>
                            <a href="peminjaman/index.php"
                                class="btn btn-warning text-white">
                                Masuk
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card menu-card">
                        <div class="card-body text-center">
                            <i class="bi bi-printer-fill icon"></i>
                            <h4 class="mt-3">
                                Laporan
                            </h4>
                            <p class="text-muted">
                                Cetak laporan laboratorium
                            </p>
                            <a href="laporan.php"
                                class="btn btn-danger"
                                target="_blank">
                                Cetak
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
            <?php if ($_SESSION['role'] == "mahasiswa") { ?>
                <div class="col-lg-6 mb-4">
                    <div class="card menu-card">
                        <div class="card-body text-center">
                            <i class="bi bi-file-earmark-plus-fill icon"></i>
                            <h3 class="mt-3">
                                Ajukan Peminjaman
                            </h3>
                            <p class="text-muted">
                                Ajukan penggunaan laboratorium komputer
                            </p>
                            <a href="peminjaman/tambah.php"
                                class="btn btn-primary">
                                Ajukan
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 mb-4">
                    <div class="card menu-card">
                        <div class="card-body text-center">
                            <i class="bi bi-clock-history icon"></i>
                            <h3 class="mt-3">
                                Riwayat Peminjaman
                            </h3>
                            <p class="text-muted">
                                Lihat riwayat peminjaman laboratorium
                            </p>
                            <a href="peminjaman/index.php"
                                class="btn btn-success">
                                Lihat
                            </a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>