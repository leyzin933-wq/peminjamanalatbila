<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] != "admin"){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Log Aktivitas Admin</title>
    <style>
        body { background: #f0f8ff; font-family: sans-serif; display: flex; justify-content: center; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 80%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #FFC0CB; padding: 12px; border-bottom: 2px solid #FF69B4; }
        td { border-bottom: 1px solid #ddd; padding: 10px; font-size: 14px; }
        .waktu { color: #888; font-style: italic; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: #FF69B4;">Catatan Aktivitas Sistem</h2>
        <a href="admin_dashboard.php">⬅ Kembali ke Dashboard</a>
        
        <table>
            <tr>
                <th>No</th>
                <th>User</th>
                <th>Aktivitas</th>
                <th>Waktu</th>
            </tr>
            <?php 
            $no = 1;
            // Join dengan tabel users untuk tahu siapa yang beraksi
            $sql = "SELECT log_aktivitas.*, users.nama FROM log_aktivitas 
                    JOIN users ON log_aktivitas.id_user = users.id_user 
                    ORDER BY waktu DESC";
            $query = mysqli_query($koneksi, $sql);
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td align="center"><?php echo $no++; ?></td>
                    <td><b><?php echo $d['nama']; ?></b></td>
                    <td><?php echo $d['aktivitas']; ?></td>
                    <td class="waktu"><?php echo $d['waktu']; ?></td>
                </tr>
                <?php 
            }
            ?>
        </table>
    </div>
</body>
</html>