<?php 
session_start();
include 'koneksi.php';

$id = $_GET['id'];

// 1. Ambil data peminjaman untuk mendapatkan id_alat dan jumlah yang dipinjam
$data = mysqli_query($koneksi, "SELECT id_alat, jumlah FROM peminjaman WHERE id_peminjaman='$id'");
$d = mysqli_fetch_array($data);
$id_alat = $d['id_alat'];
$jumlah_pinjam = $d['jumlah']; // Ambil jumlah asli yang dipinjam

// 2. Update status peminjaman menjadi 'Dikembalikan'
$update_peminjaman = mysqli_query($koneksi, "UPDATE peminjaman SET status='Dikembalikan' WHERE id_peminjaman='$id'");

if($update_peminjaman){
    // 3. Tambah stok alat sesuai jumlah yang dikembalikan (jangan hanya +1 jika user pinjam lebih dari 1)
    mysqli_query($koneksi, "UPDATE alat SET stok = stok + $jumlah_pinjam WHERE id_alat='$id_alat'");
    
    header("location:petugas_pengembalian.php?pesan=sukses");
} else {
    echo "Gagal memproses pengembalian: " . mysqli_error($koneksi);
}
?>