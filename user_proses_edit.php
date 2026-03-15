<?php 
include 'koneksi.php';

// Menangkap data yang dikirim dari form
$id = $_POST['id_user'];
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$level = $_POST['level'];

// Logika jika password diubah atau tidak
if(empty($password)){
    // Jika password kosong, update data selain password
    mysqli_query($koneksi, "UPDATE users SET nama='$nama', username='$username', level='$level' WHERE id_user='$id'");
} else {
    // Jika password diisi, update semua termasuk password baru
    mysqli_query($koneksi, "UPDATE users SET nama='$nama', username='$username', password='$password', level='$level' WHERE id_user='$id'");
}

// Mengalihkan halaman kembali ke index
header("location:user_index.php");
?>