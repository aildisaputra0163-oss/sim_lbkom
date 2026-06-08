<?php

session_start();

include 'config/koneksi.php';

if(!isset($_SESSION['login'])){
header("Location: login.php");
exit;
}

?>
<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Dashboard</h2>

<a href="home.php"
class="btn btn-primary mb-3">
Kembali
</a>

<div class="row">

<?php if($_SESSION['role']=='admin'){ ?>

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h5>Data Komputer</h5>

<p>Kelola Data Komputer</p>

<a href="komputer/index.php"
class="btn btn-success">
Masuk
</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body">

<h5>Data Peminjaman</h5>

<p>Kelola Peminjaman Lab</p>

<a href="peminjaman/index.php"
class="btn btn-warning">
Masuk
</a>

</div>

</div>

</div>

<?php } ?>

<?php if($_SESSION['role']=='mahasiswa'){ ?>

<div class="col-md-6">

<div class="card">

<div class="card-body">

<h5>Ajukan Peminjaman</h5>

<p>Ajukan Penggunaan Lab</p>

<a href="peminjaman/tambah.php"
class="btn btn-primary">
Ajukan
</a>

</div>

</div>

</div>

<div class="col-md-6">

<div class="card">

<div class="card-body">

<h5>Riwayat Peminjaman</h5>

<p>Lihat Riwayat Anda</p>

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

</body>
</html>