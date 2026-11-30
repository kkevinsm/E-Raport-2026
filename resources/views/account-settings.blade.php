@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <h3 class="fw-bold text-dark mb-4">{{ __('Account Settings') }}</h3>

    <!-- Card Keamanan Akun (Microsoft Authenticator 2FA) -->
    <div class="card shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <span class="d-inline-grid flex-shrink-0" style="grid-template-columns: repeat(2, 11px); gap: 3px;" aria-hidden="true">
                        <span style="width: 11px; height: 11px; border-radius: 2px; background: #f25022;"></span>
                        <span style="width: 11px; height: 11px; border-radius: 2px; background: #7fba00;"></span>
                        <span style="width: 11px; height: 11px; border-radius: 2px; background: #00a4ef;"></span>
                        <span style="width: 11px; height: 11px; border-radius: 2px; background: #ffb900;"></span>
                    </span>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h6 class="fw-bold text-dark mb-0">Microsoft Authenticator</h6>
                            <span class="badge rounded-pill bg-success-subtle text-success fw-semibold px-2 py-1" style="font-size: 0.72rem;">
                                {{ __('Aktif') }} (Dummy)
                            </span>
                        </div>
                        <p class="text-muted small mb-0 mt-1">{{ __('Multi-factor authentication saat login') }}</p>
                    </div>
                </div>
                <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2" style="font-size: 0.8rem;">
                    OTP Demo: 123456
                </span>
            </div>
            <div class="mt-3 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                <span class="text-muted">Secret (Dummy): <code>ERAP-2026-DEMO-AUTH</code></span>
                <span class="text-muted">Username: <strong class="text-dark">{{ $user->username }}</strong> ({{ strtoupper($user->role) }})</span>
            </div>
        </div>
    </div>

    <!-- Card Informasi Akun & Ubah Password -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="mb-0 fw-bold text-dark">{{ __('Pengaturan Akun') }}</h6>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">{{ __('Nama Lengkap (Nickname)') }}</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required placeholder="Nama Lengkap Baru">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">Username / NBM / NIS</label>
                        <input type="text" class="form-control" value="{{ $user->username }}" disabled readonly>
                    </div>
                </div>

                <hr class="my-4 text-muted">
                <h6 class="fw-bold text-dark mb-3">{{ __('Ubah Password') }}</h6>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">{{ __('Password Baru') }}</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diubah" minlength="6">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-secondary">{{ __('Konfirmasi Password Baru') }}</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>

                <small class="text-muted d-block mb-4">
                    <i class="mdi mdi-information me-1 text-primary"></i>
                    @if($user->isDemoAccount())
                        Akun demo portfolio tidak diizinkan mengubah password.
                    @else
                        Lupa password? Hubungi Admin Utama jika Anda bukan pengelola server utama.
                    @endif
                </small>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">
                        {{ __('Simpan Perubahan') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
