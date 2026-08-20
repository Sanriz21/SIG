<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — SIGADAM Sumedang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #DC2626;
            --primary-hover: #B91C1C;
            --text-main: #111827;
            --text-muted: #4B5563;
        }
        
        * { box-sizing: border-box; }
        
        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            color: var(--text-main);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            
            /* Menjadikan foto sebagai background full-screen */
            background-image: url('/images/bg-login.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }

        /* Overlay gelap agar form tetap terbaca jelas */
        body::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.75) 0%, rgba(0, 0, 0, 0.4) 100%);
            z-index: 1;
        }

        /* Elemen Dekoratif: Grid Pattern Halus di Background */
        body::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 30px 30px;
            z-index: 2;
            pointer-events: none;
        }

        .login-wrapper {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 400px;
            padding: 24px;
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Elemen Dekoratif: Cahaya (Glow) di belakang kartu */
        .login-wrapper::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            width: 150px;
            height: 150px;
            background: rgba(220, 38, 38, 0.3);
            filter: blur(50px);
            border-radius: 50%;
            z-index: -1;
        }
        .login-wrapper::after {
            content: '';
            position: absolute;
            bottom: -20px;
            right: -20px;
            width: 180px;
            height: 180px;
            background: rgba(245, 158, 11, 0.2); /* Cahaya kuning/oranye halus */
            filter: blur(60px);
            border-radius: 50%;
            z-index: -1;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* CLEAR UI / GLASSMORPHISM */
        .login-card {
            background: rgba(255, 255, 255, 0.88); /* Sedikit lebih terang */
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.5) inset;
            border: 1px solid rgba(255, 255, 255, 0.6);
            position: relative;
            overflow: hidden;
        }

        /* Elemen Dekoratif: Garis aksen di atas kartu */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), #F59E0B);
        }

        .brand {
            text-align: center;
            margin-bottom: 32px;
            position: relative;
        }

        .brand .logo-container {
            width: 100px; /* Ukuran diperbesar agar lebih proporsional */
            height: 100px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            mix-blend-mode: multiply; /* Menghilangkan background putih dari logo */
        }

        .brand .logo-container img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.08));
        }

        .brand h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 24px;
            font-weight: 800;
            margin: 0;
            color: var(--text-main);
            letter-spacing: -0.5px;
        }

        .brand p {
            font-size: 14px;
            color: var(--text-muted);
            margin: 4px 0 0;
            font-weight: 500;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            opacity: 0.5;
            transition: opacity 0.2s, color 0.2s;
        }

        .form-control {
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            border: 1.5px solid rgba(229, 231, 235, 1);
            color: var(--text-main);
            padding: 14px 16px 14px 44px;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: #9CA3AF;
        }

        .form-control:focus {
            outline: none;
            background: #FFFFFF;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(220, 38, 38, 0.15);
        }

        .form-control:focus + .input-icon,
        .form-control:focus ~ .input-icon {
            opacity: 1;
            color: var(--primary);
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, #991B1B 100%);
            color: white;
            border: none;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 12px;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
            position: relative;
            overflow: hidden;
        }

        /* Efek kilauan halus pada tombol */
        .btn-login::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transform: skewX(-20deg);
            transition: 0.5s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(220, 38, 38, 0.35);
        }
        
        .btn-login:hover::after {
            left: 150%;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert-error {
            background: rgba(254, 242, 242, 0.95);
            border-left: 4px solid var(--primary);
            color: #991B1B;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
            border: 1px solid rgba(220, 38, 38, 0.1);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 28px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: var(--text-main);
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <div class="brand">
                <div class="logo-container">
                    <img src="/images/logo-sumedang.png" alt="Logo Sumedang">
                </div>
                <h1>Login Admin</h1>
                <p>Sistem Informasi Damkar Sumedang</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    <span>⚠️</span>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <div class="input-wrapper">
                        <span class="input-icon">✉️</span>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@sigadam.test" required autofocus autocomplete="off">
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Masuk ke Sistem
                </button>
            </form>

            <a href="/" class="back-link">← Kembali ke Beranda</a>
        </div>
    </div>
</body>
</html>
