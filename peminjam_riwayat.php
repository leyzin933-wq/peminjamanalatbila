<?php 
session_start();
include 'koneksi.php';

// Proteksi halaman: Hanya peminjam yang bisa akses
if($_SESSION['level'] != "peminjam"){
    header("location:login.php");
}

$id_user = $_SESSION['id_user'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Pinjaman Saya</title>
    <style>
        body { background: #e0f7fa; font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #00897b; color: white; padding: 12px; }
        td { border-bottom: 1px solid #ddd; padding: 12px; text-align: center; }
        
        /* Pewarnaan Status */
        .badge { padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .status-menunggu { background: #ffeaa7; color: #d35400; }
        .status-disetujui { background: #55efc4; color: #00b894; }
        .status-ditolak { background: #ff7675; color: #d63031; }
        
        .btn-back { text-decoration: none; color: #00897b; font-weight: bold; display: inline-block; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="container">
    <a href="peminjam_dashboard.php" class="btn-back">⬅ Kembali ke Dashboard</a>
    <h2>Riwayat Peminjaman Anda</h2>
    <p>Berikut adalah status pengajuan peminjaman alat Anda:</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Tanggal Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            // Query JOIN untuk mengambil nama alat berdasarkan id_user yang login
            $sql = "SELECT peminjaman.*, alat.nama_alat 
                    FROM peminjaman 
                    JOIN alat ON peminjaman.id_alat = alat.id_alat 
                    WHERE peminjaman.id_user = '$id_user' 
                    ORDER BY id_peminjaman DESC";
            
            $query = mysqli_query($koneksi, $sql);

            if(mysqli_num_rows($query) == 0){
                echo "<tr><td colspan='5'><i>Anda belum pernah meminjam alat.</i></td></tr>";
            }

            while($d = mysqli_fetch_array($query)){
                // Tentukan class warna berdasarkan status
                $status = strtolower($d['status']);
                $badge_class = "status-" . $status;
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><b><?php echo $d['nama_alat']; ?></b></td>
                    <td><?php echo date('d M Y', strtotime($d['tgl_pinjam'])); ?></td>
                    <td><?php echo date('d M Y', strtotime($d['tgl_kembali'])); ?></td>
                    <td>
                        <span class="badge <?php echo $badge_class; ?>">
                            <?php echo $d['status']; ?>
                        </span>
                    </td>
                </tr>
                <?php 
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>