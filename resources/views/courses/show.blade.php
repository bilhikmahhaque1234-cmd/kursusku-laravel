@extends('layouts.app')

@section('title', 'Detail Kursus - KursusKu')

@section('content')
<div class="container py-3">

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Navigation & Header Bar --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ route('courses.index') }}" class="btn btn-outline-light d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold">
            <span>←</span> Kembali ke Daftar
        </a>
        <div class="d-flex gap-2">
            @auth <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning fw-bold px-3 py-2 shadow-sm text-dark">
                ✏️ Edit Kursus
            </a> @endauth
            @if (auth()->user()?->isAdmin())
                <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger px-3 py-2 shadow-sm">
                        🗑️ Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Main Detail Card --}}
    <div class="card border-0 shadow-lg overflow-hidden">
        {{-- Foto / Banner Kursus --}}
        <div class="position-relative" style="max-height: 280px; overflow: hidden;">
            <img src="{{ $course->photo_url }}"
                 alt="{{ $course->name }}"
                 class="w-100"
                 style="height: 280px; object-fit: cover;">
        </div>

        {{-- Card Banner Top --}}
        <div class="card-header course-banner border-0 py-4 px-4 px-md-5">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <span class="badge-code fs-6 mb-2">
                        {{ $course->code }}
                    </span>
                    <h2 class="fw-bold text-white mb-1">@include('partials.course-icon', ['course' => $course, 'size' => 40]){{ $course->name }}</h2>
                    @if ($course->instructor || $course->duration)
                        <div class="text-light opacity-75 small mt-1">
                            @if ($course->instructor)
                                <span class="me-3">👨‍🏫 Instruktur: <strong>{{ $course->instructor }}</strong></span>
                            @endif
                            @if ($course->duration)
                                <span>⏱️ Durasi: <strong>{{ $course->duration }}</strong></span>
                            @endif
                        </div>
                    @endif
                </div>
                <div>
                    @if(strtolower($course->status) == 'open')
                        <span class="badge bg-success px-4 py-2 fs-6 shadow-sm">● Open / Buka</span>
                    @elseif(strtolower($course->status) == 'draft')
                        <span class="badge bg-warning text-dark px-4 py-2 fs-6 shadow-sm">● Draft</span>
                    @else
                        <span class="badge bg-secondary px-4 py-2 fs-6 shadow-sm">● {{ ucfirst($course->status) }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Card Body Content --}}
        <div class="card-body p-4 p-md-5">
            {{-- Description Section --}}
            <div class="mb-4">
                <h5 class="fw-bold text-info mb-2">Deskripsi Kursus</h5>
                <p class="text-light fs-6 leading-relaxed mb-0">
                    {{ $course->description ?: 'Tidak ada deskripsi tambahan untuk kursus ini.' }}
                </p>
            </div>

            @if ($course->video)
                <video controls class="w-100 rounded mb-4" src="{{ asset('storage/'.$course->video) }}"></video>
            @endif

            {{-- Syllabus / Detail Materi Section --}}
            <div class="mb-5">
                <h5 class="fw-bold text-info mb-2">Detail Materi &amp; Silabus</h5>
                @if ($course->syllabus)
                    <div class="info-tile text-light" style="white-space: pre-line;">{{ $course->syllabus }}</div>
                @else
                    <p class="text-light opacity-75 mb-0">Belum ada detail materi atau silabus yang ditambahkan.</p>
                @endif
            </div>

            <hr class="my-4 opacity-10">

            {{-- Grid Info Details --}}
            <div class="row g-4 mb-5">
                <div class="col-md-3 col-sm-6">
                    <div class="info-tile h-100">
                        <small class="text-muted d-block fw-semibold text-uppercase fs-7 mb-1">Biaya Pendaftaran</small>
                        <h4 class="fw-bold text-success mb-0">
                            Rp {{ number_format($course->fee, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile h-100">
                        <small class="text-muted d-block fw-semibold text-uppercase fs-7 mb-1">Kuota Terisi</small>
                        <h4 class="fw-bold text-white mb-0">
                            {{ $course->enrollments_count ?? $course->enrollments->count() }} / {{ $course->quota }}
                            <span class="fs-6 fw-normal text-muted">Peserta</span>
                        </h4>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile h-100">
                        <small class="text-muted d-block fw-semibold text-uppercase fs-7 mb-1">Tanggal Mulai</small>
                        <h4 class="fw-bold text-white mb-0">
                            {{ \Carbon\Carbon::parse($course->start_date)->format('d M Y') }}
                        </h4>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6">
                    <div class="info-tile h-100">
                        <small class="text-muted d-block fw-semibold text-uppercase fs-7 mb-1">Instruktur &amp; Durasi</small>
                        <div class="fw-bold text-white">{{ $course->instructor ?: '-' }}</div>
                        <small class="text-light opacity-75">{{ $course->duration ?: '-' }}</small>
                    </div>
                </div>
            </div>

            {{-- Daftar Peserta Terdaftar --}}
            @auth
            <div>
                <h5 class="fw-bold text-info mb-3">Peserta Terdaftar ({{ $course->enrollments->count() }})</h5>
                @if ($course->enrollments->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($course->enrollments as $enrollment)
                            <div class="col-md-6">
                                <div class="info-tile d-flex align-items-center justify-content-between gap-2">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $enrollment->participant->photo_url }}"
                                             alt="{{ $enrollment->participant->name }}"
                                             width="42"
                                             height="42"
                                             class="rounded-circle border"
                                             style="object-fit: cover;">
                                        <div>
                                            <div class="fw-bold text-white">{{ $enrollment->participant->name }}</div>
                                            <small class="text-light opacity-75">{{ $enrollment->participant->email }}</small>
                                        </div>
                                    </div>
                                    <span class="badge bg-info text-dark">{{ ucfirst($enrollment->status) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-light opacity-75 mb-0">Belum ada peserta yang terdaftar pada kursus ini.</p>
                @endif
            </div>
            @endauth
        </div>
    </div>

</div>
@endsection