<!DOCTYPE html>
<html>
<head>
    <title>Login Top Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .card {
            background: #1e293b;
            padding: 30px;
            width: 340px;
            border-radius: 12px;
            text-align: center;
            color: white;
        }

        .logo {
            width: 70px;
            margin-bottom: 10px;
        }

        h2 {
            margin-bottom: 20px;
        }

        /* 🔥 FIX UTAMA DI SINI */
        .form-group {
            width: 100%;
        }

        input {
            width: 100%; /* sama semua */
            padding: 12px;
            margin: 8px 0;
            border-radius: 6px;
            border: none;
            box-sizing: border-box; /* biar ga beda ukuran */
        }

        button {
            width: 100%; /* sama dengan input */
            padding: 12px;
            background: #38bdf8;
            border: none;
            border-radius: 6px;
            color: black;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        button:hover {
            background: #0ea5e9;
        }

        .divider {
            margin: 15px 0;
            color: #ccc;
        }

        .social {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .social a {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            display: block;
            box-sizing: border-box;
        }

        .google { background: #db4437; }
        .facebook { background: #3b5998; }
        .line { background: #00c300; }

        .footer {
            margin-top: 10px;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="card">

    <img src="logo.png" class="logo">
    <h2>Login</h2>

    <form method="POST" action="proses_login.php">
        <div class="form-group">
            <input type="text" name="username" placeholder="Username / Email" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit">Masuk</button>
    </form>

    <div class="divider">atau</div>

    <div class="social">
        <a href="google_login.php" class="google">Masuk dengan Google</a> 
        <a href="facebook_login.php" class="facebook">Masuk dengan Facebook</a>
        <a href="line_login.php" class="line">Masuk dengan LINE</a>
    </div>

    <div class="footer">
        Belum punya akun? Daftar
    </div>

</div>

</body>
</html>