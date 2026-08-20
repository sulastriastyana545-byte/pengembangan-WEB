<?php
session_start();
require_once 'config/koneksi.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-5 mx-auto">

                <div class="card shadow">

                    <!-- Header Biru -->
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-person-lock"></i>
                            Halaman Login
                        </h5>
                    </div>

                    <div class="card-body">

                        <form action="ceklogin.php" method="POST">

                            <!-- Email -->
                            <div class="mb-3">
                                <label class="form-label" for="email">
                                    Email
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope-fill"></i>
                                    </span>

                                    <input 
                                        id="email" 
                                        name="email" 
                                        class="form-control" 
                                        type="email"
                                        placeholder="Masukkan email"
                                        required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label" for="password">
                                    Password
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-lock-fill"></i>
                                    </span>

                                    <input 
                                        id="password" 
                                        name="password" 
                                        class="form-control" 
                                        type="password"
                                        placeholder="Masukkan password"
                                        required>
                                </div>
                            </div>

                            <!-- Tombol Login -->
                            <div class="mb-3 d-grid">
                                <button 
                                    name="cetak" 
                                    type="submit" 
                                    class="btn btn-primary">

                                    <i class="bi bi-box-arrow-in-right"></i>
                                    Login

                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>