<?php 
session_start();
include 'koneksi.php';

// Menangkap data dari form
$id_user     = $_POST['id_user'];
$id_alat     = $_POST['id_alat'];
$tgl_pinjam  = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];
$status      = "Menunggu"; // Status default awal

// Query input ke tabel peminjaman
$query = mysqli_query($koneksi, "INSERT INTO peminjaman (id_user, id_alat, tgl_pinjam, tgl_kembali, status) 
                                 VALUES ('$id_user', '$id_alat', '$tgl_pinjam', '$tgl_kembali', '$status')");

if($query){
    // Jika berhasil, arahkan ke halaman index peminjaman
    header("location:peminjaman_index.php");
} else {
    // Jika gagal, tampilkan pesan error database
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>