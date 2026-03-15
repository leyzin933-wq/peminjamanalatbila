<?php 
include 'koneksi.php';
$nama = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$level = $_POST['level'];

mysqli_query($koneksi, "INSERT INTO users (nama, username, password, level) VALUES ('$nama', '$username', '$password', '$level')");
header("location:user_index.php");
?>