<?php 
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if(!isset($_SESSION['nama'])){ header("location:login.php"); }

// Ambil nama user yang login untuk tanda tangan
$nama_user_login = $_SESSION['nama'];

// Logika Filter Tanggal
$filter_sql = "";
$tgl_awal = isset($_GET['tgl_awal']) ? $_GET['tgl_awal'] : '';
$tgl_akhir = isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '';

if(!empty($tgl_awal) && !empty($tgl_akhir)){
    $filter_sql = " WHERE peminjaman.tgl_pinjam BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Peminjaman Alat</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        .filter-section { margin-bottom: 20px; background: #f9f9f9; padding: 15px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: center; font-size: 12px; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .btn { padding: 8px 15px; cursor: pointer; border: none; border-radius: 4px; text-decoration: none; }
        .btn-print { background: #FF69B4; color: white; }
        .btn-filter { background: #3498db; color: white; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN PEMINJAMAN ALAT</h2>
        <p>SMK NEGERI 3 TELUK KUANTAN</p>
    </div>

    <div class="filter-section no-print">
        <form method="GET">
            Dari: <input type="date" name="tgl_awal" value="<?php echo $tgl_awal; ?>">
            Sampai: <input type="date" name="tgl_akhir" value="<?php echo $tgl_akhir; ?>">
            <button type="submit" class="btn btn-filter">Filter Data</button>
            <a href="laporan_peminjaman.php" class="btn" style="background:#95a5a6; color:white;">Reset</a>
        </form>
    </div>

    <button class="btn btn-print no-print" onclick="window.print()">Cetak Laporan / Simpan PDF</button>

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
            $sql = "SELECT peminjaman.*, users.nama as nama_peminjam, alat.nama_alat 
                    FROM peminjaman 
                    JOIN users ON peminjaman.id_user = users.id_user 
                    JOIN alat ON peminjaman.id_alat = alat.id_alat 
                    $filter_sql 
                    ORDER BY tgl_pinjam DESC";
            $query = mysqli_query($koneksi, $sql);
            
            // Perbaikan: Menggunakan struktur while yang lebih aman
            while($d = mysqli_fetch_array($query)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['nama_peminjam']; ?></td>
                    <td><?php echo $d['nama_alat']; ?></td>
                    <td><?php echo $d['tgl_pinjam']; ?></td>
                    <td><?php echo $d['tgl_kembali']; ?></td>
                    <td><?php echo $d['status']; ?></td>
                </tr>
                <?php 
            }
            ?>
        </tbody>
    </table>

    <div style="margin-top: 50px; float: right; text-align: center; margin-right: 50px;">
        <p>Teluk Kuantan, <?php echo date('d-m-Y'); ?></p>
        <p>Dicetak oleh: <b><?php echo $nama_user_login; ?></b></p>
        <br><br><br>
        <p><b>( <?php echo $nama_user_login; ?> )</b></p>
    </div>

</body>
</html>