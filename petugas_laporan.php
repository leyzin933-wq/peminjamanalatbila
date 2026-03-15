<?php 
session_start();
include 'koneksi.php';

// Proteksi halaman petugas
if($_SESSION['level'] != "petugas"){
    header("location:login.php");
}

// Menangkap data filter tanggal dari form
$tgl_mulai = isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : "";
$tgl_selesai = isset($_GET['tgl_selesai']) ? $_GET['tgl_selesai'] : "";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman - SMK N 3 TELUK KUANTAN</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background: #fff; }
        .header { text-align: center; margin-bottom: 20px; }
        .line { border-bottom: 3px double #000; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; font-size: 12px; }
        th { background-color: #f2f2f2; }
        .filter-box { background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #ddd; }
        .btn { padding: 8px 15px; cursor: pointer; border-radius: 5px; border: none; font-weight: bold; }
        .btn-filter { background: #4682B4; color: white; }
        .btn-print { background: #2ecc71; color: white; text-decoration: none; display: inline-block; }
        
        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .filter-box { display: none; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2 style="margin:0;">LAPORAN RIWAYAT PEMINJAMAN ALAT</h2>
        <h3 style="margin:5px 0;">SMK NEGERI 3 TELUK KUANTAN</h3>
        <?php if($tgl_mulai != "" && $tgl_selesai != ""): ?>
            <p>Periode: <?php echo date('d/m/Y', strtotime($tgl_mulai)); ?> s/d <?php echo date('d/m/Y', strtotime($tgl_selesai)); ?></p>
        <?php endif; ?>
        <small>Dicetak oleh Petugas: <?php echo $_SESSION['nama']; ?></small>
        <div class="line"></div>
    </div>

    <div class="filter-box no-print">
        <form method="GET" action="">
            <label>Dari Tanggal: </label>
            <input type="date" name="tgl_mulai" value="<?php echo $tgl_mulai; ?>" required>
            <label> Sampai Tanggal: </label>
            <input type="date" name="tgl_selesai" value="<?php echo $tgl_selesai; ?>" required>
            <button type="submit" class="btn btn-filter">🔍 Filter Data</button>
            <a href="petugas_laporan.php" class="btn" style="background:#ccc; color:black; text-decoration:none;">Reset</a>
            
            <?php if($tgl_mulai != ""): ?>
                <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Laporan</button>
            <?php endif; ?>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Nama Alat</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            
            // Logika Query: Jika filter diisi, gunakan WHERE BETWEEN
            if($tgl_mulai != "" && $tgl_selesai != ""){
                $sql = "SELECT peminjaman.*, users.nama, alat.nama_alat 
                        FROM peminjaman 
                        JOIN users ON peminjaman.id_user = users.id_user 
                        JOIN alat ON peminjaman.id_alat = alat.id_alat 
                        WHERE tgl_pinjam BETWEEN '$tgl_mulai' AND '$tgl_selesai'
                        ORDER BY tgl_pinjam DESC";
            } else {
                // Tampilkan pesan jika filter belum dipilih
                echo "<tr><td colspan='6'>Silakan pilih rentang tanggal untuk menampilkan data.</td></tr>";
                $sql = ""; 
            }

            if($sql != ""){
                $query = mysqli_query($koneksi, $sql);
                while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $d['nama']; ?></td>
                        <td><?php echo $d['nama_alat']; ?></td>
                        <td><?php echo date('d-m-Y', strtotime($d['tgl_pinjam'])); ?></td>
                        <td><?php echo ($d['tgl_kembali'] != "0000-00-00") ? date('d-m-Y', strtotime($d['tgl_kembali'])) : "-"; ?></td>
                        <td><?php echo strtoupper($d['status']); ?></td>
                    </tr>
                    <?php 
                }
            }
            ?>
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right; font-size: 12px;">
        <p>Teluk Kuantan, <?php echo date('d F Y'); ?></p>
        <br><br><br>
        <p><b>( <?php echo $_SESSION['nama']; ?> )</b></p>
        <p>Petugas Inventaris</p>
    </div>

</body>
</html>