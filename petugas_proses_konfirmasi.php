<?php 
session_start();
include 'koneksi.php';

$id = $_GET['id'];
$aksi = $_GET['aksi'];

if($aksi == "setuju"){
    // 1. Update status jadi Disetujui
    mysqli_query($koneksi, "UPDATE peminjaman SET status='Disetujui' WHERE id_peminjaman='$id'");
    
    // 2. Ambil ID alat untuk mengurangi stok
    $data = mysqli_query($koneksi, "SELECT id_alat FROM peminjaman WHERE id_peminjaman='$id'");
    $d = mysqli_fetch_array($data);
    $id_alat = $d['id_alat'];
    
    // 3. Kurangi stok alat karena sudah dibawa peminjam
    mysqli_query($koneksi, "UPDATE alat SET stok = stok - 1 WHERE id_alat='$id_alat'");

} else if($aksi == "tolak"){
    // Update status jadi Ditolak
    mysqli_query($koneksi, "UPDATE peminjaman SET status='Ditolak' WHERE id_peminjaman='$id'");
}

header("location:petugas_peminjaman.php");
?>