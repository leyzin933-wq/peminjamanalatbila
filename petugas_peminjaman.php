<?php 
session_start();
include 'koneksi.php';

// Cek apakah yang login adalah petugas
if($_SESSION['level'] != "petugas"){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Verifikasi Peminjaman - Petugas</title>
    <style>
        body { background: #fdf5e6; font-family: sans-serif; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4682B4; color: white; padding: 12px; }
        td { border-bottom: 1px solid #ddd; padding: 10px; text-align: center; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 5px; color: white; font-size: 13px; font-weight: bold; }
        .btn-setuju { background: #2ecc71; }
        .btn-tolak { background: #e74c3c; }
        .btn-back { display: inline-block; margin-bottom: 20px; color: #4682B4; text-decoration: none; }
    </style>
</head>
<body>

<div class="container">
    <a href="petugas_dashboard.php" class="btn-back">⬅ Kembali ke Dashboard</a>
    <h2>Persetujuan Peminjaman Alat</h2>
    <p>Daftar permintaan peminjaman yang menunggu konfirmasi Anda:</p>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Peminjam</th>
            <th>Nama Alat</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $no = 1;
        // Mengambil data yang statusnya 'Menunggu' dengan JOIN tabel user dan alat
        $sql = "SELECT peminjaman.*, users.nama, alat.nama_alat 
                FROM peminjaman 
                JOIN users ON peminjaman.id_user = users.id_user 
                JOIN alat ON peminjaman.id_alat = alat.id_alat 
                WHERE status='Menunggu' 
                ORDER BY id_peminjaman DESC";
        $query = mysqli_query($koneksi, $sql);
        
        if(mysqli_num_rows($query) == 0){
            echo "<tr><td colspan='6'><i>Tidak ada permintaan peminjaman baru.</i></td></tr>";
        }

        while($d = mysqli_fetch_array($query)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['nama_alat']; ?></td>
                <td><?php echo $d['tgl_pinjam']; ?></td>
                <td><?php echo $d['tgl_kembali']; ?></td>
                <td>
                    <a href="petugas_proses_konfirmasi.php?id=<?php echo $d['id_peminjaman']; ?>&aksi=setuju" 
                       class="btn btn-setuju" onclick="return confirm('Setujui peminjaman ini?')">Setuju</a>
                    
                    <a href="petugas_proses_konfirmasi.php?id=<?php echo $d['id_peminjaman']; ?>&aksi=tolak" 
                       class="btn btn-tolak" onclick="return confirm('Tolak peminjaman ini?')">Tolak</a>
                </td>
            </tr>
            <?php 
        }
        ?>
    </table>
</div>

</body>
</html>