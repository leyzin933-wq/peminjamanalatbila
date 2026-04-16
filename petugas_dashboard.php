<?php 
session_start();
include 'koneksi.php';

if($_SESSION['level'] != "petugas"){
    header("location:login.php");
}

// Ambil Data Statistik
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
    <title>Dashboard Petugas - SMK N 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --biru-utama: #a2d2ff;
            --biru-muda: #eef5ff;
            --biru-gelap: #4682B4;
            --sidebar-bg: #ffffff;
            --text-dark: #5a5a5a;
        }

        /* --- KURSOR IMUT SVG --- */
        * {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%23a2d2ff' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), auto !important;
        }
        
        a, button, .card-widget, .sidebar-menu li a {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%234682B4' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), pointer !important;
        }

        body { 
            background: #f0f7ff; 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            display: flex;
            overflow-x: hidden;
        }

        /* --- ANIMASI ICON DI ATAS SEMUA ELEMEN --- */
        .area-animasi {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 99999; /* Sangat tinggi di depan semua konten */
            overflow: hidden;
            pointer-events: none; /* Penting! Agar elemen di bawah tetap bisa diklik */
        }

        .icon-imut {
            position: absolute;
            display: block;
            list-style: none;
            color: rgba(162, 210, 255, 0.6);
            bottom: -150px;
            animation: bertebaran 15s linear infinite;
            filter: drop-shadow(0 0 5px rgba(255, 255, 255, 0.9));
        }

        @keyframes bertebaran {
            0% { transform: translateY(0) rotate(0deg) scale(0.5); opacity: 0; }
            20% { opacity: 0.8; }
            100% { transform: translateY(-1200px) rotate(720deg) scale(1.5); opacity: 0; }
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            box-shadow: 4px 0 25px rgba(162, 210, 255, 0.2);
            display: flex;
            flex-direction: column;
            padding: 20px;
            z-index: 10000;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
            padding: 10px;
        }

        .sidebar-brand img { width: 45px; filter: drop-shadow(0 0 5px var(--biru-utama)); }
        .sidebar-brand span { 
            font-family: 'Bubblegum Sans', cursive; 
            font-size: 18px; 
            color: var(--biru-gelap);
            line-height: 1.2;
            text-shadow: 1px 1px 0px white;
        }

        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            text-decoration: none;
            color: var(--text-dark);
            border-radius: 20px;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-size: 14px;
        }
        
        .menu-active { 
            background: linear-gradient(135deg, var(--biru-utama), #bde0fe); 
            color: white !important; 
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(162, 210, 255, 0.4);
        }
        
        .sidebar-menu a:hover:not(.menu-active) { 
            background: var(--biru-muda); 
            transform: translateX(10px); 
            color: var(--biru-gelap);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 280px;
            padding: 40px;
            width: calc(100% - 280px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card-widget {
            padding: 25px;
            border-radius: 30px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(162, 210, 255, 0.2);
            transition: 0.3s ease;
            border: 2px solid rgba(255,255,255,0.3);
        }

        .card-widget:hover { transform: translateY(-10px); }

        .bg-1 { background: linear-gradient(135deg, #a2d2ff, #8ab6ff); }
        .bg-2 { background: linear-gradient(135deg, #bde0fe, #a2cfff); }
        .bg-3 { background: linear-gradient(135deg, #90e0ef, #48cae4); }
        .bg-4 { background: linear-gradient(135deg, #caf0f8, #90e0ef); color: #4682B4; }

        .card-widget i { font-size: 45px; position: absolute; top: 15px; right: 15px; opacity: 0.3; transform: rotate(15deg); }

        .chart-container {
            background: white;
            padding: 30px;
            border-radius: 35px;
            box-shadow: 0 15px 45px rgba(162, 210, 255, 0.1);
            border: 2px solid white;
        }

        footer {
            text-align: center;
            padding: 30px;
            margin-top: auto;
            color: #888;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <div class="area-animasi">
        <i class="fas fa-star icon-imut" style="left: 5%; font-size: 20px; animation-duration: 8s; animation-delay: 1s;"></i>
        <i class="fas fa-heart icon-imut" style="left: 15%; font-size: 30px; animation-duration: 12s; color: #ffb7c5;"></i>
        <i class="fas fa-ghost icon-imut" style="left: 25%; font-size: 45px; animation-duration: 15s; animation-delay: 2s;"></i>
        <i class="fas fa-cloud icon-imut" style="left: 40%; font-size: 35px; animation-duration: 10s;"></i>
        <i class="fas fa-cat icon-imut" style="left: 55%; font-size: 40px; animation-duration: 18s; animation-delay: 3s;"></i>
        <i class="fas fa-smile icon-imut" style="left: 70%; font-size: 25px; animation-duration: 11s;"></i>
        <i class="fas fa-moon icon-imut" style="left: 85%; font-size: 30px; animation-duration: 14s; animation-delay: 5s;"></i>
        <i class="fas fa-wand-sparkles icon-imut" style="left: 95%; font-size: 22px; animation-duration: 9s;"></i>
        
        <i class="fas fa-snowflake icon-imut" style="left: 10%; font-size: 18px; animation-duration: 13s; animation-delay: 4s;"></i>
        <i class="fas fa-music icon-imut" style="left: 32%; font-size: 24px; animation-duration: 16s; animation-delay: 1s;"></i>
        <i class="fas fa-rocket icon-imut" style="left: 48%; font-size: 38px; animation-duration: 7s;"></i>
        <i class="fas fa-paw icon-imut" style="left: 78%; font-size: 28px; animation-duration: 19s; animation-delay: 6s;"></i>
        <i class="fas fa-bolt icon-imut" style="left: 92%; font-size: 22px; animation-duration: 10s; animation-delay: 2s;"></i>
    </div>

    <div class="sidebar">
        <div class="sidebar-brand">
            <img src="logo_smk.png.png" alt="Logo">
            <span>SMK NEGERI 3<br>TELUK KUANTAN</span>
        </div>

        <ul class="sidebar-menu">
            <li><a href="#" class="menu-active"><i class="fas fa-ghost"></i> Dashboard</a></li>
            <li><a href="petugas_alat_index.php"><i class="fas fa-toolbox"></i> Data Alat</a></li>
            <li><a href="petugas_peminjaman.php"><i class="fas fa-wand-sparkles"></i> Peminjaman</a></li>
            <li><a href="petugas_pengembalian.php"><i class="fas fa-box-heart"></i> Pengembalian</a></li>
            <li><a href="petugas_laporan.php"><i class="fas fa-cloud-download-alt"></i> Cetak Laporan</a></li>
            <li style="margin-top: 20px; border-top: 1px dashed #ddd; padding-top: 10px;">
                <a href="logout.php" style="color: #ff7675;" onclick="return confirm('Keluar?')">
                    <i class="fas fa-door-open"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header-top">
            <div>
                <h2 style="color: var(--biru-gelap); margin:0;">Halo, <?php echo $_SESSION['nama']; ?>! ✨</h2>
                <p style="color: #888; margin: 5px 0 0;">Petugas Inventaris - Have a nice day!</p>
            </div>
            <div style="text-align: right; background: white; padding: 12px 25px; border-radius: 20px; box-shadow: 0 5px 15px rgba(162,210,255,0.1); border: 1px solid white;">
                <p style="margin:0; font-weight: 600; color: var(--biru-gelap);"><i class="far fa-calendar-alt"></i> <?php echo date('d F Y'); ?></p>
            </div>
        </div>

        <div class="stats-grid" style="margin-top:30px;">
            <div class="card-widget bg-1">
                <i class="fas fa-shapes"></i>
                <h3><?php echo $total_alat; ?></h3>
                <p>Total Jenis Alat</p>
            </div>
            <div class="card-widget bg-2">
                <i class="fas fa-paper-plane"></i>
                <h3><?php echo $pinjam_aktif; ?></h3>
                <p>Sedang Dipinjam</p>
            </div>
            <div class="card-widget bg-3">
                <i class="fas fa-hourglass-half"></i>
                <h3><?php echo $perlu_konfirmasi; ?></h3>
                <p>Butuh Konfirmasi</p>
            </div>
            <div class="card-widget bg-4">
                <i class="fas fa-star"></i>
                <h3><?php echo $total_kembali; ?></h3>
                <p>Selesai Kembali</p>
            </div>
        </div>

        <div class="chart-container">
            <h4 style="margin-top:0; color: var(--biru-gelap);"><i class="fas fa-chart-pie"></i> Aktivitas Inventaris</h4>
            <canvas id="myChart" height="100"></canvas>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> <span style="font-weight: 800; color: var(--biru-gelap);">FIRYAL NABILA SAFITRI</span> <br> ❄️ SMKN 3 TELUK KUANTAN ❄️</p>
        </footer>
    </div>

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Total Alat', 'Dipinjam', 'Menunggu', 'Kembali'],
                datasets: [{
                    data: [<?php echo "$total_alat, $pinjam_aktif, $perlu_konfirmasi, $total_kembali"; ?>],
                    backgroundColor: ['#a2d2ff', '#bde0fe', '#90e0ef', '#caf0f8'],
                    borderRadius: 15,
                    borderWidth: 0
                }]
            },
            options: { 
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>