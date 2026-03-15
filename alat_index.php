<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] == ""){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Alat</title>
    <style>
        body { background: #f0f8ff; font-family: sans-serif; display: flex; justify-content: center; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 90%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #87CEEB; color: white; padding: 12px; }
        td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        .btn-tambah { background: #FF69B4; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-size: 12px; }
        .bg-baik { background: #2ecc71; }
        .bg-rusak { background: #e74c3c; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Alat</h2>
        <a href="admin_dashboard.php" style="margin-right: 15px;">⬅ Kembali</a>
        <a href="alat_tambah.php" class="btn-tambah">+ Tambah Alat</a>
        
        <table>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1;
            // Query untuk menggabungkan tabel alat dan kategori
            $sql = "SELECT alat.*, kategori.nama_kategori 
                    FROM alat 
                    JOIN kategori ON alat.id_kategori = kategori.id_kategori";
            
            $query = mysqli_query($koneksi, $sql);

            if (!$query) {
                die("Gagal mengambil data: " . mysqli_error($koneksi));
            }

            while($d = mysqli_fetch_array($query)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama_alat']; ?></td>
                <td><?php echo $d['nama_kategori']; ?></td>
                <td><?php echo $d['stok']; ?></td>
                <td>
                    <span class="badge <?php echo ($d['kondisi'] == 'Baik') ? 'bg-baik' : 'bg-rusak'; ?>">
                        <?php echo $d['kondisi']; ?>
                    </span>
                </td>
                <td>
                    <a href="alat_edit.php?id=<?php echo $d['id_alat']; ?>">Edit</a> | 
                    <a href="alat_hapus.php?id=<?php echo $d['id_alat']; ?>" onclick="return confirm('Hapus alat ini?')">Hapus</a>
                </td>
            </tr>
            <?php 
            }
            ?>
        </table>
    </div>
</body>
</html>