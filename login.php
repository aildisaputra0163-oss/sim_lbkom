<?php

session_start();

if (isset($_SESSION['login'])) {
    header("Location: home.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SIM Lab Komputer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #0d6efd, #6ea8fe);
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, .2);
        }

        .logo {
            font-size: 60px;
            color: #0d6efd;
        }

        .form-control {
            border-radius: 10px;
        }

        .btn {
            border-radius: 10px;
        }

        .footer {
            font-size: 13px;
            color: #888;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="text-center">
                            <i class="bi bi-pc-display logo"></i>
                            <h3 class="mt-2">
                                SIM LAB KOMPUTER
                            </h3>
                            <p class="text-muted">
                                Silakan login terlebih dahulu
                            </p>
                        </div>
                        <form action="proses_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">
                                    Username
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person-fill"></i>
                                    </span>
                                    <input
                                        type="text"
                                        name="username"
                                        class="form-control"
                                        placeholder="Masukkan Username"
                                        required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>
                                    <input
                                        type="password"
                                        name="password"
                                        class="form-control"
                                        placeholder="Masukkan Password"
                                        required>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button
                                    type="submit"
                                    class="btn btn-primary">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Login
                                </button>
                            </div>
                            <div class="text-center mt-3">
                                Belum punya akun?
                                <a href="register.php">
                                    Daftar
                                </a>
                            </div>
                            <hr>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>