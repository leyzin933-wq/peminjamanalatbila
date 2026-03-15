<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - SMK NEGERI 3 TELUK KUANTAN</title>
    <style>
        body {
            /* Gradien Pink Soft dan Biru Muda sesuai gambar */
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: white;
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            width: 380px;
            text-align: center;
        }
        .logo-img {
            width: 80px;
            margin-bottom: 10px;
        }
        h2 { 
            color: #ff69b4; /* Pink */
            margin: 0;
            font-size: 24px;
        }
        h3 {
            color: #4682B4; /* Biru Steel */
            margin: 5px 0 25px 0;
            font-size: 16px;
            font-weight: normal;
        }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #eee;
            border-radius: 10px;
            box-sizing: border-box;
            background: #f9f9f9;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #ff69b4; /* Pink sesuai tombol MASUK */
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
            transition: 0.3s;
        }
        button:hover { background-color: #ff1493; }
    </style>
</head>
<body>
    <div class="login-box">
        <img src="logo_smk.png.png" class="logo-img" alt="Logo SMK">
        <h2>SMK NEGERI 3</h2>
        <h3>TELUK KUANTAN</h3>
        <form action="cek_login.php" method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">MASUK</button>
        </form>
    </div>
</body>
</html>