<?php 
session_start();
include 'koneksi.php';
if($_SESSION['level'] == ""){ header("location:login.php"); }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pengembalian - Admin</title>
    <style>
        body { background: #f0f8ff; font-family: sans-serif; display: flex; justify-content: center; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 95%; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #87CEEB; color: white; padding: 12px; }
        td { border: 1px solid #ddd; padding: 10px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <h2 style="color: #FF69B4;">Riwayat Pengembalian Alat</h2>
        <a href="admin_dashboard.php" style="text-decoration:none; color:#3498db;">⬅ Kembali ke Dashboard</a>
        
        <table>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Nama Alat</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali (Rencana)</th>
                <th>Status</th>
            </tr>
            <?php 
            $no = 1;
            // QUERY BARU: Menggunakan LIKE untuk menghindari masalah spasi atau huruf kapital
            $sql = "SELECT peminjaman.*, users.nama, alat.nama_alat 
                    FROM peminjaman 
                    JOIN users ON peminjaman.id_user = users.id_user 
                    JOIN alat ON peminjaman.id_alat = alat.id_alat 
                    WHERE peminjaman.status LIKE '%Selesai%' 
                    ORDER BY id_peminjaman DESC";
            
            $query = mysqli_query($koneksi, $sql);
            
            if(mysqli_num_rows($query) > 0){
                while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><b><?php echo $d['nama']; ?></b></td>
                        <td><?php echo $d['nama_alat']; ?></td>
                        <td><?php echo $d['tgl_pinjam']; ?></td>
                        <td><?php echo $d['tgl_kembali']; ?></td>
                        <td><span style="color:green; font-weight:bold;">Selesai Dikembalikan</span></td>
                    </tr>
                    <?php 
                }
            } else {
                // DEBUG: Jika masih kosong, kita cek apakah ada data 'Selesai' di tabel
                $cek_db = mysqli_query($koneksi, "SELECT count(*) as total FROM peminjaman WHERE status='Selesai'");
                $r = mysqli_fetch_array($cek_db);
                echo "<tr><td colspan='6'>Belum ada data pengembalian. (Di Database terdeteksi: ".$r['total']." data Selesai)</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>