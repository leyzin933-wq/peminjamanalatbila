<?php 
include 'koneksi.php';

// Menangkap id yang dikirim dari URL
$id = $_GET['id'];

// Menghapus data dari tabel kategori
// Catatan: Jika ada alat yang menggunakan kategori ini, pastikan tabel alat 
// sudah diatur ON DELETE CASCADE atau hapus dulu data alatnya agar tidak error.
mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'");

// Mengalihkan halaman kembali ke kategori_index.php
header("location:kategori_index.php");
?>