<?php 
session_start();
include 'koneksi.php';
$id_alat = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat='$id_alat'");
$data = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Formulir Peminjaman</title>
    <style>
        body { background: #e0f7fa; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: white; padding: 30px; border-radius: 15px; width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { width: 100%; padding: 12px; background: #00897b; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h3>Pinjam: <?php echo $data['nama_alat']; ?></h3>
        <form action="peminjam_proses.php" method="post">
            <input type="hidden" name="id_alat" value="<?php echo $id_alat; ?>">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" value="<?php echo date('Y-m-d'); ?>" readonly>
            <label>Rencana Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" required min="<?php echo date('Y-m-d'); ?>">
            <button type="submit" class="btn">Kirim Permintaan</button>
            <a href="peminjam_dashboard.php" style="display:block; text-align:center; margin-top:10px; color:#666; text-decoration:none;">Batal</a>
        </form>
    </div>
</body>
</html>