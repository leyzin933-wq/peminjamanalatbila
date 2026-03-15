<?php 
include 'koneksi.php';

$id = $_GET['id'];

// Proses hapus berdasarkan ID
mysqli_query($koneksi, "DELETE FROM alat WHERE id_alat='$id'");

header("location:alat_index.php");
?>