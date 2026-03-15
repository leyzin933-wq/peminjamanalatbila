<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] != "admin"){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
    <style>
        body { background: #f0f8ff; font-family: sans-serif; display: flex; justify-content: center; padding: 20px; }
        .table-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 80%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #87CEEB; color: white; padding: 10px; }
        td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        .btn-tambah { background: #FF69B4; color: white; padding: 10px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="table-container">
        <h2>Manajemen User</h2>
        <a href="admin_dashboard.php" style="margin-right: 10px;">⬅ Kembali</a>
        <a href="user_tambah.php" class="btn-tambah">+ Tambah User</a>
        
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1;
            $query = mysqli_query($koneksi, "SELECT * FROM users");
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['nama']; ?></td>
                    <td><?php echo $d['username']; ?></td>
                    <td><?php echo $d['level']; ?></td>
                    <td>
                        <a href="user_edit.php?id=<?php echo $d['id_user']; ?>">Edit</a> | 
                        <a href="user_hapus.php?id=<?php echo $d['id_user']; ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php 
            }
            ?>
        </table>
    </div>
</body>
</html>