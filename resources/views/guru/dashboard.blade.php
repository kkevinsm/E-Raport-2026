@extends('layouts.app')

@section('content')
@php
    $totalCourses = $guru->courses->count();
    $sem1Count = $guru->courses->where('semester', 1)->count();
    $sem2Count = $guru->courses->where('semester', 2)->count();
@endphp

<div class="row">
    <!-- Left Column: Summary Stats & Courses Table -->
    <div class="col-lg-8">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-medium d-block mb-1">{{ __('Total Mapel') }}</small>
                            <h3 class="fw-bold text-dark mb-0">{{ $totalCourses }}</h3>
                        </div>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary-subtle text-primary" style="width: 46px; height: 46px;">
                            <i class="mdi mdi-book-open-variant fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-medium d-block mb-1">Semester 1</small>
                            <h3 class="fw-bold text-dark mb-0">{{ $sem1Count }}</h3>
                        </div>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-info-subtle text-info" style="width: 46px; height: 46px;">
                            <i class="mdi mdi-numeric-1-box-outline fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted fw-medium d-block mb-1">Semester 2</small>
                            <h3 class="fw-bold text-dark mb-0">{{ $sem2Count }}</h3>
                        </div>
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-warning-subtle text-warning" style="width: 46px; height: 46px;">
                            <i class="mdi mdi-numeric-2-box-outline fs-4"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">Mata Pelajaran yang Anda Ampu</h6>
                <span class="badge rounded-pill bg-primary-subtle text-primary fw-semibold px-2 py-1" style="font-size: 0.75rem;">
                    {{ $totalCourses }} {{ __('Courses') }}
                </span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 55px;">No</th>
                                <th>{{ __('Mata Pelajaran') }}</th>
                                <th>Tahun Ajaran</th>
                                <th>Semester</th>
                                <th>{{ __('Kelas') }}</th>
                                <th>Jurusan</th>
                                <th class="text-center pe-4" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guru->courses as $index => $course)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-semibold text-dark">{{ $course->name }}</td>
                                <td class="text-muted">{{ $course->academic_year ?? '-' }}</td>
                                <td>
                                    @if($course->semester == 1)
                                        <span class="badge rounded-pill bg-info-subtle text-info fw-semibold px-2 py-1">Semester 1</span>
                                    @elseif($course->semester == 2)
                                        <span class="badge rounded-pill bg-warning-subtle text-warning fw-semibold px-2 py-1">Semester 2</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($course->grade)
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary fw-semibold px-2 py-1">{{ __('Kelas') }} {{ $course->grade }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-muted">{{ $course->major->name_major ?? '-' }}</td>
                                <td class="text-center pe-4">
                                    <a href="{{ route('guru.input_nilai', $course->id) }}" class="btn btn-sm btn-primary px-3 d-inline-flex align-items-center gap-1">
                                        <i class="mdi mdi-pencil-outline"></i>
                                        <span>Input Nilai</span>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Anda belum ditugaskan mengajar mata pelajaran apa pun oleh Admin.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Profile, Date, and Teacher Summary Cards (myITS Style) -->
    <div class="col-lg-4">
        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center me-3 shadow-sm flex-shrink-0" style="width: 54px; height: 54px; background: linear-gradient(135deg, #1b68cf 0%, #8b5cf6 100%);">
                        <i class="mdi mdi-account-tie fs-2"></i>
                    </div>
                    <div class="overflow-hidden">
                        <h5 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 1.15rem;">{{ $guru->name }}</h5>
                        <small class="text-muted">{{ $guru->position ?? 'Guru' }}</small>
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
                <h6 class="mb-0 fw-bold text-dark">Informasi Pengajar</h6>
            </div>
            <div class="card-body p-3">
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-muted">NBM / Username</span>
                    <span class="fw-semibold text-dark">{{ $guru->username }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom small">
                    <span class="text-muted">Jabatan</span>
                    <span class="fw-semibold text-dark">{{ $guru->position ?? '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2 small">
                    <span class="text-muted">Total Kelas Diampu</span>
                    <span class="fw-semibold text-dark">{{ $totalCourses }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
