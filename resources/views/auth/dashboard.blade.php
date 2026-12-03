@extends('layouts.app')

@section('title', 'Dashboard - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <span class="text-uppercase small fw-bold text-light opacity-75">Role Based Access Control</span>
        <h2 class="fw-bold mb-1 text-white">Hak akses {{ ucfirst($user->role) }}</h2>
        <p class="text-light opacity-75 mb-0">
            Login sebagai <strong>{{ $user->name }}</strong> ({{ $user->email }}) — Role: <span class="badge bg-light text-dark">{{ strtoupper($user->role) }}</span>
        </p>
    </div>
    <div class="d-flex align-items-center gap-2">
        @if($user->isAdmin())
            <a href="{{ route('staff.index') }}" class="btn btn-light fw-bold rounded-pill px-4 py-2">
                Kelola Akun Staff
            </a>
        @endif
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger fw-bold px-4 py-2">
                Logout
            </button>
        </form>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm mb-4">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Tabel Matriks Hak Akses Admin & Operator --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-muted small text-uppercase">
                        <th>Fitur</th>
                        <th style="width: 140px;">Admin</th>
                        <th style="width: 140px;">Operator</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Lihat dashboard &amp; data operasional</td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                    </tr>
                    <tr>
                        <td>Tambah / edit Course &amp; Participant</td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                    </tr>
                    <tr>
                        <td>Tambah Enrollment</td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                    </tr>
                    <tr>
                        <td>Delete Course &amp; Participant</td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                        <td><span class="fw-semibold text-danger">Tidak</span></td>
                    </tr>
                    <tr>
                        <td>Kelola akun Admin / Operator</td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                        <td><span class="fw-semibold text-danger">Tidak</span></td>
                    </tr>
                    <tr>
                        <td>Edit profil &amp; password sendiri</td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                        <td><span class="fw-semibold text-success">Ya</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Edit Profil & Password Sendiri --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Edit Profil &amp; Password Sendiri</h5>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password Baru <small class="text-muted fw-normal">(opsional, min. 6 karakter)</small></label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password">
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>

                    <button type="submit" class="btn btn-primary fw-bold px-4">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Ringkasan Data Operasional --}}
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">Ringkasan Data KursusKu</h5>
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 rounded bg-light border">
                            <small class="text-muted d-block">Total Kursus</small>
                            <h3 class="fw-bold mb-0 text-primary">{{ $stats['total_courses'] }}</h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded bg-light border">
                            <small class="text-muted d-block">Kursus Open</small>
                            <h3 class="fw-bold mb-0 text-success">{{ $stats['open_courses'] }}</h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded bg-light border">
                            <small class="text-muted d-block">Total Peserta</small>
                            <h3 class="fw-bold mb-0 text-dark">{{ $stats['total_participants'] }}</h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded bg-light border">
                            <small class="text-muted d-block">Total Enrollment</small>
                            <h3 class="fw-bold mb-0 text-info">{{ $stats['total_enrollments'] }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection