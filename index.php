<?php 
include 'koneksi.php';

// Mengambil statistik sederhana dari database
$query_alat = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM alat");
$res_alat = mysqli_fetch_assoc($query_alat);

$query_pinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='Disetujui'");
$res_pinjam = mysqli_fetch_assoc($query_pinjam);

$query_user = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users WHERE level='peminjam'");
$res_user = mysqli_fetch_assoc($query_user);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 3 Teluk Kuantan - Welcome</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --pink-soft: #ffc2d1;
            --pink-muda: #ffe5ec;
            --pink-tua: #ff8fab;
            --putih: #ffffff;
        }

        /* --- KURSOR IMUT --- */
        * { 
            margin: 0; padding: 0; box-sizing: border-box; 
            font-family: 'Poppins', sans-serif; 
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%23ff8fab' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), auto !important;
        }

        body {
            background: linear-gradient(135deg, #ffe5ec 0%, #ffc2d1 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center; /* Menjaga konten tetap di tengah secara vertikal */
            color: #444;
            padding: 40px 20px; /* Padding ditambah supaya tidak mepet layar atas/bawah */
            overflow-y: auto; /* Memungkinkan scroll jika layar kecil */
        }

        /* --- ANIMASI IKON BERTEBARAN --- */
        .floating-icons {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            pointer-events: none;
            z-index: 1000;
        }

        .icon-cute {
            position: absolute;
            color: rgba(255, 143, 171, 0.4);
            animation: float-up 10s linear infinite;
            bottom: -50px;
        }

        @keyframes float-up {
            0% { transform: translateY(0) rotate(0deg); opacity: 0; }
            20% { opacity: 0.8; }
            100% { transform: translateY(-110vh) rotate(360deg); opacity: 0; }
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            max-width: 900px;
            width: 100%;
            padding: 50px 40px;
            border-radius: 50px;
            box-shadow: 0 25px 50px rgba(255, 143, 171, 0.2);
            text-align: center;
            border: 4px solid var(--putih);
            position: relative;
            z-index: 10;
            margin: auto; /* Memastikan card benar-benar di tengah */
        }

        .logo-sekolah {
            width: 100px;
            margin-bottom: 20px;
            filter: drop-shadow(0 5px 10px rgba(255, 143, 171, 0.4));
        }

        h1 { 
            font-family: 'Bubblegum Sans', cursive; 
            color: #ff69b4; 
            font-size: 3rem; 
            margin-bottom: 10px;
            text-shadow: 2px 2px 0px white;
        }

        .subtitle { color: #888; margin-bottom: 35px; font-size: 1.1rem; }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-item {
            background: var(--putih);
            padding: 20px;
            border-radius: 30px;
            box-shadow: 0 10px 20px rgba(255, 182, 193, 0.1);
            transition: 0.4s;
            border: 2px solid transparent;
        }

        .stat-item:hover { transform: translateY(-10px); border-color: var(--pink-soft); }

        .stat-item i { font-size: 2rem; color: var(--pink-tua); margin-bottom: 10px; }
        .stat-item h3 { font-family: 'Bubblegum Sans', cursive; font-size: 2.2rem; color: #333; }
        .stat-item p { font-size: 0.8rem; color: #aaa; font-weight: 600; }

        .description {
            background: rgba(255, 240, 245, 0.6);
            padding: 25px;
            border-radius: 25px;
            margin-bottom: 35px;
            line-height: 1.6;
            border: 2px dashed var(--pink-soft);
            text-align: left;
            font-size: 0.9rem;
            color: #666;
        }

        .btn-login {
            background: linear-gradient(135deg, #ff8fab, #ff69b4);
            color: white;
            padding: 16px 50px;
            text-decoration: none;
            border-radius: 100px;
            font-weight: 600;
            font-size: 1.2rem;
            display: inline-block;
            transition: 0.4s;
            box-shadow: 0 10px 25px rgba(255, 105, 180, 0.4);
            border: 3px solid var(--putih);
        }

        .btn-login:hover { transform: scale(1.1); box-shadow: 0 15px 30px rgba(255, 105, 180, 0.6); }

        @media (max-width: 768px) {
            .stats-container { grid-template-columns: 1fr; }
            h1 { font-size: 2.2rem; }
            .hero-card { padding: 30px 20px; margin: 20px 0; }
        }
    </style>
</head>
<body>

<div class="floating-icons">
    <i class="fas fa-heart icon-cute" style="left: 10%; font-size: 20px; animation-delay: 0s;"></i>
    <i class="fas fa-star icon-cute" style="left: 25%; font-size: 25px; animation-delay: 2s;"></i>
    <i class="fas fa-paw icon-cute" style="left: 45%; font-size: 18px; animation-delay: 4s;"></i>
    <i class="fas fa-cloud icon-cute" style="left: 65%; font-size: 30px; animation-delay: 1s;"></i>
    <i class="fas fa-music icon-cute" style="left: 85%; font-size: 22px; animation-delay: 3s;"></i>
</div>

<div class="hero-card">
    <img src="logo_smk.png.png" alt="Logo SMKN 3 Teluk Kuantan" class="logo-sekolah">
    
    <h1>SMKN 3 Teluk Kuantan</h1>
    <p class="subtitle">✨ Solusi Manajemen Peminjaman Alat yang Cepat & Terorganisir ✨</p>

    <div class="stats-container">
        <div class="stat-item">
            <i class="fas fa-box-open"></i>
            <h3><?php echo $res_alat['total']; ?></h3>
            <p>Total Alat</p>
        </div>
        <div class="stat-item" style="background: #fff0f5; border: 2px solid var(--pink-soft);">
            <i class="fas fa-handshake"></i>
            <h3><?php echo $res_pinjam['total']; ?></h3>
            <p>Sedang Dipinjam</p>
        </div>
        <div class="stat-item">
            <i class="fas fa-users"></i>
            <h3><?php echo $res_user['total']; ?></h3>
            <p>Peminjam Aktif</p>
        </div>
    </div>

    <div class="description">
        <i class="fas fa-info-circle" style="color: var(--pink-tua);"></i> <strong>Tentang Web:</strong><br>
        Sistem ini dirancang untuk mempermudah inventarisasi dan pemantauan distribusi alat secara real-time. 
        Mulai dari pengajuan pinjaman oleh user, verifikasi oleh admin, hingga pencatatan otomatis riwayat pengembalian 
        untuk memastikan semua aset tetap terjaga dan terdata dengan baik di lingkungan sekolah kita.
    </div>

    <a href="login.php" class="btn-login">
        Masuk ke Sistem ❤️
    </a>
</div>

</body>
</html>