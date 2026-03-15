<?php 
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$login = mysqli_query($koneksi,"select * from users where username='$username' and password='$password'");
$cek = mysqli_num_rows($login);

if($cek > 0){
    $data = mysqli_fetch_assoc($login);
    
    // MENYIMPAN DATA KE DALAM SESSION
    $_SESSION['id_user']  = $data['id_user']; 
    $_SESSION['username'] = $data['username'];
    $_SESSION['nama']     = $data['nama']; // <-- BARIS WAJIB AGAR TIDAK WARNING
    $_SESSION['level']    = $data['level']; 

    if($data['level']=="admin"){
        header("location:admin_dashboard.php");
    }else if($data['level']=="petugas"){
        header("location:petugas_dashboard.php");
    }else if($data['level']=="peminjam"){
        header("location:peminjam_dashboard.php");
    }
}else{
    header("location:login.php?pesan=gagal");
}
?>