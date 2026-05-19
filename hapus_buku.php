<?php
$id = (int)$_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM buku WHERE id_buku=$id");
?>
<script>
    alert('Data buku berhasil dihapus!');
    location.href = "index.php?page=buku";
</script>
