@extends('layouts.app')

@section('content')
<div class="row">
    <!-- Left Column: Charts and Table -->
    <div class="col-lg-8">
        <div class="row">
            @foreach(['10', '11', '12'] as $class)
            @php
                $classTotal = collect($chartData[$class] ?? [])->sum('total');
            @endphp
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold text-dark">{{ __('Kelas') }} {{ $class }}</div>
                            <small class="text-muted" style="font-size: 0.74rem;">{{ __('Jumlah Siswa per Jurusan') }}</small>
                        </div>
                        <span class="badge rounded-pill bg-primary-subtle text-primary fw-semibold px-2 py-1" style="font-size: 0.75rem;">
                            {{ $classTotal }} {{ __('Siswa') }}
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-between p-3">
                        <div class="position-relative mx-auto" style="width: 185px; height: 185px;">
                            <canvas id="chart{{ $class }}"></canvas>
                            @if($classTotal > 0)
                            <div class="position-absolute top-50 start-50 translate-middle text-center pointer-events-none" style="pointer-events: none;">
                                <div class="fw-bold text-dark lh-1" style="font-size: 1.5rem;">{{ $classTotal }}</div>
                                <small class="text-muted" style="font-size: 0.7rem;">{{ __('Total Siswa') }}</small>
                            </div>
                            @endif
                        </div>
                        <div id="legend{{ $class }}" class="mt-3 d-flex flex-column gap-1" style="font-size: 0.76rem;"></div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">{{ __('Nilai Akhir per Mata Pelajaran') }}</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>{{ __('Mata Pelajaran') }}</th>
                                <th>{{ __('Nilai Akhir Seluruh Siswa') }}</th>
                                <th>{{ __('Predikat') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($averageScores as $course)
                            @php
                                $avg = $course->scores_avg_score;
                                if ($avg === null) {
                                    $predikatLabel = '-';
                                    $predikatClass = 'bg-secondary-subtle text-secondary';
                                } elseif ($avg >= 90) {
                                    $predikatLabel = __('Sangat Baik');
                                    $predikatClass = 'bg-success-subtle text-success';
                                } elseif ($avg >= 80) {
                                    $predikatLabel = __('Baik');
                                    $predikatClass = 'bg-primary-subtle text-primary';
                                } elseif ($avg >= 70) {
                                    $predikatLabel = __('Cukup');
                                    $predikatClass = 'bg-warning-subtle text-warning';
                                } else {
                                    $predikatLabel = __('Perlu Bimbingan');
                                    $predikatClass = 'bg-danger-subtle text-danger';
                                }
                            @endphp
                            <tr>
                                <td class="fw-medium">{{ $course->name }}</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1">
                                        {{ $avg !== null ? number_format($avg, 1) : '-' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge rounded-pill {{ $predikatClass }} fw-semibold px-2 py-1">
                                        {{ $predikatLabel }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Profile and Date Cards -->
    <div class="col-lg-4">
        <!-- Card Profile (myITS Style) -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 54px; height: 54px; background: linear-gradient(135deg, #1b68cf 0%, #8b5cf6 100%);">
                        <i class="mdi mdi-account fs-2"></i>
                    </div>
                    <div class="overflow-hidden">
                        <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1.15rem;">{{ Auth::user()->name }}</h5>
                    </div>
                </div>
                <div class="ps-1">
                    <button class="btn btn-link text-decoration-none fw-semibold d-inline-flex align-items-center gap-2 mt-1 p-0 border-0" style="color: #1b68cf; font-size: 0.95rem;" data-bs-toggle="modal" data-bs-target="#accountSettingsModal">
                        <span>{{ __('Account Settings') }}</span>
                        <i class="mdi mdi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Card Tanggal (myITS Style) -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-1" style="color: #0b2545; font-size: 1.75rem;">{{ now()->translatedFormat('l') }}</h3>
                <p class="fw-semibold mb-0" style="color: #1b68cf; font-size: 1.05rem;">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <!-- Card Ringkasan Akademik (2x2 Grid) -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark">{{ __('Ringkasan Akademik') }}</h6>
            </div>
            <div class="card-body p-3">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-primary-subtle text-primary" style="width: 30px; height: 30px;">
                                    <i class="mdi mdi-school" style="font-size: 1.05rem;"></i>
                                </span>
                                <small class="text-muted fw-medium" style="font-size: 0.74rem;">{{ __('Total Siswa') }}</small>
                            </div>
                            <div class="fw-bold text-dark lh-1" style="font-size: 1.4rem;">{{ $totalStudents }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-success-subtle text-success" style="width: 30px; height: 30px;">
                                    <i class="mdi mdi-account-tie" style="font-size: 1.05rem;"></i>
                                </span>
                                <small class="text-muted fw-medium" style="font-size: 0.74rem;">{{ __('Total Guru') }}</small>
                            </div>
                            <div class="fw-bold text-dark lh-1" style="font-size: 1.4rem;">{{ $totalGurus }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-info-subtle text-info" style="width: 30px; height: 30px;">
                                    <i class="mdi mdi-book-open-variant" style="font-size: 1.05rem;"></i>
                                </span>
                                <small class="text-muted fw-medium" style="font-size: 0.74rem;">{{ __('Total Mapel') }}</small>
                            </div>
                            <div class="fw-bold text-dark lh-1" style="font-size: 1.4rem;">{{ $totalCourses }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-warning-subtle text-warning" style="width: 30px; height: 30px;">
                                    <i class="mdi mdi-chart-line" style="font-size: 1.05rem;"></i>
                                </span>
                                <small class="text-muted fw-medium" style="font-size: 0.74rem;">{{ __('Rata-rata Nilai') }}</small>
                            </div>
                            <div class="fw-bold text-dark lh-1" style="font-size: 1.4rem;">{{ number_format($schoolAvgScore, 1) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card Siswa Nilai Tertinggi (Top 10 di Sekolah) -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold text-dark">{{ __('Siswa Nilai Tertinggi') }}</h6>
                    <small class="text-muted" style="font-size: 0.74rem;">{{ __('Top 10 di Sekolah') }}</small>
                </div>
                <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-warning-subtle text-warning" style="width: 30px; height: 30px;">
                    <i class="mdi mdi-trophy-outline" style="font-size: 1.05rem;"></i>
                </span>
            </div>
            <div class="card-body p-3">
                @forelse($topStudents as $index => $topStudent)
                    @php
                        $rank = $index + 1;
                        $rankClass = match ($rank) {
                            1 => 'bg-warning-subtle text-warning',
                            2 => 'bg-primary-subtle text-primary',
                            3 => 'bg-info-subtle text-info',
                            default => 'bg-secondary-subtle text-secondary',
                        };
                    @endphp
                    <div class="d-flex align-items-center justify-content-between gap-2 py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <span class="badge rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0 {{ $rankClass }}" style="width: 26px; height: 26px; font-size: 0.72rem;">
                                {{ $rank }}
                            </span>
                            <div class="overflow-hidden">
                                <div class="fw-semibold text-dark text-truncate" style="font-size: 0.85rem;">
                                    {{ $topStudent->user->name ?? '-' }}
                                </div>
                                <small class="text-muted d-block text-truncate" style="font-size: 0.72rem;">
                                    {{ $topStudent->class_name }} &bull; {{ $topStudent->major->name_major ?? '-' }}
                                </small>
                            </div>
                        </div>
                        <span class="badge rounded-pill bg-success-subtle text-success fw-bold px-2 py-1 flex-shrink-0" style="font-size: 0.75rem;">
                            {{ number_format($topStudent->scores_avg_score, 1) }}
                        </span>
                    </div>
                @empty
                    <p class="text-muted text-center small my-3 mb-0">{{ __('Belum ada data nilai siswa') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script id="chart-data" type="application/json">
    @json($chartData)
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const chartData = JSON.parse(document.getElementById('chart-data').textContent);
        const palette = ['#3b82f6', '#10b981', '#06b6d4', '#f59e0b', '#8b5cf6', '#ec4899'];
        const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const cardBg = isDark ? '#161b22' : '#ffffff';
        const studentWord = @json(__('Siswa'));
        const emptyText = @json(__('Belum ada data siswa'));

        function abbreviateMajor(name) {
            if (!name) return '';
            const map = {
                'Desain Komunikasi Visual': 'DKV',
                'Teknik Kendaraan Ringan': 'TKR',
                'Teknik Instalasi Tenaga Listrik': 'TITL',
                'Teknik Pemesinan': 'TPM'
            };
            if (map[name]) return map[name];
            return name.split(/\s+/).map(w => w[0] ? w[0].toUpperCase() : '').join('');
        }

        ['10', '11', '12'].forEach(cls => {
            const data = chartData[cls];
            const canvas = document.getElementById('chart' + cls);
            const legendEl = document.getElementById('legend' + cls);

            if (data && data.length > 0) {
                const total = data.reduce((sum, d) => sum + Number(d.total), 0);

                new Chart(canvas, {
                    type: 'doughnut',
                    data: {
                        labels: data.map(d => d.name_major),
                        datasets: [{
                            data: data.map(d => Number(d.total)),
                            backgroundColor: data.map((_, i) => palette[i % palette.length]),
                            borderColor: cardBg,
                            borderWidth: 2,
                            borderRadius: 6,
                            spacing: 2,
                            hoverOffset: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                padding: 8,
                                cornerRadius: 10,
                                boxWidth: 9,
                                boxHeight: 9,
                                bodyFont: { size: 12, weight: '600' },
                                callbacks: {
                                    title: function() {
                                        return '';
                                    },
                                    label: function(ctx) {
                                        const val = ctx.parsed || 0;
                                        const pct = total > 0 ? Math.round((val / total) * 100) : 0;
                                        return ` ${abbreviateMajor(ctx.label)}: ${val} ${studentWord.toLowerCase()} (${pct}%)`;
                                    }
                                }
                            }
                        }
                    }
                });

                if (legendEl) {
                    legendEl.innerHTML = data.map((d, i) => {
                        const color = palette[i % palette.length];
                        return `
                            <div class="d-flex align-items-center justify-content-between gap-2 px-1">
                                <div class="d-flex align-items-center gap-2 text-truncate">
                                    <span class="rounded-circle flex-shrink-0" style="width: 9px; height: 9px; background-color: ${color};"></span>
                                    <span class="text-muted text-truncate" title="${d.name_major}">${d.name_major}</span>
                                </div>
                                <span class="fw-semibold text-dark flex-shrink-0">${d.total}</span>
                            </div>
                        `;
                    }).join('');
                }
            } else {
                canvas.style.display = 'none';
                canvas.parentElement.innerHTML = `<p class="text-muted text-center my-5">${emptyText}</p>`;
            }
        });
    });
</script>
@endpush