<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SI-KADU</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root { --primary: #6366f1; --primary-dark: #4f46e5; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: #0f172a;
            display: flex;
            overflow: hidden;
        }

        /* ─── LEFT PANEL ─────────────────────────── */
        .left-panel {
            flex: 1;
            background: linear-gradient(145deg, #1e1b4b 0%, #312e81 50%, #4c1d95 100%);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles */
        .left-panel::before {
            content: '';
            position: absolute; top: -80px; left: -80px;
            width: 300px; height: 300px;
            background: rgba(99,102,241,.25);
            border-radius: 50%;
        }
        .left-panel::after {
            content: '';
            position: absolute; bottom: -100px; right: -60px;
            width: 350px; height: 350px;
            background: rgba(139,92,246,.2);
            border-radius: 50%;
        }

        .left-content { position: relative; z-index: 1; text-align: center; color: #fff; max-width: 380px; }

        .app-logo {
            width: 72px; height: 72px;
            background: rgba(255,255,255,.15);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; color: #fff;
            margin: 0 auto 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,.2);
        }

        .left-content h1 {
            font-size: 2.2rem; font-weight: 800; margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #fff 0%, #c7d2fe 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .left-content p { color: #a5b4fc; font-size: 0.95rem; line-height: 1.6; }

        .feature-list { margin-top: 2rem; text-align: left; }
        .feature-item {
            display: flex; align-items: center; gap: 0.75rem;
            color: #c7d2fe; font-size: 0.875rem;
            margin-bottom: 0.9rem;
        }
        .feature-item .fi-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,.12);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.95rem; flex-shrink: 0;
        }

        /* ─── RIGHT PANEL ────────────────────────── */
        .right-panel {
            width: 480px; flex-shrink: 0;
            background: #fff;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 3rem 2.5rem;
        }

        .login-box { width: 100%; max-width: 380px; }

        .login-box .greet { font-size: 1.75rem; font-weight: 800; color: #1e293b; }
        .login-box .greet-sub { color: #94a3b8; font-size: 0.875rem; margin-top: 0.3rem; margin-bottom: 2rem; }

        .form-floating label { color: #94a3b8; font-size: 0.875rem; }
        .form-floating .form-control {
            border-radius: 12px; border: 1.5px solid #e2e8f0;
            font-size: 0.9rem; height: 54px;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-floating .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }

        .btn-login {
            height: 50px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none; border-radius: 12px;
            font-weight: 700; font-size: 0.95rem;
            letter-spacing: 0.02em;
            transition: opacity .2s, transform .15s;
        }
        .btn-login:hover { opacity: 0.92; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .input-icon-wrapper { position: relative; }
        .input-icon-wrapper .toggle-pass {
            position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: #94a3b8; cursor: pointer;
            font-size: 1.1rem; padding: 0; line-height: 1;
        }

        .divider {
            border-top: 1px solid #f1f5f9; margin: 1.5rem 0;
        }

        .footer-text { color: #94a3b8; font-size: 0.75rem; text-align: center; }

        /* ─── RESPONSIVE ─────────────────────────── */
        @media (max-width: 767.98px) {
            body { flex-direction: column; overflow: auto; }
            .left-panel { display: none; }
            .right-panel {
                width: 100%; padding: 2.5rem 1.5rem;
                min-height: 100vh; justify-content: center;
                background: linear-gradient(160deg, #0f172a 0%, #1e1b4b 100%);
            }
            .login-box .greet { color: #fff; }
            .login-box .greet-sub { color: #94a3b8; }
            .form-floating .form-control { background: #1e293b; color: #f1f5f9; border-color: #334155; }
            .form-floating .form-control:focus { border-color: var(--primary); background: #1e293b; }
            .form-floating label { color: #64748b; }
            .form-check-label { color: #94a3b8; }
            .footer-text { color: #475569; }
        }

        @media (min-width: 768px) and (max-width: 1023.98px) {
            .left-panel { flex: none; width: 40%; }
            .right-panel { width: 60%; }
        }
    </style>
</head>
<body>

<!-- ─── LEFT PANEL ───────────────────────────── -->
<div class="left-panel d-none d-md-flex">
    <div class="left-content">
        <div class="app-logo"><i class="bi bi-heart-pulse-fill"></i></div>
        <h1>SI-KADU</h1>
        <p>Sistem Informasi Posyandu<br>Alur 5 Meja Terintegrasi</p>

        <div class="feature-list">
            <div class="feature-item">
                <div class="fi-icon"><i class="bi bi-people-fill"></i></div>
                Manajemen biodata klien balita
            </div>
            <div class="feature-item">
                <div class="fi-icon"><i class="bi bi-graph-up-arrow"></i></div>
                Pemantauan tumbuh kembang & KMS WHO
            </div>
            <div class="feature-item">
                <div class="fi-icon"><i class="bi bi-capsule-pill"></i></div>
                Tracking imunisasi & vitamin
            </div>
            <div class="feature-item">
                <div class="fi-icon"><i class="bi bi-file-earmark-pdf-fill"></i></div>
                Laporan PDF bulanan & tahunan
            </div>
        </div>
    </div>
</div>

<!-- ─── RIGHT PANEL ──────────────────────────── -->
<div class="right-panel">
    <div class="login-box">
        <p class="greet">Selamat Datang 👋</p>
        <p class="greet-sub">Masuk ke akun Anda untuk melanjutkan</p>

        @if($errors->any())
        <div class="alert alert-danger d-flex align-items-center gap-2 py-2 mb-3" style="border-radius:12px; font-size:.85rem; border:none; background:#fef2f2;">
            <i class="bi bi-exclamation-triangle-fill text-danger"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label small fw-semibold text-muted">Username</label>
                <div class="input-group">
                    <span class="input-group-text" style="border-radius:12px 0 0 12px; border:1.5px solid #e2e8f0; background:#f8fafc; color:#94a3b8; border-right:none;">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username"
                        value="{{ old('username') }}" required autofocus
                        style="border-radius:0 12px 12px 0; border:1.5px solid #e2e8f0; border-left:none; height:50px;">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-semibold text-muted">Password</label>
                <div class="input-group">
                    <span class="input-group-text" style="border-radius:12px 0 0 12px; border:1.5px solid #e2e8f0; background:#f8fafc; color:#94a3b8; border-right:none;">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" id="passwordInput" class="form-control" placeholder="Masukkan password"
                        required style="border-radius:0 12px 12px 0; border:1.5px solid #e2e8f0; border-left:none; height:50px;">
                    <button type="button" id="togglePass" class="input-group-text"
                        style="border-radius:0 12px 12px 0; border:1.5px solid #e2e8f0; background:#f8fafc; color:#94a3b8; border-left:none; cursor:pointer;">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember" style="color:#64748b">Ingat saya</label>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                Masuk <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <hr class="divider">
        <p class="footer-text">
            <i class="bi bi-shield-check me-1"></i>
            Sistem Informasi Posyandu &copy; {{ date('Y') }}
        </p>
    </div>
</div>

<script>
    document.getElementById('togglePass').addEventListener('click', function () {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('toggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
</script>
</body>
</html>
