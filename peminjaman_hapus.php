<?php 
session_start();
include 'koneksi.php';

$id_user_admin = $_SESSION['id_user'];
$id_peminjaman = $_GET['id'];

// 1. Catat ke log dulu sebelum datanya dihapus
$aktivitas = "Admin menghapus data peminjaman ID $id_peminjaman";
mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_user, aktivitas) VALUES ('$id_user_admin', '$aktivitas')");

// 2. Hapus data dari tabel peminjaman
mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman='$id_peminjaman'");

header("location:peminjaman_index.php");
?>