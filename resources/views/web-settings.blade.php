@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <h3 class="fw-bold text-dark mb-4">Web Settings</h3>

    <div class="card shadow-sm mb-3">
        <div class="card-body p-4">
            <div class="d-flex align-items-start gap-3">
                <div class="pt-1">
                    <i class="bi bi-moon-stars fs-4 text-secondary" id="webSettingsThemeIcon"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold text-dark mb-1">Display Mode</h6>
                    <p class="text-muted small mb-3">Select the display mode that is comfortable for you</p>
                    <select id="displayModeSelect" class="form-select w-auto" style="min-width: 170px; border-radius: 10px;" aria-label="Display Mode">
                        <option value="light">Light Mode</option>
                        <option value="dark">Dark Mode</option>
                        <option value="system">System Default</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var select = document.getElementById('displayModeSelect');
        var icon = document.getElementById('webSettingsThemeIcon');
        if (!select) return;

        function resolveTheme(mode) {
            if (mode === 'system') {
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            return mode;
        }

        function syncIcon(effectiveTheme) {
            if (!icon) return;
            icon.className = effectiveTheme === 'dark'
                ? 'bi bi-moon-stars fs-4 text-primary'
                : 'bi bi-sun fs-4 text-warning';
        }

        try {
            var saved = localStorage.getItem('theme');
            select.value = saved ? saved : 'system';
        } catch (e) {
            select.value = 'system';
        }

        syncIcon(document.documentElement.getAttribute('data-bs-theme') || 'light');

        select.addEventListener('change', function () {
            var mode = select.value;
            try {
                if (mode === 'system') {
                    localStorage.removeItem('theme');
                } else {
                    localStorage.setItem('theme', mode);
                }
            } catch (e) {}

            var effective = resolveTheme(mode);
            document.documentElement.setAttribute('data-bs-theme', effective);
            syncIcon(effective);
        });
    })();
</script>
@endpush
