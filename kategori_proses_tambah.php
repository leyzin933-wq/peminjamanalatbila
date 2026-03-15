<?php 
include 'koneksi.php';

$nama_kategori = $_POST['nama_kategori'];

// Query Insert sesuai struktur tabel di dokumen [cite: 70]
mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$nama_kategori')");

// Kembali ke halaman daftar kategori
header("location:kategori_index.php");
?>