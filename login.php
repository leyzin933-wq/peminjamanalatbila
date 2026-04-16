<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Cat Edition - SMK NEGERI 3 TELUK KUANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Bubblegum+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --pink-soft: #ffc2d1;
            --pink-accent: #ff85c0;
            --blue-soft: #a6c1ee;
            --putih: #ffffff;
            --cat-bg: rgba(255, 255, 255, 0.9); /* Sedikit transparan biar dreamy */
        }

        /* --- KURSOR IMUT SVG --- */
        * {
            cursor: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='32' height='32' viewBox='0 0 24 24' fill='%23ff85c0' stroke='white' stroke-width='2'><path d='M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z'/></svg>"), auto !important;
        }

        body {
            /* Gradien Pink Soft dan Biru sesuai permintaan */
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden; /* Mencegah scroll karena animasi */
            position: relative;
        }

        /* --- ANIMASI IKON BERTEBARAN RAME --- */
        .area-animasi {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: 1; /* Di belakang kotak login */
            pointer-events: none;
        }

        .icon-floating {
            position: absolute;
            animation: jatuhGoyang 15s linear infinite;
            opacity: 0;
            filter: drop-shadow(0 0 5px rgba(255, 255, 255, 0.6));
        }

        @keyframes jatuhGoyang {
            0% { transform: translateY(-100px) rotate(0deg) translateX(0px); opacity: 0; }
            10% { opacity: 0.7; }
            50% { transform: translateY(50vh) rotate(180deg) translateX(30px); }
            90% { opacity: 0.7; }
            100% { transform: translateY(110vh) rotate(360deg) translateX(-30px); opacity: 0; }
        }

        /* --- ANIMASI KELINCI & MOLANG JALAN (BOTTOM) --- */
        .walking-container {
            position: fixed;
            bottom: 0; left: 0; width: 100%; height: 100px;
            pointer-events: none; z-index: 9999;
        }

        .walker {
            position: absolute; bottom: 10px; font-size: 45px;
            animation: jalanLompat 18s linear infinite;
        }
        .molang { animation-delay: -9s; } /* Jeda agar tidak tumpuk */

        @keyframes jalanLompat {
            0% { left: -100px; transform: scaleX(1) translateY(0); }
            25% { transform: scaleX(1) translateY(-15px); } /* Lompat kecil */
            50% { left: calc(100% + 100px); transform: scaleX(1) translateY(0); }
            51% { transform: scaleX(-1); } /* Balik badan */
            75% { transform: scaleX(-1) translateY(-15px); }
            100% { left: -100px; transform: scaleX(-1) translateY(0); }
        }

        /* --- KOTAK LOGIN BERBENTUK KEPALA KUCING IMUT --- */
        .login-box-container {
            position: relative;
            z-index: 10;
            width: 380px;
        }

        /* Telinga Kucing Kiri */
        .cat-ear-left {
            position: absolute;
            width: 80px; height: 80px;
            background: var(--cat-bg);
            top: -35px; left: 30px;
            border-radius: 20px 80px 0 0; /* Bentuk runcing telinga */
            border-left: 5px solid white;
            border-top: 5px solid white;
            z-index: -1;
            transform: rotate(-5deg);
        }
        /* Bagian dalam telinga pink */
        .cat-ear-left::after {
            content: ''; position: absolute;
            width: 40px; height: 50px;
            background: #ffdae9;
            border-radius: 10px 40px 0 0;
            top: 15px; left: 15px;
        }

        /* Telinga Kucing Kanan */
        .cat-ear-right {
            position: absolute;
            width: 80px; height: 80px;
            background: var(--cat-bg);
            top: -35px; right: 30px;
            border-radius: 80px 20px 0 0;
            border-right: 5px solid white;
            border-top: 5px solid white;
            z-index: -1;
            transform: rotate(5deg);
        }
        .cat-ear-right::after {
            content: ''; position: absolute;
            width: 40px; height: 50px;
            background: #ffdae9;
            border-radius: 40px 10px 0 0;
            top: 15px; right: 15px;
        }

        /* Badan/Wajah Kucing (Kotak Login) */
        .login-box {
            background: var(--cat-bg);
            backdrop-filter: blur(15px);
            padding: 50px 40px;
            /* Border Bulat Chubby seperti pipi kucing */
            border-radius: 80px 80px 60px 60px; 
            border: 5px solid white;
            box-shadow: 0 15px 40px rgba(255, 133, 192, 0.2);
            text-align: center;
            position: relative;
        }

        /* Kumis Kucing */
        .whiskers {
            position: absolute;
            width: 100px; height: 2px;
            background: rgba(128, 128, 128, 0.2);
            z-index: 2;
        }
        /* Kiri */
        .w-left-1 { top: 180px; left: -15px; transform: rotate(10deg); }
        .w-left-2 { top: 195px; left: -20px; transform: rotate(0deg); }
        .w-left-3 { top: 210px; left: -15px; transform: rotate(-10deg); }
        /* Kanan */
        .w-right-1 { top: 180px; right: -15px; transform: rotate(-10deg); }
        .w-right-2 { top: 195px; right: -20px; transform: rotate(0deg); }
        .w-right-3 { top: 210px; right: -15px; transform: rotate(10deg); }

        .logo-img {
            width: 75px;
            margin-bottom: 15px;
            filter: drop-shadow(0 5px 10px rgba(255, 133, 192, 0.3));
            transition: 0.5s;
        }
        .logo-img:hover { transform: scale(1.1) rotate(-5deg); }

        h2 { 
            font-family: 'Bubblegum Sans', cursive;
            color: var(--pink-accent);
            margin: 0;
            font-size: 30px;
            letter-spacing: 1px;
            text-shadow: 2px 2px 0px white;
        }

        h3 {
            font-family: 'Bubblegum Sans', cursive;
            color: #7facd6; /* Biru soft */
            margin: 0 0 30px 0;
            font-size: 19px;
            font-weight: normal;
        }

        /* --- INPUT FIELD IMUT --- */
        input {
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            border: 3px solid #f0f0f0;
            border-radius: 20px;
            box-sizing: border-box;
            background: #fffaff;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
            color: #555;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: var(--pink-accent);
            background: white;
            box-shadow: 0 0 10px rgba(255, 133, 192, 0.2);
        }

        /* --- TOMBOL MASUK GRADASI --- */
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(to right, #ff85c0, #ffa3cf);
            color: white;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            font-size: 17px;
            margin-top: 15px;
            transition: 0.4s;
            box-shadow: 0 5px 15px rgba(255, 133, 192, 0.4);
            font-family: 'Bubblegum Sans', cursive;
            letter-spacing: 1.5px;
        }

        button:hover { 
            background: linear-gradient(to right, #ff1493, #ff85c0);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 8px 25px rgba(255, 133, 192, 0.5);
        }

    </style>
</head>
<body>

    <div class="area-animasi">
        <i class="fas fa-heart icon-floating" style="left: 5%; color: #ffb6c1; animation-delay: 0s; font-size: 20px;"></i>
        <i class="fas fa-star icon-floating" style="left: 15%; color: #ffc0cb; animation-delay: 2s; font-size: 25px;"></i>
        <i class="fas fa-paw icon-floating" style="left: 25%; color: #ffb6c1; animation-delay: 4s; font-size: 18px;"></i>
        <i class="fas fa-cat icon-floating" style="left: 35%; color: #ffc0cb; animation-delay: 1s; font-size: 22px;"></i>
        <i class="fas fa-ice-cream icon-floating" style="left: 45%; color: #ffb6c1; animation-delay: 6s; font-size: 28px;"></i>
        
        <i class="fas fa-cloud icon-floating" style="left: 55%; color: #b0e0e6; animation-delay: 3s; font-size: 30px;"></i>
        <i class="fas fa-snowflake icon-floating" style="left: 65%; color: #add8e6; animation-delay: 5s; font-size: 24px;"></i>
        <i class="fas fa-ghost icon-floating" style="left: 75%; color: #b0e0e6; animation-delay: 2s; font-size: 26px;"></i>
        <i class="fas fa-wand-sparkles icon-floating" style="left: 85%; color: #add8e6; animation-delay: 7s; font-size: 22px;"></i>
        <i class="fas fa-smile icon-floating" style="left: 95%; color: #b0e0e6; animation-delay: 4s; font-size: 20px;"></i>
    </div>

    <div class="walking-container">
        <div class="walker">🐰</div> 
        <div class="walker molang">☁️</div> 
        <div class="walker" style="animation-delay: -5s; font-size: 30px;">🐱</div> </div>

    <div class="login-box-container">
        <div class="cat-ear-left"></div>
        <div class="cat-ear-right"></div>

        <div class="login-box">
            <div class="whiskers w-left-1"></div>
            <div class="whiskers w-left-2"></div>
            <div class="whiskers w-left-3"></div>
            <div class="whiskers w-right-1"></div>
            <div class="whiskers w-right-2"></div>
            <div class="whiskers w-right-3"></div>

            <img src="logo_smk.png.png" class="logo-img" alt="Logo SMK">
            
            <h2>SMK NEGERI 3</h2>
            <h3>TELUK KUANTAN</h3>

            <form action="cek_login.php" method="post">
                <input type="text" name="username" placeholder="🐾 Username imut" required>
                <input type="password" name="password" placeholder="🔒 Password rahasia" required>
                <button type="submit">✨ MASUK NYAOO ✨</button>
            </form>

            <p style="font-size: 11px; color: #aaa; margin-top: 25px; font-weight: 600;">🎀 Welcome, Sweet Admin! 🎀</p>
        </div>
    </div>

</body>
</html>