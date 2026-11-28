<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login E-Raport</title>
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('theme');
                var theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {}
        })();
    </script>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-square.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: url("{{ asset('images/landing-bg.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: linear-gradient(180deg, rgba(0, 0, 0, 0.35) 0%, rgba(0, 0, 0, 0.15) 50%, rgba(0, 0, 0, 0.35) 100%);
            z-index: 1;
            pointer-events: none;
        }

        .login-card-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 410px;
        }

        .login-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.28);
        }

        .login-theme-toggle {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 10;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background-color: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            color: #ffffff;
            transition: background-color 0.2s ease;
        }

        .login-theme-toggle:hover {
            background-color: rgba(255, 255, 255, 0.3);
        }

        [data-bs-theme="dark"] {
            color-scheme: dark;
        }
        [data-bs-theme="dark"] body::before {
            background: rgba(0, 0, 0, 0.52);
        }
        [data-bs-theme="dark"] .login-card {
            background-color: #161b22 !important;
            color: #e6edf3;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
        }
        [data-bs-theme="dark"] .text-dark {
            color: #f0f6fc !important;
        }
        [data-bs-theme="dark"] .text-secondary,
        [data-bs-theme="dark"] .text-muted {
            color: #adbac7 !important;
        }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-control.bg-light {
            background-color: #0d1117 !important;
            color: #e6edf3 !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }
    </style>
</head>
<body>

    <button type="button" id="loginThemeToggle" class="login-theme-toggle" aria-label="Ganti tema gelap/terang" title="Ganti tema gelap/terang">
        <i class="bi bi-moon-stars-fill" id="loginThemeIcon"></i>
    </button>

    <div class="login-card-wrapper">
        <div class="card login-card">
            <div class="card-body p-4 p-sm-5">

                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo E-Raport" height="38" class="mb-3">
                    <h4 class="fw-bold text-dark mb-1">Login E-Raport</h4>
                    <p class="text-muted small mb-0">Selamat datang, silakan masuk ke akun Anda.</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger p-2 mb-4 text-center">
                        <small>{{ $errors->first() }}</small>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small mb-1">NBM / NIS</label>
                        <input type="text" name="username" class="form-control bg-light" placeholder="Masukkan NBM / NIS" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary small mb-1">Password</label>
                        <input type="password" name="password" class="form-control bg-light" placeholder="Masukkan Password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm py-2" style="background-color: #1b68cf; border-color: #1b68cf; border-radius: 10px;">
                        Login
                    </button>

                </form>

                <div class="text-center mt-4">
                    <small class="text-muted" style="font-size: 0.75rem;">&copy; {{ date('Y') }} Sistem Informasi Akademik Sekolah</small>
                </div>

            </div>
        </div>
    </div>

    <script>
        (function () {
            var btn = document.getElementById('loginThemeToggle');
            var icon = document.getElementById('loginThemeIcon');
            if (!btn || !icon) return;

            function syncIcon(theme) {
                icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
            }

            syncIcon(document.documentElement.getAttribute('data-bs-theme') || 'light');

            btn.addEventListener('click', function () {
                var current = document.documentElement.getAttribute('data-bs-theme') || 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-bs-theme', next);
                try {
                    localStorage.setItem('theme', next);
                } catch (e) {}
                syncIcon(next);
            });
        })();
    </script>
</body>
</html>
