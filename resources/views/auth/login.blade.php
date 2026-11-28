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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .login-left {
            background-image: url("{{ asset('images/sekolah.png') }}");
            background-size: cover;
            background-position: center;
            min-height: 100vh;
        }
        
        .login-right {
            min-height: 100vh;
            background-color: #f8f9fa;
            position: relative;
        }

        .login-theme-toggle {
            position: absolute;
            top: 1rem;
            right: 1rem;
            z-index: 10;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(0, 0, 0, 0.12);
            background-color: rgba(255, 255, 255, 0.85);
            color: #212529;
        }

        [data-bs-theme="dark"] {
            color-scheme: dark;
        }
        [data-bs-theme="dark"] .login-right {
            background-color: #0f131a;
        }
        [data-bs-theme="dark"] .login-theme-toggle {
            border-color: rgba(255, 255, 255, 0.16);
            background-color: rgba(22, 27, 34, 0.85);
            color: #f0f6fc;
        }
        [data-bs-theme="dark"] .card {
            background-color: #161b22 !important;
            color: #e6edf3;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
        }
        [data-bs-theme="dark"] .text-dark {
            color: #f0f6fc !important;
        }
        [data-bs-theme="dark"] .text-secondary,
        [data-bs-theme="dark"] .text-muted {
            color: #9ba6b2 !important;
        }
        [data-bs-theme="dark"] .form-control,
        [data-bs-theme="dark"] .form-control.bg-light {
            background-color: #0d1117 !important;
            color: #e6edf3 !important;
            border-color: rgba(255, 255, 255, 0.15) !important;
        }

        @media (max-width: 991px) {
            .login-right {
                background-image: url("{{ asset('images/landing-bg.png') }}");
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                position: relative;
            }
            .login-right::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.15);
                z-index: 1;
            }
            .login-right > * {
                position: relative;
                z-index: 2;
            }
        }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row g-0">
            
            <div class="col-lg-8 d-none d-lg-block login-left">
            </div>

            <div class="col-lg-4 d-flex align-items-center justify-content-center login-right px-4">
                <button type="button" id="loginThemeToggle" class="login-theme-toggle" aria-label="Ganti tema gelap/terang" title="Ganti tema gelap/terang">
                    <i class="bi bi-moon-stars-fill" id="loginThemeIcon"></i>
                </button>
                
                <div class="card shadow-lg border-0" style="width: 100%; max-width: 400px; border-radius: 15px;">
                    <div class="card-body p-4">
                        
                        <div class="text-center mb-4">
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
                            
                            <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm py-2" style="border-radius: 8px;">
                                Login
                            </button>
                            
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted" style="font-size: 0.75rem;">&copy; {{ date('Y') }} Sistem Informasi Akademik Sekolah</small>
                        </div>

                    </div>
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