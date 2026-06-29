<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | SIM Lab Komputer</title>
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
            <div class="col-md-6 col-lg-5">
                <div class="card">
                    <div class="card-body p-4">
                        <div class="text-center">
                            <i class="bi bi-person-plus-fill logo"></i>
                            <h3 class="mt-2">

                                Register Akun

                            </h3>
                            <p class="text-muted">
                                Sistem Informasi Manajemen Laboratorium Komputer

                            </p>
                        </div>
                        <form action="proses_register.php" method="POST">
                            <div class="mb-3">
                                <label>Nama Lengkap</label>
                                <input
                                    type="text"
                                    name="nama"
                                    class="form-control"
                                    placeholder="Masukkan Nama Lengkap"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>NIM</label>
                                <input
                                    type="text"
                                    name="nim"
                                    class="form-control"
                                    placeholder="Masukkan NIM"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="Masukkan Email"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Username</label>
                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    placeholder="Masukkan Username"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Masukkan Password"
                                    required>
                            </div>
                            <div class="d-grid">
                                <button
                                    type="submit"
                                    class="btn btn-primary">
                                    <i class="bi bi-person-check-fill"></i>

                                    Daftar

                                </button>
                            </div>
                            <div class="text-center mt-3">

                                Sudah punya akun?

                                <a href="login.php">

                                    Login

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