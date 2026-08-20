<?php
session_start();
require_once 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data User</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

    <?php require_once 'config/menu.php'; ?>

    <div class="container mt-4">

        <div class="row">

            <div class="col-md-12">

                <div class="card shadow">

                    <!-- Header -->
                    <div class="card-header bg-primary text-white">

                        <h5 class="mb-0">
                            <i class="bi bi-people-fill"></i>
                            Data User
                        </h5>

                    </div>


                    <!-- Body -->
                    <div class="card-body">

                        <!-- Tombol Tambah Data -->
                        <div class="text-end mb-3">

                            <button type="button"
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#tambahData">

                                <i class="bi bi-person-plus-fill"></i>
                                Tambah Data

                            </button>

                        </div>


                        <!-- Tabel User -->
                        <div class="table-responsive">

                            <table class="table table-bordered table-striped table-hover">

                                <thead class="table-primary">

                                    <tr>

                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th width="180">Aksi</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php

                                    $sql = $con->query("SELECT * FROM user");

                                    while ($row = $sql->fetch()) {

                                    ?>

                                        <tr>

                                            <td>
                                                <?= htmlspecialchars($row['nama']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['email']); ?>
                                            </td>

                                            <td>

                                                <?php if ($row['role'] == 'Admin') { ?>

                                                    <span class="badge bg-primary">
                                                        <i class="bi bi-person-fill"></i>
                                                        Admin
                                                    </span>

                                                <?php } else { ?>

                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-person"></i>
                                                        User
                                                    </span>

                                                <?php } ?>

                                            </td>

                                            <td>

                                                <a class="btn btn-sm btn-warning"
                                                    href="">

                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit

                                                </a>

                                                <a onclick="return confirm('Yakin ingin menghapus data?')"
                                                    class="btn btn-sm btn-danger"
                                                    href="">

                                                    <i class="bi bi-trash"></i>
                                                    Hapus

                                                </a>

                                            </td>

                                        </tr>

                                    <?php

                                    }

                                    ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ================================================= -->
    <!-- MODAL TAMBAH DATA USER -->
    <!-- ================================================= -->

    <div class="modal fade"
        id="tambahData"
        data-bs-backdrop="static"
        data-bs-keyboard="false"
        tabindex="-1"
        aria-labelledby="staticBackdropLabel"
        aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">


                <!-- Modal Header -->
                <div class="modal-header bg-primary text-white">

                    <h5 class="modal-title" id="staticBackdropLabel">

                        <i class="bi bi-person-plus-fill"></i>
                        Tambah Data User

                    </h5>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                    </button>

                </div>


                <!-- Modal Body -->
                <div class="modal-body">

                    <form action="user_simpan.php" method="POST">


                        <!-- Nama -->
                        <div class="mb-3">

                            <label class="form-label">

                                <i class="bi bi-person"></i>
                                Nama

                            </label>

                            <input
                                id="nama"
                                name="nama"
                                class="form-control"
                                type="text"
                                placeholder="Masukkan nama"
                                required>

                        </div>


                        <!-- Email -->
                        <div class="mb-3">

                            <label class="form-label">

                                <i class="bi bi-envelope"></i>
                                Email

                            </label>

                            <input
                                id="email"
                                name="email"
                                class="form-control"
                                type="email"
                                placeholder="Masukkan email"
                                required>

                        </div>


                        <!-- Password -->
                        <div class="mb-3">

                            <label class="form-label">

                                <i class="bi bi-lock"></i>
                                Password

                            </label>

                            <input
                                id="password"
                                name="password"
                                class="form-control"
                                type="password"
                                placeholder="Masukkan password"
                                required>

                        </div>


                        <!-- Role -->
                        <div class="mb-3">

                            <label class="form-label">

                                <i class="bi bi-person-badge"></i>
                                Role

                            </label>

                            <select
                                name="role"
                                class="form-select"
                                required>

                                <option value="Admin">
                                    Admin
                                </option>

                                <option value="User">
                                    User
                                </option>

                            </select>

                        </div>


                        <!-- Tombol -->
                        <div class="d-grid gap-2">

                            <button
                                name="cetak"
                                type="submit"
                                class="btn btn-primary">

                                <i class="bi bi-save-fill"></i>
                                Simpan

                            </button>

                            <button
                                type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">

                                <i class="bi bi-x-circle"></i>
                                Close

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>