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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam Cat Edition - SMK N 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --purple-light: #f3e5f5;
            --purple-soft: #e1bee7;
            --purple-accent: #ba68c8;
            --purple-dark: #9c27b0;
            --putih: #ffffff;
            --cat-bg: rgba(255, 255, 255, 0.85);
            --ear-pink: #ffdae9;
        }

        /* --- KURSOR IMUT --- */
        * {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%23ba68c8' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), auto !important;
        }

        body { 
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%); 
            font-family: 'Poppins', sans-serif; 
            margin: 0; padding: 80px 20px; 
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- IKON BERTEBARAN --- */
        .floating-icons {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none; z-index: 1000;
        }
        .icon-cute {
            position: absolute; color: rgba(186, 104, 200, 0.4);
            animation: moveAround 10s infinite linear;
        }
        @keyframes moveAround {
            0% { transform: translateY(110vh) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
        }

        /* --- KARAKTER JALAN --- */
        .walking-area {
            position: fixed; bottom: 0; left: 0; width: 100%; height: 60px;
            pointer-events: none; z-index: 1001;
        }
        .walker { position: absolute; bottom: 5px; font-size: 35px; animation: walk 15s linear infinite; }
        @keyframes walk {
            0% { left: -50px; transform: scaleX(1); }
            50% { left: 100%; transform: scaleX(1); }
            51% { transform: scaleX(-1); }
            100% { left: -50px; transform: scaleX(-1); }
        }

        .container { max-width: 1100px; margin: auto; position: relative; z-index: 10; }

        /* --- REVISI: BORDER KEPALA MIYAW (TELINGA RUNCING) --- */
        .cat-head-element {
            position: relative;
            background: var(--cat-bg); 
            backdrop-filter: blur(10px);
            border: 4px solid white;
            border-radius: 65px 65px 50px 50px; 
            box-shadow: 0 10px 25px rgba(186, 104, 200, 0.15); 
        }

        .cat-head-element::before,
        .cat-head-element::after {
            content: '';
            position: absolute;
            width: 65px; 
            height: 75px;
            background: var(--cat-bg);
            border: 4px solid white;
            top: -42px;
            z-index: -1;
            /* Bentuk telinga runcing ke atas */
            border-radius: 50% 50% 10% 10% / 80% 80% 20% 20%;
        }

        /* Telinga Kiri Miyaw */
        .cat-head-element::before {
            left: 20px;
            transform: rotate(-15deg);
            background: radial-gradient(circle at center, var(--ear-pink) 35%, var(--cat-bg) 36%);
        }

        /* Telinga Kanan Miyaw */
        .cat-head-element::after {
            right: 20px;
            transform: rotate(15deg);
            background: radial-gradient(circle at center, var(--ear-pink) 35%, var(--cat-bg) 36%);
        }

        /* --- ELEMENT STYLING --- */
        .header-box { padding: 30px 25px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 45px; }
        .logo-smk { width: 70px; margin-right: 20px; filter: drop-shadow(0 4px 5px rgba(0,0,0,0.1)); }
        h2 { font-family: 'Bubblegum Sans', cursive; color: var(--purple-dark); margin: 0; }

        .btn { padding: 12px 25px; border-radius: 20px; text-decoration: none; font-weight: 600; transition: 0.3s; display: inline-block; font-family: 'Bubblegum Sans', cursive; border: none; cursor: pointer;}
        .btn-riwayat { background: var(--purple-accent); color: white; box-shadow: 0 4px 10px rgba(186, 104, 200, 0.3); }
        .btn-logout { background: #ff8a80; color: white; margin-left: 10px; font-size: 18px;}

        .card-stats { 
            background: linear-gradient(135deg, #ba68c8, #ce93d8); 
            color: var(--putih); padding: 35px; margin-bottom: 50px; text-align: center;
        }
        /* Override warna telinga buat stats card */
        .card-stats::before, .card-stats::after {
            background: #ba68c8;
            border-color: white;
            background: radial-gradient(circle at center, #d81b60 20%, #ba68c8 21%);
        }

        .filter-box { padding: 20px; display: flex; gap: 10px; margin-bottom: 50px; flex-wrap: wrap;}
        .filter-box input, .filter-box select { padding: 12px; border-radius: 20px; border: 2px solid var(--purple-light); flex: 1; outline: none;}

        .alat-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 45px; padding-top: 20px; }
        .alat-card { background: white; padding: 35px 25px 25px; transition: 0.4s; }
        /* Telinga card lebih kecil */
        .alat-card::before, .alat-card::after { width: 45px; height: 55px; top: -30px; border-color: var(--purple-soft); }
        .alat-card:hover { transform: translateY(-10px) rotate(1deg); }

        .btn-pinjam { 
            display: block; text-align: center; background: linear-gradient(to right, #ba68c8, #ce93d8); 
            color: white; text-decoration: none; padding: 12px; border-radius: 20px; margin-top: 15px; 
            font-family: 'Bubblegum Sans', cursive; transition: 0.3s;
        }

        h3 { font-family: 'Bubblegum Sans', cursive; color: var(--purple-accent); font-size: 26px; }
        footer { margin-top: 60px; text-align: center; padding: 20px; color: var(--purple-accent); font-size: 13px; font-weight: bold; border-top: 2px dashed var(--purple-soft); }
    </style>
</head>
<body>

<div class="floating-icons">
    <i class="fas fa-heart icon-cute" style="left: 10%; animation-delay: 0s;"></i>
    <i class="fas fa-star icon-cute" style="left: 30%; animation-delay: 2s;"></i>
    <i class="fas fa-paw icon-cute" style="left: 50%; animation-delay: 4s;"></i> 
    <i class="fas fa-cat icon-cute" style="left: 70%; animation-delay: 1s;"></i> 
</div>

<div class="walking-area">
    <div class="walker">🐰</div>
    <div class="walker" style="animation-delay: -7s;">🐱</div>
</div>

<div class="container">
    <div class="header-box cat-head-element">
        <div style="display: flex; align-items: center;">
            <img src="logo_smk.png.png" alt="Logo SMK" class="logo-smk">
            <div>
                <h2>Halo, <?php echo $_SESSION['nama']; ?>! 👋🐾</h2>
                <p style="margin:5px 0 0 0; color: #8e8e8e; font-size: 13px;">Inventaris Miyaw SMKN 3</p>
            </div>
        </div>
        <div style="display: flex; align-items: center;">
            <a href="peminjam_riwayat.php" class="btn btn-riwayat"><i class="fas fa-history"></i> Riwayat</a>
            <a href="logout.php" class="btn btn-logout"><i class="fas fa-paw"></i></a>
        </div>
    </div>

    <div class="card-stats cat-head-element">
        <small>Total alat di pelukanmu:</small>
        <h2 style="font-size: 45px; margin: 10px 0; color: white;"><?php echo $total_dipinjam; ?> Alat 🐱</h2>
        <small>Miyawww~ Jaga baik-baik ya!</small>
    </div>

    <form method="GET" class="filter-box cat-head-element">
        <input type="text" name="cari" placeholder="🐾 Cari alat Miyaw..." value="<?php echo $cari; ?>">
        <select name="kategori">
            <option value="">Semua Kategori</option>
            <?php 
            $kat_query = mysqli_query($koneksi, "SELECT * FROM kategori");
            while($k = mysqli_fetch_array($kat_query)){
                echo "<option value='".$k['id_kategori']."' ".($kat == $k['id_kategori'] ? 'selected' : '').">".$k['nama_kategori']."</option>";
            }
            ?>
        </select>
        <button type="submit" class="btn btn-riwayat">Cari ✨</button>
    </form>

    <h3><i class="fas fa-magic"></i> Daftar Alat Tersedia:</h3>
    
    <div class="alat-grid">
        <?php 
        $query = mysqli_query($koneksi, "SELECT alat.*, kategori.nama_kategori FROM alat JOIN kategori ON alat.id_kategori = kategori.id_kategori $where");
        if(mysqli_num_rows($query) > 0){
            while($d = mysqli_fetch_array($query)){
                echo '<div class="alat-card cat-head-element">
                        <h4 style="margin: 0; color: var(--purple-dark); font-family: \'Bubblegum Sans\'; font-size: 22px;">'.$d['nama_alat'].'</h4>
                        <p style="color: #999; font-size: 13px; margin: 10px 0;">🏷️ '.$d['nama_kategori'].'</p>
                        <div style="background: var(--purple-light); color: var(--purple-dark); padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: bold;">
                            Stok: '.$d['stok'].'
                        </div>
                        <a href="peminjam_form.php?id='.$d['id_alat'].'" class="btn-pinjam">Pinjam Nyaoo!</a>
                      </div>';
            }
        } else {
            echo "<p style='grid-column: 1/-1; text-align: center; color: #ba68c8;'>Belum ada alat nih 😿</p>";
        }
        ?>
    </div>

    <footer>
        <p>Created by <b>FIRYAL NABILA SAFITRI</b> <br> SMKN 3 TELUK KUANTAN - Miyaw Edition 🐾</p>
    </footer>
</div>

</body>
</html>