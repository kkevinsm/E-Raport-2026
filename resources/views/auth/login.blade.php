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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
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
        .demo-box {
            background-color: #f8f9fa;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 12px;
        }
        [data-bs-theme="dark"] .demo-box {
            background-color: #0d1117;
            border-color: rgba(255, 255, 255, 0.1);
        }
        [data-bs-theme="dark"] img[src*="logo.png"] {
            filter: brightness(0) invert(1);
        }
    </style>
</head>
<body>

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

                <form action="{{ route('login.post') }}" method="POST" id="loginForm">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary small mb-1">NBM / NIS</label>
                        <input type="text" name="username" id="usernameInput" class="form-control bg-light" placeholder="Masukkan NBM / NIS" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary small mb-1">Password</label>
                        <input type="password" name="password" id="passwordInput" class="form-control bg-light" placeholder="Masukkan Password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm py-2" style="background-color: #1b68cf; border-color: #1b68cf; border-radius: 10px;">
                        Login
                    </button>

                </form>

                <div class="demo-box p-3 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark" style="font-size: 0.78rem;">Akun Demo Portfolio (1-Klik Login)</span>
                        <span class="badge text-bg-primary rounded-pill" style="font-size: 0.65rem;">Demo</span>
                    </div>
                    <div class="d-grid gap-2" style="grid-template-columns: repeat(3, 1fr);">
                        <button type="button" class="btn btn-sm btn-outline-primary fw-semibold demo-login-btn" data-user="demo.admin" data-pass="demo123" style="border-radius: 8px; font-size: 0.75rem;">
                            Admin
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success fw-semibold demo-login-btn" data-user="demo.guru" data-pass="demo123" style="border-radius: 8px; font-size: 0.75rem;">
                            Guru
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold demo-login-btn" data-user="2026001" data-pass="demo123" style="border-radius: 8px; font-size: 0.75rem;">
                            Siswa
                        </button>
                    </div>
                    <div class="text-muted mt-2" style="font-size: 0.7rem; line-height: 1.4;">
                        <div>Admin: <code>demo.admin</code> / <code>demo123</code></div>
                        <div>Guru: <code>demo.guru</code> / <code>demo123</code> &bull; Siswa: <code>2026001</code> / <code>demo123</code></div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <small class="text-muted" style="font-size: 0.75rem;">&copy; {{ date('Y') }} Sistem Informasi Akademik Sekolah</small>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.demo-login-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('usernameInput').value = btn.getAttribute('data-user');
                document.getElementById('passwordInput').value = btn.getAttribute('data-pass');
                document.getElementById('loginForm').submit();
            });
        });
    </script>
</body>
</html>
