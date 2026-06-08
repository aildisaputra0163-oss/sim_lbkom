<?php

session_start();
include '../config/koneksi.php';

if($_SESSION['role'] == 'admin'){

    $data = mysqli_query($conn,"
    SELECT p.*, u.nama
    FROM peminjaman p
    LEFT JOIN users u ON p.user_id=u.id
    ORDER BY p.tanggal DESC
    ");

}else{

    $id = $_SESSION['id'];

    $data = mysqli_query($conn,"
    SELECT *
    FROM peminjaman
    WHERE user_id='$id'
    ORDER BY tanggal DESC
    ");
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h3>Data Peminjaman Lab</h3>

<a href="../dashboard.php" class="btn btn-secondary mb-3">
Kembali
</a>

<?php if($_SESSION['role']=='mahasiswa'){ ?>

<a href="tambah.php" class="btn btn-primary mb-3">
Ajukan Peminjaman
</a>

<?php } ?>

<table class="table table-bordered table-striped">

<tr>

<th>No</th>

<?php if($_SESSION['role']=='admin'){ ?>
<th>Nama</th>
<?php } ?>

<th>Lab</th>
<th>Tanggal</th>
<th>Jam</th>
<th>Status</th>

<?php if($_SESSION['role']=='admin'){ ?>
<th>Aksi</th>
<?php } ?>

</tr>

<?php

$no=1;

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<?php if($_SESSION['role']=='admin'){ ?>
<td><?= $d['nama'] ?></td>
<?php } ?>

<td><?= $d['laboratorium'] ?></td>

<td><?= $d['tanggal'] ?></td>

<td>
<?= $d['jam_mulai'] ?>
-
<?= $d['jam_selesai'] ?>
</td>

<td>

<?php

if($d['status']=="Pending"){
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($d['status']=="Disetujui"){
echo "<span class='badge bg-success'>Disetujui</span>";
}
else{
echo "<span class='badge bg-danger'>Ditolak</span>";
}

?>

</td>

<?php if($_SESSION['role']=='admin'){ ?>

<td>

<a href="approve.php?id=<?= $d['id'] ?>"
class="btn btn-success btn-sm">

Setujui

</a>

<a href="tolak.php?id=<?= $d['id'] ?>"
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