<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - Bintang Agency</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #101c35, #243b60);
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 42px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0,0,0,.2);
            text-align: center;
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf0ff;
            color: #294b91;
            border-radius: 16px;
            font-size: 28px;
            font-weight: bold;
        }

        h1 {
            margin: 0;
            color: #17243d;
            font-size: 25px;
        }

        .subtitle {
            margin: 12px 0 30px;
            color: #718096;
            font-size: 14px;
            line-height: 1.6;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 9px;
            background: #294b91;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        .login-button:hover {
            background: #203d78;
        }

        .login-button:disabled {
            opacity: .6;
            cursor: wait;
        }

        .status {
            margin-top: 20px;
            padding: 12px;
            border-radius: 8px;
            background: #f1f5f9;
            color: #475569;
            font-size: 13px;
            line-height: 1.5;
        }

        .logout-button {
            margin-top: 12px;
            background: #dc3545;
        }

        .footer {
            margin-top: 28px;
            color: #94a3b8;
            font-size: 12px;
        }

        [hidden] {
            display: none !important;
        }
    </style>
</head>

<body>

    <main class="login-card" id="affiliate-login">

        <div class="brand-icon">B</div>

        <h1>Bintang Agency</h1>

        <p class="subtitle">
            Affiliate Management System
            <br>
            Silakan masuk untuk mengakses layanan.
        </p>

        <button id="login-button" class="login-button" hidden>
            Masuk ke Akun
        </button>

        <div id="user-info" hidden>
            <p id="username"></p>
            <p id="user-role"></p>

            <button id="logout-button"
                    class="login-button logout-button">
                Logout
            </button>
        </div>

        <div id="login-status" class="status">
            Menghubungkan ke sistem autentikasi...
        </div>

        <div class="footer">
            © 2026 Bintang Agency. All rights reserved.
        </div>

    </main>

</body>
</html>
