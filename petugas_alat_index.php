<?php 
session_start();
include 'koneksi.php';

if($_SESSION['level'] != "petugas"){
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Alat - Ultra Cute Blue</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600;700&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --blue-main: #caf0f8;
            --blue-soft: #ade8f4;
            --blue-deep: #48cae4;
            --blue-text: #0077b6;
            --white-glass: rgba(255, 255, 255, 0.85);
            --text-dark: #52718a;
        }

        /* --- KURSOR SUPER IMUT (INLINE SVG) --- */
        /* Menggunakan data URI agar kursor pasti muncul tanpa load link luar */
        * {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%2348cae4' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), auto !important;
        }
        
        a, button, i, .stok-circle, tr td {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%230077b6' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), pointer !important;
        }

        body { 
            background: linear-gradient(135deg, #e0f7fa 0%, #ffffff 100%);
            font-family: 'Quicksand', sans-serif; 
            margin: 0; 
            display: flex;
            color: var(--text-dark);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* --- ANIMASI IKON DI ATAS SEMUA ELEMEN --- */
        .area-animasi {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999; 
            pointer-events: none; 
        }

        .floating-icon {
            position: absolute;
            color: var(--blue-deep);
            filter: drop-shadow(0 0 5px white);
            opacity: 0.6;
            animation: floating 6s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0) rotate(0deg) scale(1); opacity: 0.4; }
            50% { transform: translateY(-50px) rotate(25deg) scale(1.3); opacity: 0.8; }
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 270px;
            background: var(--white-glass);
            backdrop-filter: blur(15px);
            height: 100vh;
            position: fixed;
            border-right: 4px solid #ffffff;
            display: flex;
            flex-direction: column;
            padding: 30px 15px;
            z-index: 100;
            box-shadow: 10px 0 30px rgba(173, 232, 244, 0.3);
        }

        .sidebar-brand {
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar-brand img { 
            width: 80px; 
            filter: drop-shadow(0 5px 15px rgba(72, 202, 228, 0.4));
            margin-bottom: 12px;
        }

        .sidebar-brand span { 
            display: block;
            font-family: 'Bubblegum Sans', cursive; 
            font-size: 22px; 
            color: var(--blue-text);
            text-shadow: 2px 2px 0px white;
        }

        .sidebar-menu { list-style: none; padding: 0; }
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            text-decoration: none;
            color: var(--text-dark);
            border-radius: 25px;
            margin-bottom: 12px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            font-weight: 700;
        }

        .menu-active { 
            background: linear-gradient(135deg, #ade8f4, #48cae4);
            color: white !important;
            box-shadow: 0 8px 20px rgba(72, 202, 228, 0.4);
            transform: scale(1.05);
        }

        .sidebar-menu a:hover:not(.menu-active) {
            background: white;
            color: var(--blue-text);
            padding-left: 30px;
        }

        /* --- MAIN CONTENT --- */
        .main-content {
            margin-left: 300px;
            padding: 50px;
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 3px solid #ffffff;
            border-radius: 50px;
            padding: 45px;
            box-shadow: 0 25px 60px rgba(173, 232, 244, 0.2);
        }

        .header-title {
            font-family: 'Bubblegum Sans', cursive;
            font-size: 38px;
            color: var(--blue-text);
            margin-bottom: 35px;
            display: flex;
            align-items: center;
            gap: 20px;
            text-shadow: 2px 2px 0px white;
        }

        /* --- TABEL --- */
        table { width: 100%; border-collapse: separate; border-spacing: 0 15px; }
        
        th { 
            padding: 15px;
            color: var(--blue-text);
            font-size: 18px;
            font-family: 'Bubblegum Sans', cursive;
            border-bottom: 3px dotted var(--blue-soft);
        }

        tr td { 
            background: white;
            padding: 22px;
            transition: 0.4s ease;
            border: 1px solid #f0faff;
        }

        tr td:first-child { border-radius: 30px 0 0 30px; }
        tr td:last-child { border-radius: 0 30px 30px 0; }

        tr:hover td { 
            transform: scale(1.02);
            background: #f0faff;
            box-shadow: 0 15px 30px rgba(173, 232, 244, 0.4);
        }

        .badge-kategori {
            background: var(--blue-main);
            color: var(--blue-text);
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            border: 2px solid #ffffff;
        }

        .stok-circle {
            background: linear-gradient(135deg, #90e0ef, #00b4d8);
            color: white;
            width: 45px;
            height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 800;
            box-shadow: 0 5px 15px rgba(0, 180, 216, 0.3);
        }

        footer {
            margin-top: 60px;
            text-align: center;
            font-size: 15px;
            color: var(--blue-text);
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="area-animasi">
        <i class="fas fa-snowflake floating-icon" style="top: 10%; left: 5%; font-size: 25px;"></i>
        <i class="fas fa-heart floating-icon" style="top: 30%; left: 45%; font-size: 35px; color: #bde0fe; animation-delay: 1s;"></i>
        <i class="fas fa-star floating-icon" style="top: 20%; left: 85%; font-size: 20px; animation-delay: 2s;"></i>
        <i class="fas fa-paw floating-icon" style="top: 75%; left: 15%; font-size: 45px; animation-delay: 4s;"></i>
        <i class="fas fa-cloud floating-icon" style="top: 60%; left: 80%; font-size: 30px; animation-delay: 3s;"></i>
        <i class="fas fa-wand-sparkles floating-icon" style="top: 50%; left: 25%; font-size: 40px; animation-delay: 1.5s;"></i>
        <i class="fas fa-cat floating-icon" style="top: 85%; left: 60%; font-size: 35px; animation-delay: 5s;"></i>
    </div>

    <div class="sidebar">
        <div class="sidebar-brand">
            <img src="logo_smk.png.png" alt="Logo">
            <span>SMK N 3<br>TELUK KUANTAN</span>
        </div>

        <div class="sidebar-menu">
            <a href="petugas_dashboard.php"><i class="fas fa-cloud-moon"></i> Dashboard</a>
            <a href="#" class="menu-active"><i class="fas fa-gem"></i> Data Alat</a>
            <a href="petugas_peminjaman.php"><i class="fas fa-feather-alt"></i> Peminjaman</a>
            <a href="petugas_pengembalian.php"><i class="fas fa-magic"></i> Pengembalian</a>
            <a href="petugas_laporan.php"><i class="fas fa-ice-cream"></i> Laporan</a>
            
            <a href="logout.php" style="margin-top: auto; color: #ffafcc; font-size: 14px;" onclick="return confirm('Bubye~ Mau istirahat?')">
                <i class="fas fa-door-open"></i> Keluar Sistem
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="glass-card">
            <div class="header-title">
                <i class="fas fa-snowflake" style="color: #48cae4;"></i> Inventaris Dreamy
            </div>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Alat ✨</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $query = mysqli_query($koneksi, "SELECT alat.*, kategori.nama_kategori FROM alat JOIN kategori ON alat.id_kategori = kategori.id_kategori");
                    while($d = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td align="center" style="color: var(--blue-deep); font-weight: 800; font-size: 20px;">#<?php echo $no++; ?></td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <i class="fas fa-star" style="color: #bde0fe; font-size: 12px;"></i>
                                    <b style="font-size: 17px;"><?php echo $d['nama_alat']; ?></b>
                                </div>
                            </td>
                            <td align="center">
                                <span class="badge-kategori"><?php echo $d['nama_kategori']; ?></span>
                            </td>
                            <td align="center">
                                <div class="stok-circle"><?php echo $d['stok']; ?></div>
                            </td>
                        </tr>
                        <?php 
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <footer>
            <p>Made with <i class="fas fa-bolt" style="color: var(--blue-deep);"></i> by 
            <span style="color: var(--blue-text); font-weight: 800;">FIRYAL NABILA SAFITRI</span> <br> 
            ❄️ SMKN 3 TELUK KUANTAN © <?php echo date('Y'); ?> ❄️</p>
        </footer>
    </div>

</body>
</html>