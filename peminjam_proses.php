<?php 
session_start();
include 'koneksi.php';

$id_user = $_SESSION['id_user'];
$id_alat = $_POST['id_alat'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];

// Simpan dengan status 'Menunggu' agar perlu dikonfirmasi petugas/admin
$sql = "INSERT INTO peminjaman (id_user, id_alat, tgl_pinjam, tgl_kembali, status) 
        VALUES ('$id_user', '$id_alat', '$tgl_pinjam', '$tgl_kembali', 'Menunggu')";

if(mysqli_query($koneksi, $sql)){
    header("location:peminjam_dashboard.php?pesan=berhasil");
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>