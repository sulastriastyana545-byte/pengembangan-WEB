<?php
session_start();
require_once 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Nilai Mahasiswa</title>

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
                            <i class="bi bi-clipboard-data"></i>
                            Data Nilai Mahasiswa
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

                                <i class="bi bi-plus-circle"></i>
                                Tambah Data

                            </button>

                        </div>


                        <!-- Tabel Data -->
                        <div class="table-responsive">

                            <table class="table table-bordered table-striped table-hover">

                                <thead class="table-primary">

                                    <tr>

                                        <th>No</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Jurusan</th>
                                        <th>Mata Kuliah</th>
                                        <th>UTS</th>
                                        <th>UAS</th>
                                        <th>Kehadiran</th>
                                        <th>Tugas</th>
                                        <th>Nilai Akhir</th>
                                        <th>Grade</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>

                                    </tr>

                                </thead>

                                <tbody>

                                    <?php

                                    $no = 1;

                                    // Mengambil data dari tabel nilai
                                    $sql = $con->query(
                                        "SELECT * FROM nilai ORDER BY id DESC"
                                    );

                                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {

                                    ?>

                                        <tr>

                                            <td>
                                                <?= $no++; ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['nim']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['nama']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['jurusan']); ?>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($row['matakuliah']); ?>
                                            </td>

                                            <td>
                                                <?= $row['uts']; ?>
                                            </td>

                                            <td>
                                                <?= $row['uas']; ?>
                                            </td>

                                            <td>
                                                <?= $row['kehadiran']; ?>
                                            </td>

                                            <td>
                                                <?= $row['tugas']; ?>
                                            </td>

                                            <td>
                                                <?= $row['nilai_akhir']; ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?= $row['grade']; ?>
                                                </strong>
                                            </td>

                                            <td>

                                                <?php if ($row['keterangan'] == 'LULUS') { ?>

                                                    <span class="badge bg-success">
                                                        <i class="bi bi-check-circle"></i>
                                                        LULUS
                                                    </span>

                                                <?php } else { ?>

                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-x-circle"></i>
                                                        TIDAK LULUS
                                                    </span>

                                                <?php } ?>

                                            </td>

                                            <td>

                                                <a href="edit.php?id=<?= $row['id']; ?>"
                                                    class="btn btn-sm btn-warning">

                                                    <i class="bi bi-pencil-square"></i>
                                                    Edit

                                                </a>

                                                <a href="delete.php?id=<?= $row['id']; ?>"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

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
    <!-- MODAL TAMBAH DATA -->
    <!-- ================================================= -->

    <div class="modal fade"
        id="tambahData"
        data-bs-backdrop="static"
        data-bs-keyboard="false"
        tabindex="-1"
        aria-hidden="true">

        <div class="modal-dialog modal-lg">

            <div class="modal-content">


                <!-- Modal Header -->
                <div class="modal-header bg-primary text-white">

                    <h5 class="modal-title">

                        <i class="bi bi-person-plus"></i>
                        Tambah Data Nilai

                    </h5>

                    <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                    </button>

                </div>


                <!-- Modal Body -->
                <div class="modal-body">

                    <form action="simpan.php" method="POST">


                        <!-- ================= -->
                        <!-- NIM -->
                        <!-- ================= -->

                        <div class="mb-3">

                            <label class="form-label">
                                NIM
                            </label>

                            <input type="number"
                                name="nim"
                                class="form-control"
                                placeholder="Masukkan NIM"
                                required>

                        </div>


                        <!-- ================= -->
                        <!-- NAMA -->
                        <!-- ================= -->

                        <div class="mb-3">

                            <label class="form-label">
                                Nama
                            </label>

                            <input type="text"
                                name="nama"
                                class="form-control"
                                placeholder="Masukkan nama"
                                required>

                        </div>


                        <!-- ================= -->
                        <!-- JURUSAN OPTION -->
                        <!-- ================= -->

                        <div class="mb-3">

                            <label class="form-label">
                                Jurusan
                            </label>

                            <select name="jurusan"
                                class="form-select"
                                required>

                                <option value="">
                                    -- Pilih Jurusan --
                                </option>

                                <option value="Sistem Informasi">
                                    Sistem Informasi
                                </option>

                                <option value="Teknik Informatika">
                                    Teknik Informatika
                                </option>

                            </select>

                        </div>


                        <!-- ================= -->
                        <!-- MATA KULIAH OPTION -->
                        <!-- ================= -->

                        <div class="mb-3">

                            <label class="form-label">
                                Mata Kuliah
                            </label>

                            <select name="matakuliah"
                                class="form-select"
                                required>

                                <option value="">
                                    -- Pilih Mata Kuliah --
                                </option>

                                <option value="Pemograman Basis Data">
                                    Pemograman Basis Data
                                </option>

                                <option value="Pemrograman Web">
                                    Pemrograman Web
                                </option>

                                <option value="Sistem Informasi">
                                    Sistem Informasi
                                </option>

                                <option value="Konsep jaringan Komputer">
                                    Konsep Jaringan Komputer
                                </option>

                                <option value="Pemodelan Sistem Informasi">
                                    Pemodelan Sistem Informasi
                                </option>

                            </select>

                        </div>


                        <!-- ================= -->
                        <!-- UTS -->
                        <!-- ================= -->

                        <div class="mb-3">

                            <label class="form-label">
                                Nilai UTS
                            </label>

                            <input type="number"
                                name="uts"
                                class="form-control"
                                min="0"
                                max="100"
                                placeholder="0 - 100"
                                required>

                        </div>


                        <!-- ================= -->
                        <!-- UAS -->
                        <!-- ================= -->

                        <div class="mb-3">

                            <label class="form-label">
                                Nilai UAS
                            </label>

                            <input type="number"
                                name="uas"
                                class="form-control"
                                min="0"
                                max="100"
                                placeholder="0 - 100"
                                required>

                        </div>


                        <!-- ================= -->
                        <!-- KEHADIRAN -->
                        <!-- ================= -->

                        <div class="mb-3">

                            <label class="form-label">
                                Nilai Kehadiran
                            </label>

                            <input type="number"
                                name="kehadiran"
                                class="form-control"
                                min="0"
                                max="100"
                                placeholder="0 - 100"
                                required>

                        </div>


                        <!-- ================= -->
                        <!-- TUGAS -->
                        <!-- ================= -->

                        <div class="mb-3">

                            <label class="form-label">
                                Nilai Tugas
                            </label>

                            <input type="number"
                                name="tugas"
                                class="form-control"
                                min="0"
                                max="100"
                                placeholder="0 - 100"
                                required>

                        </div>


                        <!-- ================= -->
                        <!-- BUTTON -->
                        <!-- ================= -->

                        <div class="d-grid gap-2">

                            <button type="submit"
                                name="simpan"
                                class="btn btn-primary">

                                <i class="bi bi-save-fill"></i>
                                Simpan

                            </button>

                            <button type="button"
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