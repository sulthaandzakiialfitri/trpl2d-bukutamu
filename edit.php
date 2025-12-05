<?php
include("koneksi.php");
$edit = mysqli_query($koneksi, "SELECT * FROM tamu where id=$_GET[id]");
$data = mysqli_fetch_array($edit);

?>

<head>
    <title>Buku Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>
    <h2>Ubah data buku tamu</h2>
    <form action="" method="post">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input name="nama" type="text" class="form-control" placeholder="Masukkan nama anda"
                value=" <?php echo $data['nama']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" placeholder="Masukkan email anda"
                value=" <?php echo $data['email']; ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Komentar</label>
            <textarea name="komentar" class="form-control" rows="3" placeholder="Tulis komentar anda..."
                required> <?php echo $data['komentar']; ?> </textarea>
        </div>

        <input type="submit" value="Submit" name="submit" class="btn btn-primary">
        <input type="reset" value="Reset" name="reset" class="btn btn-danger">
    </form>
</body>

<?php
if (isset($_POST['submit'])) {
    $update = mysqli_query($koneksi, "UPDATE tamu SET nama='$_POST[nama]',email='$_POST[email]',komentar='$_POST[komentar]' WHERE id=$_GET[id]");
    if ($update) {
        header("Location:index.php");
    } else {
        print "Maaf, data gagal diubah";
    }
}

?>