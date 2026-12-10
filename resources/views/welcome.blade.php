@extends('layouts.app')

@section('title', 'Beranda - KursusKu')

@section('content')
{{-- 2. HERO SECTION --}}
<div class="row align-items-center gx-lg-5 gy-4 my-5 py-2">
    <!-- Bagian Kiri: Banner Utama -->
    <div class="col-lg-7 mb-4 mb-lg-0">
        <div class="cyber-card p-4 p-md-5">
            <span class="badge bg-dark text-success border border-success font-monospace px-3 py-2 mb-3">
                PERTEMUAN 11 • CRUD COURSE LENGKAP
            </span>
            <h1 class="display-5 fw-bold text-white mb-3 cyber-font">
                BANGUN KEMAMPUAN WEB DARI PHP SAMPAI LARAVEL.
            </h1>
            <p class="lead text-light opacity-75 mb-4 fs-6">
                KursusKu menyediakan latihan terarah untuk pemula. Data latihan tersimpan di database dengan aturan Form Request Laravel.
            </p>
            <div class="d-flex flex-wrap gap-3">
                <a href="{{ route('courses.index') }}" class="btn-cyber-primary">
                    <span>LIHAT DAFTAR KURSUS</span>
                </a>
                <a href="{{ url('/pendaftaran') }}" class="btn-cyber-outline">
                    <span>DAFTAR SEKARANG</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Bagian Kanan: Gambar Hero -->
    <div class="col-lg-5 d-flex justify-content-center">
        <div class="cyber-hero-wrap">
            <div class="cyber-hero-image">
                <img src="{{ asset('images/hero.png') }}" alt="Hero KursusKu" class="img-fluid">
                <span class="hero-corner hero-corner-tl"></span>
                <span class="hero-corner hero-corner-br"></span>
                <div class="hero-caption">
                    <small>KURSUSKU</small>
                    <strong>BELAJAR DARI NOL, SAMPAI BISA.</strong>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 3. KURSUS PILIHAN SECTION --}}
<div class="mt-5 pt-3">
    <div class="d-flex align-items-center mb-4">
        <div class="title-bar"></div>
        <h3 class="fw-bold mb-0 text-white cyber-font">KURSUS PILIHAN</h3>
    </div>

    <div class="row g-4">
        @forelse (\App\Models\Course::where('status', 'open')->orderBy('id')->take(6)->get() as $course)
            <div class="col-md-4">
                <a href="{{ route('courses.show', $course) }}" class="card h-100 course-card-cyber text-decoration-none">
                    <div class="card-body p-4 text-white">
                        <div class="mb-3">@include('partials.course-icon', ['course' => $course, 'size' => 48])</div>
                        <span class="badge bg-dark text-success border border-success font-monospace mb-3">{{ $course->code }}</span>
                        <h5 class="fw-bold mb-2 cyber-font">{{ $course->name }}</h5>
                        <p class="mb-0">{{ \Illuminate\Support\Str::limit($course->description, 80) }}</p>
                    </div>
                </a>
            </div>
        @empty
            <p class="text-white">Belum ada kursus yang dibuka.</p>
        @endforelse
    </div>
</div>
@endsection