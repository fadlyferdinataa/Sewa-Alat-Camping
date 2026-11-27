<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sewa Alat Camping</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 40%, #52b788 100%);
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi lingkaran */
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: .12;
            background: #fff;
        }
        body::before { width: 500px; height: 500px; top: -150px; right: -100px; }
        body::after  { width: 350px; height: 350px; bottom: -100px; left: -80px; }

        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            align-items: center;
            justify-content: center;
            padding: 24px;
            z-index: 1;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.25);
            width: 100%;
            max-width: 440px;
            padding: 40px 36px;
            animation: slideUp .5s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }
        .brand-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #fff;
            margin-bottom: 14px;
            box-shadow: 0 8px 20px rgba(45,106,79,.35);
        }
        .brand h1 { font-size: 1.4rem; font-weight: 700; color: #1e293b; }
        .brand p  { font-size: .85rem; color: #64748b; margin-top: 4px; }

        .form-label { font-weight: 600; font-size: .85rem; color: #374151; margin-bottom: 6px; display: block; }
        .form-group { margin-bottom: 18px; }

        .input-wrap { position: relative; }
        .input-wrap i {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #94a3b8; font-size: 1rem;
        }
        .form-control {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: .9rem;
            font-family: 'Inter', sans-serif;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        .form-control:focus {
            border-color: #52b788;
            box-shadow: 0 0 0 4px rgba(82,183,136,.15);
        }
        .form-control.is-invalid { border-color: #ef4444; }
        .invalid-feedback { color: #ef4444; font-size: .78rem; margin-top: 5px; }

        /* CAPTCHA box */
        .captcha-box {
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 2px dashed #86efac;
            border-radius: 12px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }
        .captcha-soal {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2d6a4f;
            background: #fff;
            border-radius: 10px;
            padding: 8px 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,.08);
            white-space: nowrap;
        }
        .captcha-eq { font-size: 1.3rem; font-weight: 700; color: #2d6a4f; }
        .captcha-input {
            width: 90px;
            padding: 10px 12px;
            border: 2px solid #86efac;
            border-radius: 10px;
            font-size: 1.2rem;
            font-weight: 700;
            text-align: center;
            color: #1e293b;
            outline: none;
            transition: border-color .2s;
        }
        .captcha-input:focus { border-color: #2d6a4f; box-shadow: 0 0 0 3px rgba(45,106,79,.15); }
        .captcha-input.is-invalid { border-color: #ef4444; }

        .captcha-label {
            font-size: .78rem; color: #64748b;
            display: flex; align-items: center; gap: 4px;
        }
        .captcha-label i { color: #2d6a4f; }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            font-size: .85rem;
        }
        .remember-row label { display: flex; align-items: center; gap: 8px; color: #374151; cursor: pointer; }
        .remember-row input[type=checkbox] { accent-color: #2d6a4f; width: 15px; height: 15px; }
        .remember-row a { color: #2d6a4f; text-decoration: none; font-size: .82rem; }
        .remember-row a:hover { text-decoration: underline; }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(45,106,79,.4);
        }
        .btn-login:active { transform: translateY(0); }

        .back-link {
            text-align: center;
            margin-top: 20px;
            font-size: .82rem;
            color: #64748b;
        }
        .back-link a { color: #2d6a4f; font-weight: 600; text-decoration: none; }
        .back-link a:hover { text-decoration: underline; }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: .85rem;
            color: #991b1b;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="brand">
            <div class="brand-icon">🏕️</div>
            <h1>Sewa Alat Camping</h1>
            <p>Masuk ke panel manajemen</p>
        </div>

        {{-- Error global --}}
        @if($errors->any())
        <div class="alert-error">
            <i class="bi bi-exclamation-triangle-fill me-1"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope"></i>
                    <input type="email" id="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="admin@camping.com"
                           autocomplete="email" required autofocus>
                </div>
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" autocomplete="current-password" required>
                </div>
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- CAPTCHA --}}
            <div>
                <label class="form-label">
                    <i class="bi bi-shield-check" style="color:#2d6a4f"></i>
                    Verifikasi CAPTCHA
                </label>
                <div class="captcha-box">
                    <div class="captcha-soal">{{ session('captcha_question', $captcha_question ?? '?') }}</div>
                    <div class="captcha-eq">=</div>
                    <input type="number" name="captcha" id="captcha"
                           class="captcha-input @error('captcha') is-invalid @enderror"
                           placeholder="?" min="0" max="99" required>
                </div>
                @error('captcha')
                <div class="invalid-feedback" style="margin-top:-12px;margin-bottom:12px">
                    <i class="bi bi-x-circle me-1"></i>{{ $message }}
                </div>
                @enderror
                <div class="captcha-label mb-3">
                    <i class="bi bi-info-circle"></i>
                    Masukkan hasil penjumlahan di atas
                </div>
            </div>

            {{-- Remember --}}
            <div class="remember-row">
                <label>
                    <input type="checkbox" name="remember">
                    Ingat Saya
                </label>
                <a href="#">Lupa Password?</a>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>

        <div class="back-link">
            <a href="{{ route('home') }}">← Kembali ke Halaman Utama</a>
        </div>
    </div>
</div>
<script>
// Animasi tombol saat submit
document.getElementById('loginBtn').addEventListener('click', function() {
    this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
    this.disabled = true;
    setTimeout(() => { this.closest('form').submit(); }, 100);
});
</script>
</body>
</html>
