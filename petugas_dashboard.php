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
            --biru-soft: #a6c1ee;
            --pink-soft: #fbc2eb;
            --ungu-soft: #c3a6ff;
            --sidebar-bg: #ffffff;
            --text-dark: #4a4a4a;
        }

        body { 
            background: #f8f9fd; 
            font-family: 'Poppins', sans-serif; 
            margin: 0; 
            display: flex;
        }

        /* --- SIDEBAR REVISED --- */
        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            height: 100vh;
            position: fixed;
            box-shadow: 4px 0 15px rgba(0,0,0,0.03);
            display: flex;
            flex-direction: column;
            padding: 20px;
            z-index: 100;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            padding: 10px;
        }

        .sidebar-brand img { width: 45px; }
        .sidebar-brand span { 
            font-family: 'Bubblegum Sans', cursive; 
            font-size: 18px; 
            color: #4682B4;
            line-height: 1.2;
        }

        /* Container menu agar mendorong logout ke bawah secara alami */
        .sidebar-nav-wrapper {
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-menu { list-style: none; padding: 0; margin: 0; }
        .sidebar-menu li { margin-bottom: 10px; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 15px;
            text-decoration: none;
            color: var(--text-dark);
            border-radius: 12px;
            transition: 0.3s;
            font-size: 14px;
        }

        .sidebar-menu a i { width: 20px; text-align: center; font-size: 18px; }
        .sidebar-menu a:hover { transform: translateX(5px); }
        .menu-alat:hover { background: var(--biru-soft); color: white; }
        .menu-pinjam:hover { background: var(--pink-soft); color: white; }
        .menu-kembali:hover { background: var(--ungu-soft); color: white; }
        .menu-laporan:hover { background: #e0e0e0; }

        /* --- LOGOUT BUTTON REVISED --- */
        .logout-btn {
            background: #ff7675;
            color: white !important;
            padding: 12px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.3s;
            justify-content: center;
            margin-bottom: 10px; /* Jarak aman dari bawah layar */
        }

        .logout-btn:hover {
            background: #e74c3c;
            box-shadow: 0 4px 12px rgba(255, 118, 117, 0.3);
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 280px; /* Disesuaikan dengan lebar sidebar */
            padding: 40px;
            width: calc(100% - 280px);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card-widget {
            padding: 20px;
            border-radius: 20px;
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        }

        .bg-biru { background: linear-gradient(135deg, #a6c1ee, #8ea6d4); }
        .bg-pink { background: linear-gradient(135deg, #fbc2eb, #e6a7d5); }
        .bg-ungu { background: linear-gradient(135deg, #c3a6ff, #a589e6); }
        .bg-dark { background: linear-gradient(135deg, #74ebd5, #9face6); }

        .card-widget i { font-size: 30px; margin-bottom: 15px; opacity: 0.8; }
        .card-widget h3 { font-size: 28px; margin: 0; }
        .card-widget p { margin: 5px 0 0; font-size: 11px; text-transform: uppercase; font-weight: 600; }

        .chart-container {
            background: white;
            padding: 25px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <img src="logo_smk.png.png" alt="Logo">
            <span>SMK NEGERI 3<br>TELUK KUANTAN</span>
        </div>

        <div class="sidebar-nav-wrapper">
            <ul class="sidebar-menu">
                <li><a href="#" style="background: #f0f0f0; font-weight: bold;"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="petugas_alat_index.php" class="menu-alat"><i class="fas fa-tools"></i> Data Alat</a></li>
                <li><a href="petugas_peminjaman.php" class="menu-pinjam"><i class="fas fa-file-signature"></i> Peminjaman</a></li>
                <li><a href="petugas_pengembalian.php" class="menu-kembali"><i class="fas fa-undo-alt"></i> Pengembalian</a></li>
                <li><a href="petugas_laporan.php" class="menu-laporan"><i class="fas fa-print"></i> Cetak Laporan</a></li>
            </ul>
        </div>

        <a href="logout.php" class="logout-btn">
            <i class="fas fa-sign-out-alt"></i> Logout Akun
        </a>
    </div>

    <div class="main-content">
        <div class="header-top">
            <div class="welcome-box">
                <h2>Halo, <?php echo $_SESSION['nama']; ?>! 👋</h2>
                <p style="color: #888; margin: 5px 0 0;">Petugas Inventaris - SMK N 3 Teluk Kuantan</p>
            </div>
            <div class="date-box" style="text-align: right;">
                <p style="margin:0; font-weight: bold;"><?php echo date('d F Y'); ?></p>
                <p style="margin:0; color: #aaa; font-size: 12px;">Status Sistem: Online</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="card-widget bg-biru">
                <i class="fas fa-box-open"></i>
                <h3><?php echo $total_alat; ?></h3>
                <p>Total Jenis Alat</p>
            </div>
            <div class="card-widget bg-pink">
                <i class="fas fa-hand-holding"></i>
                <h3><?php echo $pinjam_aktif; ?></h3>
                <p>Sedang Dipinjam</p>
            </div>
            <div class="card-widget bg-ungu">
                <i class="fas fa-clock"></i>
                <h3><?php echo $perlu_konfirmasi; ?></h3>
                <p>Butuh Konfirmasi</p>
            </div>
            <div class="card-widget bg-dark">
                <i class="fas fa-check-circle"></i>
                <h3><?php echo $total_kembali; ?></h3>
                <p>Selesai Kembali</p>
            </div>
        </div>

        <div class="chart-container">
            <h4 style="margin-top:0;"><i class="fas fa-chart-line" style="color: var(--biru-soft);"></i> Analisis Aktivitas Inventaris</h4>
            <canvas id="myChart" height="100"></canvas>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('myChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Total Alat', 'Dipinjam', 'Menunggu', 'Kembali'],
                datasets: [{
                    label: 'Jumlah Data',
                    data: [
                        <?php echo $total_alat; ?>, 
                        <?php echo $pinjam_aktif; ?>, 
                        <?php echo $perlu_konfirmasi; ?>, 
                        <?php echo $total_kembali; ?>
                    ],
                    backgroundColor: [
                        'rgba(166, 193, 238, 0.7)',
                        'rgba(251, 194, 235, 0.7)',
                        'rgba(195, 166, 255, 0.7)',
                        'rgba(116, 235, 213, 0.7)'
                    ],
                    borderColor: [
                        '#a6c1ee', '#fbc2eb', '#c3a6ff', '#74ebd5'
                    ],
                    borderWidth: 2,
                    borderRadius: 10
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, grid: { display: false } },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    </script>
</body>
</html>