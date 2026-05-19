<?php
$id = (int)$_GET['id'];
$query = mysqli_query($koneksi, "SELECT b.*, k.kategori FROM buku b LEFT JOIN kategori k ON b.id_kategori=k.id_kategori WHERE b.id_buku=$id");
$data = mysqli_fetch_array($query);
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Detail Buku</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <?php if ($data) { ?>
                <table class="table table-bordered">
                    <tr><td width="200"><strong>Judul</strong></td><td><?= $data['judul']; ?></td></tr>
                    <tr><td><strong>Kategori</strong></td><td><?= $data['kategori']; ?></td></tr>
                    <tr><td><strong>Penulis</strong></td><td><?= $data['penulis']; ?></td></tr>
                    <tr><td><strong>Penerbit</strong></td><td><?= $data['penerbit']; ?></td></tr>
                    <tr><td><strong>Tahun Terbit</strong></td><td><?= $data['tahun_terbit']; ?></td></tr>
                    <tr><td><strong>ISBN</strong></td><td><?= $data['isbn']; ?></td></tr>
                    <tr><td><strong>Jumlah</strong></td><td><?= $data['jumlah']; ?></td></tr>
                    <tr><td><strong>Sinopsis</strong></td><td><?= $data['sinopsis']; ?></td></tr>
                    <tr>
                        <td><strong>Gambar</strong></td>
                        <td>
                            <?php if (!empty($data['gambar'])) { ?>
                                <img src="img/<?= $data['gambar']; ?>" width="120" alt="gambar buku">
                            <?php } else { ?>
                                -
                            <?php } ?>
                        </td>
                    </tr>
                </table>
            <?php } else { ?>
                <div class="alert alert-warning">Data buku tidak ditemukan.</div>
            <?php } ?>

            <a href="?page=buku" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
