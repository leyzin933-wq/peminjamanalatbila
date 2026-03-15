<?php 
session_start();
include 'koneksi.php';

$id_user_admin = $_SESSION['id_user']; // ID Admin yang sedang login
$id_peminjaman = $_POST['id_peminjaman'];
$status_baru   = $_POST['status'];

// 1. Update status di tabel peminjaman
mysqli_query($koneksi, "UPDATE peminjaman SET status='$status_baru' WHERE id_peminjaman='$id_peminjaman'");

// 2. Catat ke tabel log_aktivitas
$aktivitas = "Admin mengubah status peminjaman ID $id_peminjaman menjadi $status_baru";
mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_user, aktivitas) VALUES ('$id_user_admin', '$aktivitas')");

header("location:peminjaman_index.php");
?>