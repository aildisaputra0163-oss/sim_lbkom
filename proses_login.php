<?php

session_start();

include 'config/koneksi.php';

// Mengambil data dari form login
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

// Mencari username
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

// Jika username ditemukan
if (mysqli_num_rows($query) == 1) {

    $data = mysqli_fetch_assoc($query);

    // Verifikasi password
    if (password_verify($password, $data['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['id'] = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        // Arahkan ke home
        header("Location: home.php");
        exit;
    } else {

        echo "
        <script>
            alert('Password salah!');
            window.location='login.php';
        </script>
        ";
    }
} else {

    echo "
    <script>
        alert('Username tidak ditemukan!');
        window.location='login.php';
    </script>
    ";
}
