<?php
//include , require
require 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$komentar = $_POST['komentar'];

$query = "INSERT INTO tamu(nama,email,komentar)
            VALUES('$nama','$email','$komentar')";

$sql = $koneksi->query($query);
if ($sql) {
    echo "Berhasil menyimpan data";
} else {
    echo "Gagal menyimpan data";
}

?>
<head>
    <title>Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<br><br>
<a href="index.php" class="btn btn-primary">Lihat buku tamu</a>
