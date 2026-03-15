<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_peminjaman_alat2");

// Cek koneksi
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>