<?php 
session_start();
include 'koneksi.php';
$id_alat = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM alat WHERE id_alat='$id_alat'");
$data = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Alat Miyaw - SMK N 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --purple-light: #f3e5f5;
            --purple-soft: #e1bee7;
            --purple-accent: #ba68c8;
            --purple-dark: #9c27b0;
            --putih: #ffffff;
            --cat-bg: rgba(255, 255, 255, 0.9);
            --ear-pink: #ffdae9;
        }

        /* --- KURSOR IMUT --- */
        * {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%23ba68c8' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), auto !important;
        }

        body { 
            background: linear-gradient(135deg, #f3e5f5 0%, #e1bee7 100%); 
            font-family: 'Poppins', sans-serif; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
            overflow: hidden;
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

        /* --- BOX KEPALA MIYAW --- */
        .box { 
            background: var(--cat-bg); 
            padding: 40px 30px 30px; 
            width: 400px; 
            position: relative;
            z-index: 10;
            backdrop-filter: blur(10px);
            border: 5px solid white;
            border-radius: 70px 70px 50px 50px; /* Bentuk kepala chubby */
            box-shadow: 0 15px 35px rgba(186, 104, 200, 0.2);
            text-align: center;
        }

        /* Telinga Runcing Miyaw */
        .box::before, .box::after {
            content: '';
            position: absolute;
            width: 75px; 
            height: 85px;
            background: var(--cat-bg);
            border: 5px solid white;
            top: -50px;
            z-index: -1;
            border-radius: 50% 50% 10% 10% / 80% 80% 20% 20%;
        }

        .box::before {
            left: 30px;
            transform: rotate(-15deg);
            background: radial-gradient(circle at center, var(--ear-pink) 35%, var(--cat-bg) 36%);
        }

        .box::after {
            right: 30px;
            transform: rotate(15deg);
            background: radial-gradient(circle at center, var(--ear-pink) 35%, var(--cat-bg) 36%);
        }

        h3 { 
            font-family: 'Bubblegum Sans', cursive; 
            color: var(--purple-dark); 
            font-size: 24px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            text-align: left;
            font-size: 13px;
            color: var(--purple-accent);
            font-weight: 600;
            margin-left: 10px;
            margin-bottom: 5px;
        }

        input { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border: 2px solid var(--purple-light); 
            border-radius: 15px; 
            box-sizing: border-box; 
            font-family: 'Poppins', sans-serif;
            outline: none;
            transition: 0.3s;
        }
        
        input:focus {
            border-color: var(--purple-accent);
            background: #fff;
        }

        input[readonly] {
            background: #f9f9f9;
            color: #aaa;
        }

        .btn { 
            width: 100%; 
            padding: 15px; 
            background: linear-gradient(to right, #ba68c8, #ce93d8); 
            color: white; 
            border: none; 
            border-radius: 20px; 
            cursor: pointer; 
            font-weight: bold; 
            font-family: 'Bubblegum Sans', cursive;
            font-size: 18px;
            letter-spacing: 1px;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn:hover { 
            transform: scale(1.03);
            background: var(--purple-dark);
            box-shadow: 0 5px 15px rgba(186, 104, 200, 0.4);
        }

        .btn-batal {
            display: block; 
            text-align: center; 
            margin-top: 15px; 
            color: var(--purple-accent); 
            text-decoration: none; 
            font-size: 14px;
            font-weight: 600;
        }
        
        .btn-batal:hover {
            color: var(--purple-dark);
            text-decoration: underline;
        }

        /* Hiasan kumis kucing di samping box */
        .box-decoration {
            font-size: 20px;
            color: var(--purple-soft);
            margin: 10px 0;
        }
    </style>
</head>
<body>

<div class="floating-icons">
    <i class="fas fa-heart icon-cute" style="left: 15%; animation-delay: 0s;"></i>
    <i class="fas fa-paw icon-cute" style="left: 45%; animation-delay: 3s; font-size: 20px;"></i>
    <i class="fas fa-star icon-cute" style="left: 75%; animation-delay: 1s;"></i>
    <i class="fas fa-cat icon-cute" style="left: 85%; animation-delay: 5s;"></i>
</div>

<div class="walking-area">
    <div class="walker">🐰</div>
    <div class="walker" style="animation-delay: -7s;">🐱</div>
</div>

<div class="box">
    <div class="box-decoration">🐾 ━━━ ✨ ━━━ 🐾</div>
    <h3>Pinjam: <?php echo $data['nama_alat']; ?> 🐾</h3>
    
    <form action="peminjam_proses.php" method="post">
        <input type="hidden" name="id_alat" value="<?php echo $id_alat; ?>">
        
        <label><i class="fas fa-calendar-check"></i> Tanggal Pinjam</label>
        <input type="date" name="tgl_pinjam" value="<?php echo date('Y-m-d'); ?>" readonly>
        
        <label><i class="fas fa-calendar-plus"></i> Rencana Tanggal Kembali</label>
        <input type="date" name="tgl_kembali" required min="<?php echo date('Y-m-d'); ?>">
        
        <button type="submit" class="btn">Kirim Permintaan Nyaoo! ✨</button>
        
        <a href="peminjam_dashboard.php" class="btn-batal">Gak Jadi Deh.. 😿</a>
    </form>
</div>

</body>
</html>