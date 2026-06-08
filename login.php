<?php
session_start();

if(isset($_SESSION['login'])){
header("Location: home.php");
}
?>

<!DOCTYPE html>pak panggah
<html>
<head>

<title>Login SIM Lab</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-4">

<div class="card">

<div class="card-header text-center">
<h3>Login SIM Lab</h3>
</div>

<div class="card-body">

<form action="proses_login.php"
method="POST">

<div class="mb-3">

<label>Username</label>

<input type="text"
name="username"
class="form-control">

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control">

</div>

<button
class="btn btn-primary w-100">
Login
</button>

</form>

<a href="register.php"
class="btn btn-success w-100 mt-2">
Daftar Akun
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>
