<?php

include 'config/koneksi.php';

$nama = "Administrator";
$nim = "000000";
$email = "admin@gmail.com";
$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

$sql = "INSERT INTO users (nama,nim,email,username,password,role)
VALUES ('$nama','$nim','$email','$username','$password','$role')";

if (mysqli_query($conn, $sql)) {
    echo "Admin berhasil dibuat";
} else {
    echo "Error : " . mysqli_error($conn);
}
