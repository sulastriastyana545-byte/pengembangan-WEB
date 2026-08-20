<?php
require_once 'config/koneksi.php';

// cek variabel 2 cara
// empty    ->  cek apakah var kosong/tidak
// isset    ->  cek apakah var sudah ada/tidak

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];
$role = $_POST['role'];

# hash
$pass_hash = password_hash($password, PASSWORD_DEFAULT);

if (empty($nama) && empty($email) && empty($password) && empty($role)) {
    echo "<script>
            alert('Data tidak boleh kosong.');
            window.location.href = 'user.php';
        </script>";
} else {
    # data ada isi
    # cek email -> select

    $cek = $con->query("SELECT * FROM user WHERE email = '$email'");

    # rowCount -> jumlah baris yang dihasilkan dari query
    if ($cek->rowCount() == 0) {
        # data tidak ada
        # INSERT
        # INSERT INTO namatable VALUES (.....)
        # INSERT INTO namatable (kolom....) VALUES (.....)

        # prepare
        $insert = $con->prepare("INSERT INTO user (nama, email, password, role) VALUES (?,?,?,?)");
        # binding
        $insert->bindParam(1, $nama);
        $insert->bindParam(2, $email);
        $insert->bindParam(3, $pass_hash);
        $insert->bindParam(4, $role);
        # execute
        $insert->execute();


        echo "<script>
            alert('Data berhasil disimpan.');
            window.location.href = 'user.php';
        </script>";
    } else {
        # data ada
        echo "<script>
                    alert('Email sudah ada');
                    window.location.href = 'user.php';
                </script>";
    }
}
