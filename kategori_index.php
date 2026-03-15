<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] != "admin"){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kategori Alat</title>
    <style>
        body { background: #f0f8ff; font-family: sans-serif; display: flex; justify-content: center; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 600px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #FFC0CB; color: #333; padding: 12px; border-bottom: 2px solid #FF69B4; }
        td { border-bottom: 1px solid #ddd; padding: 10px; text-align: center; }
        .btn-tambah { background: #87CEEB; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-tambah:hover { background: #5f9ea0; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: #FF69B4;">Manajemen Kategori Alat</h2>
        <div style="margin-bottom: 20px;">
            <a href="admin_dashboard.php" style="text-decoration: none; color: #666;">⬅ Kembali</a>
            <a href="kategori_tambah.php" class="btn-tambah" style="float: right;">+ Tambah Kategori</a>
        </div>
        
        <table>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM kategori");
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['nama_kategori']; ?></td>
                    <td>
                        <a href="kategori_edit.php?id=<?php echo $d['id_kategori']; ?>" style="color: blue; text-decoration: none;">Edit</a> | 
                        <a href="kategori_hapus.php?id=<?php echo $d['id_kategori']; ?>" style="color: red; text-decoration: none;" onclick="return confirm('Hapus kategori ini? Semua alat dengan kategori ini mungkin akan bermasalah.')">Hapus</a>
                    </td>
                </tr>
                <?php 
            }
            ?>
        </table>
    </div>
</body>
</html>