<?php 
session_start();
include 'koneksi.php';

if($_SESSION['level'] == ""){
    header("location:login.php");
}

// Logika Statistik (Tetap aman sesuai aslinya)
$u = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users");
$total_user = mysqli_fetch_assoc($u)['total'];
$a = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alat");
$total_alat = mysqli_fetch_assoc($a)['total'];
$p = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Disetujui'");
$pinjam_aktif = mysqli_fetch_assoc($p)['total'];
$m = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Menunggu'");
$perlu_konfirmasi = mysqli_fetch_assoc($m)['total'];
$k = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Dikembalikan'");
$total_kembali = mysqli_fetch_assoc($k)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Miyaw Admin Dashboard - SMKN 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --pink-soft: #fff0f6;
            --pink-accent: #ff85c0;
            --cat-white: rgba(255, 255, 255, 0.95);
        }

        /* --- KURSOR IMUT --- */
        * {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%23ff85c0'><path d='M12 2c1.1 0 2 .9 2 2s-.9 2-2 2-2-.9-2-2 .9-2 2-2zm9 7h-6v13h-2v-6h-2v6H9V9H3V7h18v2z'/></svg>"), auto !important;
        }

        body { 
            background: linear-gradient(135deg, #fff0f6 0%, #ffe3ee 100%);
            font-family: 'Poppins', sans-serif; 
            margin: 0; display: flex; min-height: 100vh;
            overflow-x: hidden;
        }

        /* --- ANIMASI IKON & KELINCI --- */
        .area-animasi { position: fixed; width: 100%; height: 100%; pointer-events: none; z-index: 1; }
        .icon-floating { position: absolute; color: var(--pink-accent); opacity: 0.3; animation: float 10s infinite linear; }
        @keyframes float { 0% { transform: translateY(110vh) rotate(0deg); } 100% { transform: translateY(-10vh) rotate(360deg); } }

        .bunny-walk { position: fixed; bottom: 5px; font-size: 40px; animation: hop 18s linear infinite; z-index: 1000; }
        @keyframes hop {
            0% { left: -100px; transform: scaleX(1); }
            50% { left: 100%; transform: scaleX(1); }
            51% { transform: scaleX(-1); }
            100% { left: -100px; transform: scaleX(-1); }
        }

        /* --- SIDEBAR KUCING (TELINGA LANCIP) --- */
        .sidebar-wrap { width: 260px; padding: 20px; position: fixed; height: 100vh; z-index: 100; }
        .sidebar { 
            background: var(--cat-white); height: 90%; border-radius: 50px; 
            border: 4px solid var(--pink-accent); position: relative; padding: 25px 15px;
            box-shadow: 10px 10px 0px rgba(255, 133, 192, 0.1); display: flex; flex-direction: column;
        }
        /* Telinga Lancip Kucing */
        .sidebar::before, .sidebar::after {
            content: ''; position: absolute; width: 0; height: 0;
            border-left: 35px solid transparent; border-right: 35px solid transparent;
            border-bottom: 50px solid var(--pink-accent); top: -35px; z-index: -1;
        }
        .sidebar::before { left: 15px; transform: rotate(-20deg); }
        .sidebar::after { right: 15px; transform: rotate(20deg); }
        
        /* Bagian dalam telinga (Putih) */
        .sidebar-ear-inner {
            position: absolute; width: 0; height: 0;
            border-left: 20px solid transparent; border-right: 20px solid transparent;
            border-bottom: 30px solid white; top: -20px; z-index: 0;
        }

        .sidebar a { 
            display: flex; align-items: center; padding: 10px 15px; margin-bottom: 4px;
            text-decoration: none; color: #888; border-radius: 20px; transition: 0.3s; font-size: 13px; font-weight: 600;
        }
        .sidebar a:hover, .sidebar a.active { background: var(--pink-accent); color: white; transform: scale(1.05); }
        .sidebar a i { margin-right: 12px; width: 20px; text-align: center; }

        /* --- MAIN AREA --- */
        .main { margin-left: 300px; padding: 40px; width: calc(100% - 300px); z-index: 10; }

        /* BOX KEPALA KUCING (REUSABLE) */
        .cat-box {
            background: white; border: 4px solid var(--pink-accent);
            border-radius: 40px; position: relative; margin-top: 40px;
            box-shadow: 8px 8px 0px var(--pink-soft); padding: 25px;
        }
        .cat-box::before, .cat-box::after {
            content: ''; position: absolute; width: 0; height: 0;
            border-left: 20px solid transparent; border-right: 20px solid transparent;
            border-bottom: 30px solid var(--pink-accent); top: -30px;
        }
        .cat-box::before { left: 30px; transform: rotate(-15deg); }
        .cat-box::after { right: 30px; transform: rotate(15deg); }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 30px; margin-top: 30px; }
        .card-cat { 
            padding: 20px; text-align: center; background: white; border: 3.5px solid var(--pink-accent);
            border-radius: 35px; position: relative; transition: 0.3s;
        }
        .card-cat::before, .card-cat::after {
            content: ''; position: absolute; width: 0; height: 0;
            border-left: 15px solid transparent; border-right: 15px solid transparent;
            border-bottom: 25px solid var(--pink-accent); top: -25px;
        }
        .card-cat::before { left: 20px; transform: rotate(-15deg); }
        .card-cat::after { right: 20px; transform: rotate(15deg); }

        .card-cat h3 { font-family: 'Bubblegum Sans'; font-size: 35px; color: var(--pink-accent); margin: 5px 0; }
        .card-cat p { font-weight: bold; color: #bbb; margin: 0; font-size: 11px; }

        footer { text-align: center; margin-top: 50px; font-family: 'Bubblegum Sans'; color: var(--pink-accent); font-size: 14px; }
    </style>
</head>
<body>

<div class="area-animasi">
    <i class="fas fa-paw icon-floating" style="left: 10%; animation-delay: 0s;"></i>
    <i class="fas fa-cat icon-floating" style="left: 40%; animation-delay: 3s;"></i>
    <i class="fas fa-heart icon-floating" style="left: 70%; animation-delay: 1s;"></i>
</div>

<div class="bunny-walk">🐰🐾</div>

<div class="sidebar-wrap">
    <div class="sidebar">
        <div class="sidebar-ear-inner" style="left: 25px; transform: rotate(-20deg);"></div>
        <div class="sidebar-ear-inner" style="right: 25px; transform: rotate(20deg);"></div>

        <div style="text-align:center; margin-bottom: 20px;">
            <img src="logo_smk.png.png" width="55">
            <h3 style="font-family:'Bubblegum Sans'; color:var(--pink-accent); font-size:16px; margin: 5px 0;">SMKN 3 TELUK KUANTAN</h3>
            <p style="font-size: 9px; font-weight: bold; color: #ff85c0;">🎀 MIYAW ADMIN 🎀</p>
        </div>

        <a href="admin_dashboard.php" class="active"><i class="fas fa-house"></i> Dashboard</a>
        <a href="user_index.php"><i class="fas fa-user-gear"></i> Kelola User</a>
        <a href="alat_index.php"><i class="fas fa-wand-sparkles"></i> Data Alat</a>
        <a href="kategori_index.php"><i class="fas fa-boxes-stacked"></i> Kategori</a>
        <a href="peminjaman_index.php"><i class="fas fa-hand-holding-heart"></i> Pinjam</a>
        <a href="pengembalian_index.php"><i class="fas fa-clock-rotate-left"></i> Kembali</a>
        <a href="log_aktivitas.php"><i class="fas fa-book-open-reader"></i> Log Aktivitas</a> 
        <a href="laporan_peminjaman.php"><i class="fas fa-file-pdf"></i> Laporan</a>
        
        <div style="margin-top: auto;">
            <hr style="border:0; border-top: 1px solid var(--pink-soft); margin-bottom: 10px;">
            <a href="logout.php" style="color: #ff7875;" onclick="return confirm('Ingin Logout?')">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </div>
    </div>
</div>

<div class="main">
    <div class="cat-box">
        <h2 style="font-family: 'Bubblegum Sans'; color: var(--pink-accent); margin: 0;">Halo Firyal Cantik! 🐱✨</h2>
        <p style="color: #888; margin: 5px 0 0;">Ayo urus inventaris sekolah dengan semangat, Nyaoo~! 🐾</p>
    </div>
    
    <div class="stats-grid">
        <div class="card-cat">
            <p>USER</p>
            <h3><?php echo $total_user; ?></h3>
        </div>
        <div class="card-cat">
            <p>ALAT</p>
            <h3><?php echo $total_alat; ?></h3>
        </div>
        <div class="card-cat">
            <p>AKTIF</p>
            <h3><?php echo $pinjam_aktif; ?></h3>
        </div>
        <div class="card-cat">
            <p>LAPORAN</p>
            <h3>GO!</h3>
        </div>
    </div>

    <div class="cat-box" style="margin-top: 50px;">
        <h3 style="font-family:'Bubblegum Sans'; color:var(--pink-accent); margin-top:0;"><i class="fas fa-chart-line"></i> Statistik Nyaoo</h3>
        <canvas id="myChart" style="max-height: 250px;"></canvas>
    </div>

    <footer>
        <p>&copy; <?php echo date('Y'); ?> <span style="font-weight: 800;">FIRYAL NABILA SAFITRI</span></p>
        <p>🌸 SMKN 3 TELUK KUANTAN 🌸</p>
    </footer>
</div>

<script>
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['User', 'Alat', 'Pinjam', 'Kembali', 'Wait'],
            datasets: [{
                data: [<?php echo "$total_user, $total_alat, $pinjam_aktif, $total_kembali, $perlu_konfirmasi"; ?>],
                backgroundColor: ['#ff9a9e', '#ff85c0', '#c3a6ff', '#ffafbd', '#ffd700'],
                borderRadius: 15,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { display: false } }, x: { grid: { display: false } } }
        }
    });
</script>
</body>
</html>