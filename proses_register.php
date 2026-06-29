<?php

include 'config/koneksi.php';

// Mengambil data dari form
$nama     = mysqli_real_escape_string($conn, $_POST['nama']);
$nim      = mysqli_real_escape_string($conn, $_POST['nim']);
$email    = mysqli_real_escape_string($conn, $_POST['email']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Cek apakah username sudah digunakan
$cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {

    echo "
    <script>
        alert('Username sudah digunakan!');
        window.location='register.php';
    </script>
    ";

    exit;
}

// Simpan data
$query = mysqli_query($conn, "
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

// Cek hasil
if ($query) {

    echo "
    <script>
        alert('Pendaftaran berhasil!');
        window.location='login.php';
    </script>
    ";
} else {

    echo "
    <script>
        alert('Pendaftaran gagal!');
        window.location='register.php';
    </script>
    ";
}
