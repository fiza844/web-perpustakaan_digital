<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Kategori</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="" method="POST">
                <?php
                    $id = $_GET['id'];
                    
                    // Ambil data lama
                    $data_lama = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori=$id");
                    $row = mysqli_fetch_array($data_lama);
                    
                    if(isset($_POST['submit'])) {
                        $kategori = strtolower($_POST['kategori']);
                        
                        // CEK DUPLIKAT (kecuali data ini sendiri)
                        $cek = mysqli_query($koneksi, "SELECT * FROM kategori WHERE LOWER(kategori)='$kategori' AND id_kategori != $id");
                        $check = mysqli_num_rows($cek);
                        
                        if ($check > 0) {
                            echo '<script>alert("Data sudah ada di database!");</script>';
                        } else {
                            $query = mysqli_query($koneksi, "UPDATE kategori SET kategori='$kategori' WHERE id_kategori=$id");
                            if ($query) {
                                 echo '<script>alert("Edit data berhasil"); window.location.href="?page=kategori";</script>';
                            } else {
                                echo '<script>alert("Edit data gagal"); </script>';
                            }
                        }
                    }
                ?>

                <!-- Form Group -->
                <div class="row mb-3">
                    <label class="col-md-3 col-form-label">Nama Kategori</label>
                    <div class="col-md-6">
                        <input type="text" class="form-control" name="kategori" value="<?= $row['kategori']; ?>" placeholder="Masukkan nama kategori" required>
                    </div>
                </div>

                <!-- Button Area -->
                <div class="row">
                    <div class="col-md-9 offset-md-3">
                        <button type="submit" class="btn btn-primary" name="submit" value="submit">
                            Update
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            Reset
                        </button>
                        <a href="?page=kategori" class="btn btn-danger">
                            Kembali
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>