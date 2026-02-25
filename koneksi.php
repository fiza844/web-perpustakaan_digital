<?php
session_start();

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

$koneksi = mysqli_connect("localhost", "root", "", "e_perpus");

// Check connection
if (mysqli_connect_errno()){
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>