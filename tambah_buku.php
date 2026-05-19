<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Buku</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="" method="POST" enctype="multipart/form-data">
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

                        $nama_gambar = '';
                        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
                            $nama_asli = $_FILES['gambar']['name'];
                            $tmp_file = $_FILES['gambar']['tmp_name'];
                            $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
                            $ext_izin = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

                            if (in_array($ext, $ext_izin)) {
                                $nama_gambar = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $nama_asli);
                                move_uploaded_file($tmp_file, 'img/' . $nama_gambar);
                            } else {
                                echo '<script>alert("Format gambar tidak didukung");</script>';
                                $nama_gambar = '';
                            }
                        }

                        $cek = mysqli_query($koneksi, "SELECT * FROM buku WHERE LOWER(judul)=LOWER('$judul')");
                        if (mysqli_num_rows($cek) > 0) {
                            echo '<script>alert("Judul buku sudah ada!");</script>';
                        } else {
                            $query = mysqli_query($koneksi, "INSERT INTO buku(judul,id_kategori,gambar,penulis,penerbit,tahun_terbit,isbn,jumlah,sinopsis)
                            VALUES ('$judul','$id_kategori','$nama_gambar','$penulis','$penerbit','$tahun_terbit','$isbn','$jumlah','$sinopsis')");

                            if ($query) {
                                echo '<script>alert("Tambah data berhasil"); window.location.href="?page=buku";</script>';
                            } else {
                                echo '<script>alert("Tambah data gagal"); </script>';
                            }
                        }
                    }
                ?>

                <!-- Form Group -->
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Judul</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="judul" placeholder="Masukkan Judul" required>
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
                                <option value="<?= $data_kategori['id_kategori']; ?>" <?= (isset($_POST['id_kategori']) && $_POST['id_kategori'] == $data_kategori['id_kategori']) ? 'selected' : ''; ?>>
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
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Penulis</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="penulis" placeholder="Masukkan Nama Penulis" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Penerbit</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="penerbit" placeholder="Masukkan Nama Penerbit" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Tahun Terbit</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="tahun_terbit" placeholder="Masukkan Tahun Terbit" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">ISBN</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="isbn" placeholder="Masukkan ISBN" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Jumlah</label>
                    <div class="col-md-6">
                        <input type="number" class="form-control" name="jumlah" placeholder="Masukkan Jumlah" min="1" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Sinopsis</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="sinopsis" placeholder="Masukkan Sinopsis" required>
                    </div>
                </div>

                <!-- Button Area -->
                <div class="row">
                    <div class="col-md-9 offset-md-3">
                        <button type="submit" class="btn btn-primary" name="submit" value="submit">
                            Simpan
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset
                        </button>
                        <a href="?page=buku" class="btn btn-danger">
                            Kembali
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>