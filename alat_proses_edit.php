<?php 
include 'koneksi.php';

$id          = $_POST['id_alat'];
$nama_alat   = $_POST['nama_alat'];
$id_kategori = $_POST['id_kategori'];
$stok        = $_POST['stok'];
$kondisi     = $_POST['kondisi'];

mysqli_query($koneksi, "UPDATE alat SET 
    id_kategori='$id_kategori', 
    nama_alat='$nama_alat', 
    stok='$stok', 
    kondisi='$kondisi' 
    WHERE id_alat='$id'");

header("location:alat_index.php");
?>