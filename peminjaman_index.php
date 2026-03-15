<?php 
session_start();
include 'koneksi.php';

// Memastikan hanya Admin yang bisa akses
if($_SESSION['level'] != "admin"){ 
    header("location:login.php"); 
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Peminjaman - Admin</title>
    <style>
        body { background: #f0f8ff; font-family: sans-serif; display: flex; justify-content: center; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 95%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #87CEEB; color: white; padding: 12px; }
        td { border: 1px solid #ddd; padding: 10px; text-align: center; font-size: 14px; }
        
        /* Gaya Status */
        .badge { padding: 5px 10px; border-radius: 4px; color: white; font-size: 12px; font-weight: bold; }
        .kuning { background: #f1c40f; } /* Menunggu */
        .hijau { background: #2ecc71; }  /* Disetujui / Selesai */
        .merah { background: #e74c3c; }   /* Ditolak */
        
        .btn-tambah { background: #FF69B4; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; float: right; font-weight: bold; }
        .action-link { text-decoration: none; color: #3498db; font-weight: bold; }
        .action-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: #FF69B4;">Data Peminjaman Alat (Global)</h2>
        <a href="admin_dashboard.php" class="action-link">⬅ Kembali ke Dashboard</a>
        <a href="peminjaman_tambah.php" class="btn-tambah">+ Input Transaksi</a>
        
        <table>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Alat</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1;
            // Join 3 tabel: peminjaman, users, dan alat
            // Hanya menampilkan yang statusnya BUKAN 'Selesai' (karena Selesai masuk ke Data Pengembalian)
            $sql = "SELECT peminjaman.*, users.nama, alat.nama_alat 
                    FROM peminjaman 
                    JOIN users ON peminjaman.id_user = users.id_user 
                    JOIN alat ON peminjaman.id_alat = alat.id_alat
                    WHERE peminjaman.status != 'Selesai'
                    ORDER BY id_peminjaman DESC";
            
            $query = mysqli_query($koneksi, $sql);
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><b><?php echo $d['nama']; ?></b></td>
                    <td><?php echo $d['nama_alat']; ?></td>
                    <td><?php echo $d['tgl_pinjam']; ?></td>
                    <td><?php echo $d['tgl_kembali']; ?></td>
                    <td>
                        <?php 
                        $st = $d['status'];
                        if($st == "Menunggu") echo "<span class='badge kuning'>Menunggu</span>";
                        elseif($st == "Disetujui") echo "<span class='badge hijau'>Disetujui</span>";
                        else echo "<span class='badge merah'>Ditolak</span>";
                        ?>
                    </td>
                    <td>
                        <a href="peminjaman_edit.php?id=<?php echo $d['id_peminjaman']; ?>" class="action-link">Ubah Status</a> | 

                        <?php if($d['status'] == 'Disetujui'){ ?>
                            <a href="peminjaman_selesai.php?id=<?php echo $d['id_peminjaman']; ?>" 
                               style="color: #2ecc71; font-weight: bold;" 
                               onclick="return confirm('Proses pengembalian alat ini?')">Selesai</a> |
                        <?php } ?>

                        <a href="peminjaman_hapus.php?id=<?php echo $d['id_peminjaman']; ?>" 
                           style="color: #e74c3c;" 
                           onclick="return confirm('Hapus data transaksi ini?')">Hapus</a>
                    </td>
                </tr>
                <?php 
            }
            ?>
        </table>
    </div>
</body>
</html>