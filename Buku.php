<div class="w-100">
    <h1 class="met-4">Daftar Buku</h1>
    <div class="mb-3 clearfix">
        <a href="?page=tambah_buku" class="btn btn-primary">Tambah Buku</a>
    </div>

    <form method="get">
        <input type="hidden" name="page" value="buku">
    <div class="clearfix">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">

        <div class="row mb-4">
    <div class="col-md-3">
        <input type="text" name="judul" class="form-control" placeholder="Nama Buku">
    </div>
    <div class="col-md-3">
        <input type="text" name="tahun_terbit" class="form-control" placeholder="Tahun Terbit">
    </div>
    <div class="col-md-3">
        <input type="text" name="penulis" class="form-control" placeholder="Penulis">
    </div>
    <div class="col-md-3">
        <button type="submit" name="cari" class="btn btn-primary btn-block">
            Cari
        </button>
    </div>
    </form>
</div>

<div class="clearfix"> 
    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">    
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Nama Kategori</th>
                <th>Gambar</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>ISBN</th>
                <th>Jumlah</th>
                <th>Sinopsis</th>
                <th>Aksi</th> </tr>
        </thead>
        <tbody>
        <?php
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM buku");
            while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['judul']; ?></td> 
                <td><?= $data['id_kategori']; ?></td> 
                <td><img src="img/<?= $data['gambar']; ?>" width="50"></td> 
                <td><?= $data['penulis']; ?></td>
                <td><?= $data['penerbit']; ?></td>
                <td><?= $data['tahun_terbit']; ?></td>
                <td><?= $data['isbn']; ?></td>
                <td><?= $data['jumlah']; ?></td>
                <td><?= $data['sinopsis']; ?></td> 
                <td>
                    <a href="?page=buku_detail&id=<?= $data['id_buku']; ?>" class="btn btn-sm btn-primary">Detail</a>
                    <a href="?page=buku_edit&id=<?= $data['id_buku']; ?>" class="btn btn-sm btn-info">Ubah</a>
                    <a href="?page=hapus_buku&id=<?= $data['id_buku']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus buku ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>