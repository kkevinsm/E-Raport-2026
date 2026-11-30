@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <h3 class="fw-bold text-dark mb-4">{{ __('Web Settings') }}</h3>

    <!-- Display Mode Card -->
    <div class="card shadow-sm mb-3">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="pt-1">
                    <i class="mdi mdi-weather-night fs-4 text-secondary" id="webSettingsThemeIcon"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold text-dark mb-1">{{ __('Display Mode') }}</h6>
                    <p class="text-muted small mb-3">{{ __('Select the display mode that is comfortable for you') }}</p>
                    <div class="dropdown">
                        <button class="btn dropdown-toggle dropdown-toggle-card" type="button" id="displayModeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="displayModeLabel">{{ __('Light Mode') }}</span>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="displayModeDropdown">
                            <li>
                                <button type="button" class="dropdown-item display-mode-option" data-mode="light">{{ __('Light Mode') }}</button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item display-mode-option" data-mode="dark">{{ __('Dark Mode') }}</button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item display-mode-option" data-mode="system">{{ __('System Default') }}</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Language Card -->
    <div class="card shadow-sm mb-3">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="pt-1">
                    <i class="mdi mdi-translate fs-4 text-secondary"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold text-dark mb-1">{{ __('Language') }}</h6>
                    <p class="text-muted small mb-3">{{ __('Select your preferred language') }}</p>
                    <form action="{{ route('locale.switch') }}" method="POST" id="localeSwitchForm" class="m-0">
                        @csrf
                        <input type="hidden" name="locale" id="localeInput" value="{{ app()->getLocale() }}">
                        <div class="dropdown">
                            <button class="btn dropdown-toggle dropdown-toggle-card" type="button" id="languageDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <span>{{ app()->getLocale() === 'en' ? __('English') : __('Bahasa Indonesia') }}</span>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="languageDropdown">
                                <li>
                                    <button type="button" class="dropdown-item locale-option {{ app()->getLocale() === 'id' ? 'active' : '' }}" data-locale="id">
                                        {{ __('Bahasa Indonesia') }}
                                    </button>
                                </li>
                                <li>
                                    <button type="button" class="dropdown-item locale-option {{ app()->getLocale() === 'en' ? 'active' : '' }}" data-locale="en">
                                        {{ __('English') }}
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var labelEl = document.getElementById('displayModeLabel');
        var iconEl = document.getElementById('webSettingsThemeIcon');
        var options = document.querySelectorAll('.display-mode-option');

        var modeLabels = {
            light: @json(__('Light Mode')),
            dark: @json(__('Dark Mode')),
            system: @json(__('System Default'))
        };

        function resolveTheme(mode) {
            if (mode === 'system') {
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            return mode;
        }

        function syncDisplayUI(mode) {
            if (labelEl) {
                labelEl.textContent = modeLabels[mode] || modeLabels.light;
            }
            options.forEach(function (btn) {
                btn.classList.toggle('active', btn.getAttribute('data-mode') === mode);
            });
            var effective = resolveTheme(mode);
            if (iconEl) {
                iconEl.className = effective === 'dark'
                    ? 'mdi mdi-weather-night fs-4 text-primary'
                    : 'mdi mdi-weather-sunny fs-4 text-warning';
            }
        }

        var currentMode = 'system';
        try {
            var saved = localStorage.getItem('theme');
            currentMode = saved ? saved : 'system';
        } catch (e) {}

        syncDisplayUI(currentMode);

        options.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var mode = btn.getAttribute('data-mode');
                try {
                    if (mode === 'system') {
                        localStorage.removeItem('theme');
                    } else {
                        localStorage.setItem('theme', mode);
                    }
                } catch (e) {}
                document.documentElement.setAttribute('data-bs-theme', resolveTheme(mode));
                syncDisplayUI(mode);
            });
        });

        var localeForm = document.getElementById('localeSwitchForm');
        var localeInput = document.getElementById('localeInput');
        document.querySelectorAll('.locale-option').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!localeForm || !localeInput) return;
                localeInput.value = btn.getAttribute('data-locale');
                localeForm.submit();
            });
        });
    })();
</script>
@endpush
