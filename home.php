<?php

session_start();

include 'config/koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Home SIM Lab</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand" href="#">
SIM LAB KOMPUTER
</a>

<div>

<span class="text-white me-3">
<?= $_SESSION['nama']; ?>
</span>

<a href="logout.php"
class="btn btn-danger btn-sm">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="row">

<div class="col-md-12">

<div class="alert alert-success">

Selamat Datang,
<b><?= $_SESSION['nama']; ?></b>

(Role :
<b><?= strtoupper($role); ?></b>)

</div>

</div>

</div>

<div class="row">

<div class="col-md-3">

<div class="card">

<div class="card-header bg-dark text-white">
Menu
</div>

<div class="list-group list-group-flush">

<a href="home.php"
class="list-group-item">
Home
</a>

<?php if($role=='admin'){ ?>

<a href="dashboard.php"
class="list-group-item">
Dashboard Admin
</a>

<?php } ?>

<?php if($role=='mahasiswa'){ ?>

<a href="dashboard.php"
class="list-group-item">
Dashboard Mahasiswa
</a>

<?php } ?>

</div>

</div>

</div>

<div class="col-md-9">

<!-- Jadwal Lab -->

<div class="card mb-4">

<div class="card-header bg-primary text-white">

Jadwal Penggunaan Lab

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>No</th>
<th>Lab</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Status</th>

</tr>

<?php

$no=1;

$data = mysqli_query($conn,"
SELECT * FROM peminjaman
WHERE status='Disetujui'
ORDER BY tanggal ASC
");

while($d=mysqli_fetch_array($data))
{

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['laboratorium']; ?></td>

<td><?= $d['tanggal']; ?></td>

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

</table>

</div>

</div>

<!-- Status Komputer -->

<div class="card">

<div class="card-header bg-success text-white">

Status Komputer

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>No</th>
<th>Nama Komputer</th>
<th>Lab</th>
<th>Status</th>

</tr>

<?php

$no=1;

$komputer = mysqli_query($conn,"
SELECT * FROM komputer
");

while($k=mysqli_fetch_array($komputer))
{

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $k['nama_komputer']; ?></td>

<td><?= $k['lokasi_lab']; ?></td>

<td>

<?php

if($k['status']=="Tersedia"){
echo "<span class='badge bg-success'>Tersedia</span>";
}

elseif($k['status']=="Digunakan"){
echo "<span class='badge bg-warning'>Digunakan</span>";
}

elseif($k['status']=="Rusak"){
echo "<span class='badge bg-danger'>Rusak</span>";
}

else{
echo "<span class='badge bg-info'>Siap Digunakan</span>";
}

?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</div>

</div>

</body>
</html>