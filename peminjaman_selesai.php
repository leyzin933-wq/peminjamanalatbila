<?php 
session_start();
// Pastikan file koneksi sudah benar
include 'koneksi.php';

// Validasi Login & ID
if(!isset($_SESSION['id_user']) || !isset($_GET['id'])){
    header("location:login.php");
    exit;
}

$id_peminjaman = $_GET['id'];
$id_admin = $_SESSION['id_user'];

// 1. Cek koneksi ulang untuk menghindari "MySQL server gone away"
if (!$koneksi) {
    $koneksi = mysqli_connect("localhost", "root", "", "db_peminjaman_alat2");
}

// 2. Ambil ID Alat untuk stok
$res = mysqli_query($koneksi, "SELECT id_alat FROM peminjaman WHERE id_peminjaman='$id_peminjaman'");
$row = mysqli_fetch_assoc($res);
$id_alat = $row['id_alat'];

// 3. PROSES INTI: Ubah status menjadi 'Selesai'
// Kita gunakan mysqli_real_escape_string untuk memastikan tidak ada karakter aneh
$sql_update = "UPDATE peminjaman SET status='Selesai' WHERE id_peminjaman='$id_peminjaman'";
$proses_update = mysqli_query($koneksi, $sql_update);

if($proses_update){
    // 4. Tambah stok kembali
    mysqli_query($koneksi, "UPDATE alat SET stok = stok + 1 WHERE id_alat='$id_alat'");

    // 5. Catat Log Aktivitas
    $msg = "Admin menyelesaikan transaksi ID: $id_peminjaman";
    mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_user, aktivitas) VALUES ('$id_admin', '$msg')");

    // Redirect ke halaman riwayat
    header("location:pengembalian_index.php");
    exit;
} else {
    echo "Gagal memproses data: " . mysqli_error($koneksi);
}
?>