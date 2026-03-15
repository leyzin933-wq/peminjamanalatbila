<?php 
session_start();
include 'koneksi.php';

$id = $_POST['id_kategori'];
$nama = $_POST['nama_kategori'];
$id_admin = $_SESSION['id_user'];

// Update data kategori
$update = mysqli_query($koneksi, "UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori='$id'");

if($update){
    // Catat ke log aktivitas
    $aktivitas = "Admin mengubah kategori ID $id menjadi $nama";
    mysqli_query($koneksi, "INSERT INTO log_aktivitas (id_user, aktivitas) VALUES ('$id_admin', '$aktivitas')");

    header("location:kategori_index.php");
} else {
    echo "Gagal mengupdate data: " . mysqli_error($koneksi);
}
?>