 <h1 class="mt-3">Buku Tamu</h1>
<a href="index.php?page=create"></a>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Komentar</th>
                    <th scope="col">Waktu</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require 'koneksi.php';
                $tampil = $koneksi->query('SELECT * FROM tamu');
                //looping data tamu
                $no=1;
                while ($data = mysqli_fetch_assoc($tampil)) {
                    ?>
                <tr>
                    <td><?= $no; ?></td>
                    <td><?= $data['nama'] ?></td>
                    <td><?= $data['email'] ?></td>
                    <td><?= $data['komentar'] ?></td>
                    <td><?= $data['date_created'] ?></td>
                    <td>
                        <a href="index.php?id=<?= $data['id'] ?>&page=edit" class="btn btn-primary">Edit</a></button>
                        <a href="proses.php?id=<?= $data['id'] ?>&page=hapus" class="btn btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapusnya?')">Hapus</a></button>                        
                    </td>
                </tr>
                <?php
                $no++;
                }
                ?>
    
            </tbody>
        </table>