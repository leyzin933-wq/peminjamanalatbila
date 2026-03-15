<?php 
session_start();

// Menghapus semua session
session_destroy();

// Mengalihkan halaman ke login.php dengan pesan logout
header("location:login.php?pesan=logout");
?>