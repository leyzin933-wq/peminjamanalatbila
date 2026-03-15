<?php 
session_start();
include 'koneksi.php';

if($_SESSION['level'] != "petugas"){
    header("location:login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Pengembalian - Petugas</title>
    <style>
        body { background: #fdf5e6; font-family: sans-serif; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #deb887; color: white; padding: 12px; }
        td { border-bottom: 1px solid #ddd; padding: 10px; text-align: center; }
        .btn-kembali { background: #2ecc71; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-back { display: inline-block; margin-bottom: 20px; color: #deb887; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <a href="petugas_dashboard.php" class="btn-back">⬅ Kembali ke Dashboard</a>
    <h2>Daftar Alat Belum Kembali</h2>
    <p>Klik tombol "Proses Kembali" jika alat sudah diterima dalam kondisi baik.</p>

    <table>
        <tr>
            <th>No</th>
            <th>Peminjam</th>
            <th>Nama Alat</th>
            <th>Tgl Pinjam</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php 
        $no = 1;
        // Hanya ambil data yang statusnya 'Disetujui' (sedang dipinjam)
        $sql = "SELECT peminjaman.*, users.nama, alat.nama_alat 
                FROM peminjaman 
                JOIN users ON peminjaman.id_user = users.id_user 
                JOIN alat ON peminjaman.id_alat = alat.id_alat 
                WHERE status='Disetujui' 
                ORDER BY id_peminjaman DESC";
        $query = mysqli_query($koneksi, $sql);

        if(mysqli_num_rows($query) == 0){
            echo "<tr><td colspan='6'><i>Semua alat sudah dikembalikan.</i></td></tr>";
        }

        while($d = mysqli_fetch_array($query)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td><?php echo $d['nama_alat']; ?></td>
                <td><?php echo $d['tgl_pinjam']; ?></td>
                <td><b style="color: green;"><?php echo $d['status']; ?></b></td>
                <td>
                    <a href="petugas_proses_kembali.php?id=<?php echo $d['id_peminjaman']; ?>" 
                       class="btn-kembali" onclick="return confirm('Apakah alat ini sudah benar-benar kembali?')">Proses Kembali</a>
                </td>
            </tr>
            <?php 
        }
        ?>
    </table>
</div>

</body>
</html>