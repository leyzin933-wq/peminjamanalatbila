<?php 
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$id_admin = $_SESSION['id_user']; // Mengambil ID Admin yang sedang login

// 1. Hapus data di tabel anak (peminjaman) terlebih dahulu agar tidak error Foreign Key
mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_user='$id'");

// 2. Tambahkan pencatatan Log Aktivitas
$aktivitas = "Admin menghapus User ID: $id beserta riwayat peminjamannya";
mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_user, aktivitas) VALUES ('$id_admin', '$aktivitas')");

// 3. Baru hapus data di tabel induk (users)
mysqli_query($koneksi, "DELETE FROM users WHERE id_user='$id'");

header("location:user_index.php");
?>