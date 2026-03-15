<?php 
session_start();
include 'koneksi.php';

if($_SESSION['level'] != "peminjam"){
    header("location:login.php");
}

$id_user = $_SESSION['id_user'];
$p = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE id_user='$id_user' AND status='Disetujui'");
$total_dipinjam = mysqli_fetch_assoc($p)['total'];

// Logika Pencarian & Filter
$where = "WHERE stok > 0";
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';
$kat = isset($_GET['kategori']) ? $_GET['kategori'] : '';

if(!empty($cari)) $where .= " AND alat.nama_alat LIKE '%$cari%'";
if(!empty($kat)) $where .= " AND alat.id_kategori = '$kat'";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Peminjam - SMK N 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --biru-body: #e3f2fd;
            --coksu: #e6d7c3; 
            --text-coklat: #8d6e63; 
            --putih: #ffffff;
        }
        body { background: var(--biru-body); font-family: 'Poppins', sans-serif; margin: 0; padding: 40px; }
        .container { max-width: 1100px; margin: auto; }
        .header-box { background: var(--putih); padding: 30px; border-radius: 20px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; margin-bottom: 30px; }
        .logo-smk { width: 80px; margin-right: 20px; }
        .btn { padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; }
        .btn-riwayat { background: var(--coksu); color: var(--text-coklat); }
        .btn-logout { background: #e57373; color: white; }
        .card-stats { background: var(--text-coklat); color: var(--putih); padding: 20px 30px; border-radius: 15px; margin-bottom: 30px; }
        
        /* Filter Section */
        .filter-box { background: white; padding: 20px; border-radius: 15px; display: flex; gap: 10px; margin-bottom: 20px; }
        .filter-box input, .filter-box select { padding: 10px; border-radius: 8px; border: 1px solid #ddd; }
        
        .alat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 25px; }
        .alat-card { background: white; padding: 20px; border-radius: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-left: 6px solid var(--coksu); }
        .btn-pinjam { display: block; text-align: center; background: var(--text-coklat); color: white; text-decoration: none; padding: 10px; border-radius: 10px; margin-top: 15px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-box">
        <div style="display: flex; align-items: center;">
            <img src="logo_smk.png.png" alt="Logo SMK" class="logo-smk">
            <div>
                <h2 style="margin:0; color: var(--text-coklat);">Selamat Datang, <?php echo $_SESSION['nama']; ?>! 👋</h2>
                <p style="margin:5px 0 0 0; color: #777;">Sistem Inventaris SMK N 3 Teluk Kuantan</p>
            </div>
        </div>
        <div>
            <a href="peminjam_riwayat.php" class="btn btn-riwayat">Riwayat</a>
            <a href="logout.php" class="btn btn-logout">Logout</a>
        </div>
    </div>

    <div class="card-stats">
        <small>Total alat yang sedang Anda bawa:</small>
        <h2 style="margin: 5px 0;"><?php echo $total_dipinjam; ?> Alat</h2>
    </div>

    <form method="GET" class="filter-box">
        <input type="text" name="cari" placeholder="Cari nama alat..." value="<?php echo $cari; ?>">
        <select name="kategori">
            <option value="">Semua Kategori</option>
            <?php 
            $kat_query = mysqli_query($koneksi, "SELECT * FROM kategori");
            while($k = mysqli_fetch_array($kat_query)){
                echo "<option value='".$k['id_kategori']."' ".($kat == $k['id_kategori'] ? 'selected' : '').">".$k['nama_kategori']."</option>";
            }
            ?>
        </select>
        <button type="submit" class="btn btn-riwayat" style="border:none; cursor:pointer;">Filter</button>
        <a href="peminjam_dashboard.php" class="btn" style="background:#eee;">Reset</a>
    </form>

    <h3 style="color: var(--text-coklat);">Daftar Alat Tersedia</h3>
    <div class="alat-grid">
        <?php 
        $query = mysqli_query($koneksi, "SELECT alat.*, kategori.nama_kategori FROM alat JOIN kategori ON alat.id_kategori = kategori.id_kategori $where");
        if(mysqli_num_rows($query) > 0){
            while($d = mysqli_fetch_array($query)){
                echo '<div class="alat-card">
                        <h4 style="margin: 0; color: var(--text-coklat);">'.$d['nama_alat'].'</h4>
                        <p style="color: #666; font-size: 14px; margin: 10px 0;">Kategori: '.$d['nama_kategori'].'</p>
                        <div style="background: #fdfaf9; padding: 5px 10px; border-radius: 5px; display: inline-block;">Tersedia: <b>'.$d['stok'].'</b></div>
                        <a href="peminjam_form.php?id='.$d['id_alat'].'" class="btn-pinjam">Ajukan Pinjaman</a>
                      </div>';
            }
        } else {
            echo "<p>Tidak ada alat yang ditemukan.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>