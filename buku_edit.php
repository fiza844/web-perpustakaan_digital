<?php
$id = (int)$_GET['id'];
$ambil = mysqli_query($koneksi, "SELECT * FROM buku WHERE id_buku=$id");
$row = mysqli_fetch_array($ambil);

if (!$row) {
    echo '<script>alert("Data buku tidak ditemukan"); window.location.href="?page=buku";</script>';
    exit;
}
?>

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Buku</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <?php
            if (isset($_POST['submit'])) {
                $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
                $id_kategori = (int)$_POST['id_kategori'];
                $penulis = mysqli_real_escape_string($koneksi, $_POST['penulis']);
                $penerbit = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
                $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
                $isbn = mysqli_real_escape_string($koneksi, $_POST['isbn']);
                $jumlah = (int)$_POST['jumlah'];
                $sinopsis = mysqli_real_escape_string($koneksi, $_POST['sinopsis']);

                $gambar = $row['gambar'];
                if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
                    $nama_asli = $_FILES['gambar']['name'];
                    $tmp_file = $_FILES['gambar']['tmp_name'];
                    $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
                    $ext_izin = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    if (in_array($ext, $ext_izin)) {
                        $gambar = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $nama_asli);
                        move_uploaded_file($tmp_file, 'img/' . $gambar);
                    }
                }

                $query = mysqli_query($koneksi, "UPDATE buku SET
                    judul='$judul',
                    id_kategori='$id_kategori',
                    gambar='$gambar',
                    penulis='$penulis',
                    penerbit='$penerbit',
                    tahun_terbit='$tahun_terbit',
                    isbn='$isbn',
                    jumlah='$jumlah',
                    sinopsis='$sinopsis'
                    WHERE id_buku=$id");

                if ($query) {
                    echo '<script>alert("Data buku berhasil diubah"); window.location.href="?page=buku";</script>';
                } else {
                    echo '<script>alert("Data buku gagal diubah");</script>';
                }
            }
            ?>

            <form method="POST" enctype="multipart/form-data">
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Judul</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="judul" value="<?= $row['judul']; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Nama Kategori</label>
                    <div class="col-md-6">
                        <select class="form-control" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            $kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY kategori ASC");
                            while ($data_kategori = mysqli_fetch_array($kategori)) {
                            ?>
                                <option value="<?= $data_kategori['id_kategori']; ?>" <?= ($row['id_kategori'] == $data_kategori['id_kategori']) ? 'selected' : ''; ?>>
                                    <?= $data_kategori['kategori']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Gambar</label>
                    <div class="col-md-6">
                        <input type="file" class="form-control" name="gambar" accept="image/*">
                        <?php if (!empty($row['gambar'])) { ?>
                            <small class="text-muted">Gambar saat ini: <?= $row['gambar']; ?></small>
                        <?php } ?>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Penulis</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="penulis" value="<?= $row['penulis']; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Penerbit</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="penerbit" value="<?= $row['penerbit']; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Tahun Terbit</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="tahun_terbit" value="<?= $row['tahun_terbit']; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">ISBN</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="isbn" value="<?= $row['isbn']; ?>" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Jumlah</label>
                    <div class="col-md-6">
                        <input type="number" class="form-control" name="jumlah" value="<?= $row['jumlah']; ?>" min="1" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Sinopsis</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="sinopsis" value="<?= $row['sinopsis']; ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-9 offset-md-3">
                        <button type="submit" class="btn btn-primary" name="submit" value="submit">Update</button>
                        <a href="?page=buku" class="btn btn-danger">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
