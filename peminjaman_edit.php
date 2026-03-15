<?php 
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT peminjaman.*, users.nama, alat.nama_alat 
                                FROM peminjaman 
                                JOIN users ON peminjaman.id_user = users.id_user 
                                JOIN alat ON peminjaman.id_alat = alat.id_alat 
                                WHERE id_peminjaman='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Status Peminjaman</title>
    <style>
        body { background: linear-gradient(135deg, #FFC0CB 0%, #ADD8E6 100%); font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 30px; border-radius: 15px; width: 400px; }
        select, button { width: 100%; padding: 10px; margin-top: 10px; border-radius: 5px; }
        button { background: #FF69B4; color: white; border: none; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-box">
        <h3>Update Status Peminjaman</h3>
        <p>Peminjam: <b><?php echo $d['nama']; ?></b></p>
        <p>Alat: <b><?php echo $d['nama_alat']; ?></b></p>
        
        <form action="peminjaman_proses_edit.php" method="post">
            <input type="hidden" name="id_peminjaman" value="<?php echo $d['id_peminjaman']; ?>">
            <label>Ubah Status:</label>
            <select name="status">
                <option value="Menunggu" <?php if($d['status']=="Menunggu") echo "selected"; ?>>Menunggu</option>
                <option value="Disetujui" <?php if($d['status']=="Disetujui") echo "selected"; ?>>Disetujui</option>
                <option value="Ditolak" <?php if($d['status']=="Ditolak") echo "selected"; ?>>Ditolak</option>
            </select>
            <button type="submit">Update Status</button>
            <a href="peminjaman_index.php" style="display:block; text-align:center; margin-top:10px; text-decoration:none; color:gray;">Batal</a>
        </form>
    </div>
</body>
</html>