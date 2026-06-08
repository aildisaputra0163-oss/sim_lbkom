<?php

include 'config/koneksi.php';

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$email = $_POST['email'];
$username = $_POST['username'];
$password = md5($_POST['password']);

mysqli_query($conn,"
INSERT INTO users
(
nama,
nim,
email,
username,
password,
role
)
VALUES
(
'$nama',
'$nim',
'$email',
'$username',
'$password',
'mahasiswa'
)
");

header("Location: login.php");