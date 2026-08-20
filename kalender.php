<?php
require_once 'config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kalender Akademik</title>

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
                            <i class="bi bi-calendar-event"></i>
                            Kalender Akademik
                        </h5>

                    </div>


                    <!-- Body -->
                    <div class="card-body">

                        <div class="text-center mb-4">

                            <h3 class="text-primary fw-bold">
                                Kalender Akademik
                            </h3>

                            <p class="text-muted">
                                Kalender kegiatan akademik mahasiswa
                            </p>

                        </div>


                        <!-- Tabel Kalender -->
                        <div class="table-responsive">

                            <table class="table table-bordered table-hover text-center align-middle">

                                <thead class="table-primary">

                                    <tr>

                                        <th>No</th>

                                        <th>Kegiatan</th>

                                        <th>Tanggal Mulai</th>

                                        <th>Tanggal Selesai</th>

                                        <th>Keterangan</th>

                                    </tr>

                                </thead>


                                <tbody>

                                    <tr>

                                        <td>1</td>

                                        <td class="text-start">
                                            Awal Perkuliahan
                                        </td>

                                        <td>
                                            01 September 2026
                                        </td>

                                        <td>
                                            01 September 2026
                                        </td>

                                        <td>
                                            <span class="badge bg-primary">
                                                Akademik
                                            </span>
                                        </td>

                                    </tr>


                                    <tr>

                                        <td>2</td>

                                        <td class="text-start">
                                            Perkuliahan
                                        </td>

                                        <td>
                                            01 September 2026
                                        </td>

                                        <td>
                                            30 November 2026
                                        </td>

                                        <td>
                                            <span class="badge bg-success">
                                                Perkuliahan
                                            </span>
                                        </td>

                                    </tr>


                                    <tr>

                                        <td>3</td>

                                        <td class="text-start">
                                            Ujian Tengah Semester
                                        </td>

                                        <td>
                                            05 Oktober 2026
                                        </td>

                                        <td>
                                            10 Oktober 2026
                                        </td>

                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                UTS
                                            </span>
                                        </td>

                                    </tr>


                                    <tr>

                                        <td>4</td>

                                        <td class="text-start">
                                            Ujian Akhir Semester
                                        </td>

                                        <td>
                                            07 Desember 2026
                                        </td>

                                        <td>
                                            12 Desember 2026
                                        </td>

                                        <td>
                                            <span class="badge bg-danger">
                                                UAS
                                            </span>
                                        </td>

                                    </tr>


                                    <tr>

                                        <td>5</td>

                                        <td class="text-start">
                                            Pengisian Nilai
                                        </td>

                                        <td>
                                            14 Desember 2026
                                        </td>

                                        <td>
                                            19 Desember 2026
                                        </td>

                                        <td>
                                            <span class="badge bg-info text-dark">
                                                Nilai
                                            </span>
                                        </td>

                                    </tr>


                                    <tr>

                                        <td>6</td>

                                        <td class="text-start">
                                            Libur Semester
                                        </td>

                                        <td>
                                            21 Desember 2026
                                        </td>

                                        <td>
                                            31 Januari 2027
                                        </td>

                                        <td>
                                            <span class="badge bg-secondary">
                                                Libur
                                            </span>
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="js/bootstrap.bundle.min.js"></script>

</body>

</html>