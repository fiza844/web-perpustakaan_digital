<?php
// CEK APAKAH SESSION SUDAH DIMULAI
// Fungsi: Memulai session untuk menyimpan data login user
if(session_status() == PHP_SESSION_NONE){
    session_start(); // Mulai session jika belum ada
}

// KONEKSI KE DATABASE
// Parameter: host, username, password, nama_database
$koneksi = mysqli_connect("localhost", "root", "", "e_perpus");

// CEK KONEKSI GAGAL
if (mysqli_connect_errno()){
    // Tampilkan pesan error jika koneksi gagal
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>