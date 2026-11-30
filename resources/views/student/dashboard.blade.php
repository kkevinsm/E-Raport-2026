@extends('layouts.app')

@section('content')
@php
    $courseAverages = [];
    foreach ($courses as $c) {
        $t = 0;
        $cnt = 0;
        foreach ($categories as $cat) {
            $sc = $student->scores->where('course_id', $c->id)->where('score_category_id', $cat->id)->first();
            if ($sc && $sc->score !== null) {
                $t += $sc->score;
                $cnt++;
            }
        }
        if ($cnt > 0) {
            $courseAverages[] = $t / $cnt;
        }
    }
    $studentOverallAvg = count($courseAverages) > 0 ? array_sum($courseAverages) / count($courseAverages) : 0;
@endphp

<div class="row">
    <!-- Left Column: Filter & Grades Table -->
    <div class="col-lg-8">
        <!-- Filter Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="{{ route('student.dashboard') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 0.9rem;">Tahun Ajaran</label>
                        <select name="academic_year" class="form-select" style="border-radius: 8px;" required>
                            <option value="">-- Pilih Tahun Ajaran --</option>
                            @php
                                $uniqueYears = $periods->pluck('academic_year')->unique();
                            @endphp
                            @foreach($uniqueYears as $year)
                                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold text-secondary" style="font-size: 0.9rem;">Semester</label>
                        <select name="semester" class="form-select" style="border-radius: 8px;" required>
                            <option value="">-- Pilih Semester --</option>
                            <option value="1" {{ $selectedSemester == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                            <option value="2" {{ $selectedSemester == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-semibold">
                            <i class="mdi mdi-magnify me-1"></i> Filter
                        </button>
                        @if($selectedYear && $selectedSemester)
                            <a href="{{ route('student.export_pdf', ['academic_year' => $selectedYear, 'semester' => $selectedSemester]) }}"
                               class="btn btn-danger w-100 fw-semibold d-flex align-items-center justify-content-center gap-1"
                               title="Download PDF Rapor">
                                <i class="mdi mdi-file-pdf-box fs-5"></i>
                                <span>PDF</span>
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Laporan Hasil Belajar -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <div>
                    <h6 class="mb-0 fw-bold text-dark"><i class="mdi mdi-clipboard-check-outline me-2 text-primary"></i>Laporan Hasil Belajar</h6>
                    @if($selectedYear && $selectedSemester)
                        <small class="text-muted">Tahun Ajaran: <strong>{{ $selectedYear }}</strong> | {{ $selectedSemester == 1 ? 'Semester 1 (Ganjil)' : 'Semester 2 (Genap)' }}</small>
                    @endif
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4 text-secondary fw-semibold text-uppercase" style="font-size: 0.78rem; width: 55px;">No</th>
                                <th class="text-secondary fw-semibold text-uppercase" style="font-size: 0.78rem;">{{ __('Mata Pelajaran') }}</th>
                                <th class="text-center text-secondary fw-semibold text-uppercase" style="font-size: 0.78rem; width: 110px;">Nilai Akhir</th>
                                <th class="text-center text-secondary fw-semibold text-uppercase" style="font-size: 0.78rem; width: 130px;">{{ __('Predikat') }}</th>
                                <th class="text-secondary fw-semibold text-uppercase pe-4" style="font-size: 0.78rem;">Capaian Pembelajaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $index => $course)
                                @php
                                    $total = 0;
                                    $count = 0;
                                    foreach($categories as $category) {
                                        $score = $student->scores->where('course_id', $course->id)
                                                                 ->where('score_category_id', $category->id)->first();
                                        $val = $score ? $score->score : null;
                                        if ($val !== null) {
                                            $total += $val;
                                            $count++;
                                        }
                                    }
                                    $finalScore = $count > 0 ? $total / $count : null;
                                    $cp = $student->capaianPembelajaran->where('course_id', $course->id)->first();

                                    if ($finalScore === null) {
                                        $predikatLabel = '-';
                                        $predikatClass = 'bg-secondary-subtle text-secondary';
                                    } elseif ($finalScore >= 90) {
                                        $predikatLabel = __('Sangat Baik');
                                        $predikatClass = 'bg-success-subtle text-success';
                                    } elseif ($finalScore >= 80) {
                                        $predikatLabel = __('Baik');
                                        $predikatClass = 'bg-primary-subtle text-primary';
                                    } elseif ($finalScore >= 70) {
                                        $predikatLabel = __('Cukup');
                                        $predikatClass = 'bg-warning-subtle text-warning';
                                    } else {
                                        $predikatLabel = __('Perlu Bimbingan');
                                        $predikatClass = 'bg-danger-subtle text-danger';
                                    }
                                @endphp
                                <tr>
                                    <td class="ps-4 fw-medium text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold text-dark">{{ $course->name }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">
                                            {{ __('Kelas') }} {{ $course->grade }} &bull; {{ $course->major->name_major ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2" style="border-radius: 8px; font-size: 0.88rem;">
                                            {{ $finalScore !== null ? number_format($finalScore, 1) : '-' }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill {{ $predikatClass }} fw-semibold px-2 py-1">
                                            {{ $predikatLabel }}
                                        </span>
                                    </td>
                                    <td class="pe-4">
                                        @if($cp && !empty($cp->description))
                                            <div class="text-dark fw-normal" style="font-size: 0.88rem; line-height: 1.5; max-width: 520px; white-space: normal;">
                                                {{ $cp->description }}
                                            </div>
                                        @else
                                            <span class="text-muted fst-italic" style="font-size: 0.85rem;">Belum ada deskripsi capaian pembelajaran.</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <div class="mb-3">
                                            <i class="mdi mdi-book-remove-outline fs-1 text-secondary opacity-50"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-1">Data Nilai Tidak Ditemukan</h6>
                                        <p class="mb-0 text-muted" style="font-size: 0.9rem;">
                                            @if($selectedYear && $selectedSemester)
                                                Belum ada nilai atau mata pelajaran yang terdaftar pada Tahun Ajaran {{ $selectedYear }} (Semester {{ $selectedSemester == 1 ? 'Ganjil' : 'Genap' }}).
                                            @else
                                                Anda belum memiliki riwayat kelas atau mata pelajaran yang diatur. Silakan hubungi admin.
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Profile, Date, and Student Academic Summary (myITS Style) -->
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center me-3 shadow-sm flex-shrink-0" style="width: 54px; height: 54px; background: linear-gradient(135deg, #1b68cf 0%, #8b5cf6 100%);">
                        <i class="mdi mdi-account fs-2"></i>
                    </div>
                    <div class="overflow-hidden">
                        <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1.15rem;">{{ $student->user->name }}</h5>
                        <small class="text-muted text-truncate d-block">{{ $student->class_name }} &bull; {{ $student->major->name_major ?? '-' }}</small>
                    </div>
                </div>
                <div class="ps-1">
                    <a href="{{ route('account.settings') }}" class="btn btn-link text-decoration-none fw-semibold d-inline-flex align-items-center gap-2 mt-1 p-0 border-0" style="color: #1b68cf; font-size: 0.95rem;">
                        <span>{{ __('Account Settings') }}</span>
                        <i class="mdi mdi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <h3 class="fw-bold mb-1" style="color: #0b2545; font-size: 1.75rem;">{{ now()->translatedFormat('l') }}</h3>
                <p class="fw-semibold mb-0" style="color: #1b68cf; font-size: 1.05rem;">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark">{{ __('Ringkasan Akademik') }}</h6>
            </div>
            <div class="card-body p-3">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <small class="text-muted d-block mb-1" style="font-size: 0.74rem;">NIS</small>
                            <div class="fw-bold text-dark">{{ $student->nis }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <small class="text-muted d-block mb-1" style="font-size: 0.74rem;">NISN</small>
                            <div class="fw-bold text-dark">{{ $student->nisn ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <small class="text-muted d-block mb-1" style="font-size: 0.74rem;">{{ __('Total Mapel') }}</small>
                            <div class="fw-bold text-dark lh-1" style="font-size: 1.35rem;">{{ $courses->count() }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 bg-light h-100">
                            <small class="text-muted d-block mb-1" style="font-size: 0.74rem;">{{ __('Rata-rata Nilai') }}</small>
                            <div class="fw-bold text-dark lh-1" style="font-size: 1.35rem;">{{ number_format($studentOverallAvg, 1) }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
