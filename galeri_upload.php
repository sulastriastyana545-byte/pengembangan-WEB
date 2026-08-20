<?php
require_once 'config/koneksi.php';

$caption = $_POST['caption'];

$namaFile = $_FILES['gambar']['name']; // namafile
$tipeFile = $_FILES['gambar']['type']; // tipefile
$tmpFile = $_FILES['gambar']['tmp_name']; // lokasi tmp
$ukuranFile = $_FILES['gambar']['size']; // bytes

# namafile -> db
# fisikfile -> copy ke dir

if (empty($caption) && empty($namaFile)) {
    echo "<script>
            alert('data tidak boleh kosong.');
            window.location.href = 'galeri.php';
        </script>";
} else if ($tipeFile != "image/png" && $tipeFile != "image/jpeg") {
    echo "<script>
            alert('tipe file tidak support.');
            window.location.href = 'galeri.php';
        </script>";
} else if ($ukuranFile > 1000000) {
    echo "<script>
            alert('ukuran file tidak boleh > 1mb.');
            window.location.href = 'galeri.php';
        </script>";
} else {

    if (move_uploaded_file($tmpFile, "img/" . $namaFile)) {
        # insert    
        $simpan = $con->prepare("INSERT INTO galeri (gambar, caption) VALUES (:gambar, :caption)");
        $simpan->bindParam('gambar', $namaFile);
        $simpan->bindParam('caption', $caption);
        $simpan->execute();

        echo "<script>
            alert('file berhasil diupload.');
            window.location.href = 'galeri.php';
        </script>";
    } else {
        echo "<script>
            alert('file gagal diupload.');
            window.location.href = 'galeri.php';
        </script>";
    }
}
