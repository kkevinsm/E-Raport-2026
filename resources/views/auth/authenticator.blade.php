<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Microsoft Authenticator - E-Raport</title>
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
        .auth-card-wrapper {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 420px;
        }
        .auth-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.28);
        }
        .ms-logo-grid {
            display: grid;
            grid-template-columns: repeat(2, 10px);
            gap: 2px;
        }
        .ms-logo-grid span {
            width: 10px;
            height: 10px;
            border-radius: 2px;
        }
        .otp-input {
            letter-spacing: 0.45em;
            font-size: 1.35rem;
            font-weight: 700;
            text-align: center;
            padding-left: 1.25rem;
        }
        .dummy-otp-box {
            background-color: #f8f9fa;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 12px;
        }
        [data-bs-theme="dark"] {
            color-scheme: dark;
        }
        [data-bs-theme="dark"] body::before {
            background: rgba(0, 0, 0, 0.52);
        }
        [data-bs-theme="dark"] .auth-card {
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
        [data-bs-theme="dark"] .dummy-otp-box {
            background-color: #0d1117;
            border-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>

    <div class="auth-card-wrapper">
        <div class="card auth-card">
            <div class="card-body p-4 p-sm-5">

                <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                    <div class="ms-logo-grid" aria-hidden="true">
                        <span style="background: #f25022;"></span>
                        <span style="background: #7fba00;"></span>
                        <span style="background: #00a4ef;"></span>
                        <span style="background: #ffb900;"></span>
                    </div>
                    <span class="fw-bold text-dark" style="font-size: 0.95rem;">Microsoft Authenticator</span>
                </div>

                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary mb-3" style="width: 56px; height: 56px;">
                        <i class="mdi mdi-shield-check-outline" style="font-size: 1.75rem;"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-1">Verifikasi 2 Langkah</h5>
                    <p class="text-muted small mb-0">
                        Masukkan 6 digit kode dari aplikasi Microsoft Authenticator untuk akun
                        <strong class="text-dark">{{ $user->username }}</strong>.
                    </p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger p-2 mb-3 text-center">
                        <small>{{ $errors->first() }}</small>
                    </div>
                @endif

                <form action="{{ route('2fa.verify') }}" method="POST" id="authenticatorForm">
                    @csrf

                    <div class="mb-3">
                        <label for="otpCodeInput" class="form-label fw-bold text-secondary small mb-1">Kode Verifikasi (6 Digit)</label>
                        <input type="text"
                               name="code"
                               id="otpCodeInput"
                               class="form-control bg-light otp-input"
                               placeholder="••••••"
                               maxlength="6"
                               inputmode="numeric"
                               pattern="[0-9]{6}"
                               autocomplete="one-time-code"
                               required
                               autofocus>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm py-2" style="background-color: #1b68cf; border-color: #1b68cf; border-radius: 10px;">
                        Verifikasi & Masuk
                    </button>
                </form>

                <div class="dummy-otp-box p-3 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-dark" style="font-size: 0.78rem;">Dummy Security (Dev / Portfolio)</span>
                        <span class="badge text-bg-primary rounded-pill" style="font-size: 0.65rem;">2FA Dummy</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <small class="text-muted" style="font-size: 0.74rem;">
                            Kode OTP: <code class="fw-bold">123456</code>
                        </small>
                        <button type="button" id="fillDummyOtpBtn" class="btn btn-sm btn-outline-primary fw-semibold" style="border-radius: 8px; font-size: 0.74rem;">
                            Isi & Verifikasi
                        </button>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <a href="{{ route('login') }}" class="text-decoration-none small text-muted">
                        <i class="mdi mdi-arrow-left me-1"></i>Kembali ke Login
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('fillDummyOtpBtn').addEventListener('click', function () {
            document.getElementById('otpCodeInput').value = '123456';
            document.getElementById('authenticatorForm').submit();
        });
    </script>
</body>
</html>
