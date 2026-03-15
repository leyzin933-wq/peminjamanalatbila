<?php 
include 'koneksi.php';

$nama_alat   = $_POST['nama_alat'];
$id_kategori = $_POST['id_kategori'];
$stok        = $_POST['stok'];
$kondisi     = $_POST['kondisi'];

// Query simpan ke tabel alat [cite: 74-79]
mysqli_query($koneksi, "INSERT INTO alat (id_kategori, nama_alat, stok, kondisi) 
                        VALUES ('$id_kategori', '$nama_alat', '$stok', '$kondisi')");

header("location:alat_index.php");
?>