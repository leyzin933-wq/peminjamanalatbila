<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] != "petugas"){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Alat - Petugas</title>
    <style>
        body { background: #fdf5e6; font-family: sans-serif; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4682B4; color: white; padding: 12px; }
        td { border-bottom: 1px solid #ddd; padding: 10px; text-align: center; }
        .btn-back { display: inline-block; margin-bottom: 20px; color: #4682B4; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <a href="petugas_dashboard.php" class="btn-back">⬅ Kembali</a>
        <h2>Daftar Inventaris Alat</h2>
        <table>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                
            </tr>
            <?php 
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT alat.*, kategori.nama_kategori FROM alat JOIN kategori ON alat.id_kategori = kategori.id_kategori");
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['nama_alat']; ?></td>
                    <td><?php echo $d['nama_kategori']; ?></td>
                    <td><?php echo $d['stok']; ?></td>
                
                </tr>
                <?php 
            }
            ?>
        </table>
    </div>
</body>
</html>