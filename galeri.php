<?php
require_once 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Galeri</title>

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
                            <i class="bi bi-images"></i>
                            Galeri
                        </h5>
                    </div>

                    <!-- Body -->
                    <div class="card-body">

                        <!-- Tombol Tambah Data -->
                        <div class="text-end mb-4">

                            <button type="button"
                                class="btn btn-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#tambahData">

                                <i class="bi bi-plus-circle"></i>
                                Tambah Data

                            </button>

                        </div>


                        <!-- Galeri -->
                        <div class="row g-4">

                            <?php

                            $sql = $con->query("SELECT * FROM galeri");

                            while ($row = $sql->fetch()) {

                            ?>

                                <div class="col-md-4">

                                    <div class="card h-100 shadow-sm">

                                        <img
                                            class="card-img-top"
                                            src="img/<?= htmlspecialchars($row['gambar']); ?>"
                                            alt="<?= htmlspecialchars($row['caption']); ?>"
                                            style="height: 250px; object-fit: cover;">

                                        <div class="card-body text-center">

                                            <p class="card-text">
                                                <i class="bi bi-chat-quote"></i>
                                                <?= htmlspecialchars($row['caption']); ?>
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            <?php

                            }

                            ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- ================================================= -->
    <!-- MODAL TAMBAH DATA -->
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

                        <i class="bi bi-image"></i>
                        Tambah Data Galeri

                    </h5>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                    </button>

                </div>


                <!-- Modal Body -->
                <div class="modal-body">

                    <form
                        action="galeri_upload.php"
                        method="POST"
                        enctype="multipart/form-data">

                        <!-- Gambar -->
                        <div class="mb-3">

                            <label class="form-label">
                                <i class="bi bi-image"></i>
                                Gambar
                            </label>

                            <input
                                id="gambar"
                                name="gambar"
                                class="form-control"
                                type="file"
                                accept="image/*"
                                required>

                        </div>


                        <!-- Caption -->
                        <div class="mb-3">

                            <label class="form-label">
                                <i class="bi bi-chat-text"></i>
                                Caption
                            </label>

                            <input
                                id="caption"
                                name="caption"
                                class="form-control"
                                type="text"
                                placeholder="Masukkan caption"
                                required>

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