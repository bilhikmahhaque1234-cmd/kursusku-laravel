@extends('layouts.app')

@section('title', 'Kelola Akun Staff - KursusKu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1 text-white">Kelola Akun Staff (Admin &amp; Operator)</h2>
        <p class="text-light opacity-75 mb-0">Hanya Admin yang dapat menambahkan, mengubah role, atau menghapus akun staff.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-light fw-semibold">Kembali ke Dashboard</a>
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

{{-- Form Tambah Staff Baru --}}
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-3">Tambah Akun Staff Baru</h5>
        <form method="POST" action="{{ route('staff.store') }}" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="name" class="form-control" placeholder="Nama staff" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="staff@kursusku.test" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select" required>
                    <option value="operator">Operator</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary fw-bold w-100">+ Tambah</button>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Daftar Akun Staff --}}
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 py-3">NAMA</th>
                        <th class="py-3">EMAIL</th>
                        <th class="py-3">ROLE</th>
                        <th class="py-3">PASSWORD BARU (OPSIONAL)</th>
                        <th class="text-center py-3" style="width: 190px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($staffs as $staff)
                        <tr>
                            <form method="POST" action="{{ route('staff.update', $staff) }}">
                                @csrf
                                @method('PUT')
                                <td class="ps-4">
                                    <input type="text" name="name" value="{{ $staff->name }}" class="form-control form-control-sm" required>
                                </td>
                                <td>
                                    <input type="email" name="email" value="{{ $staff->email }}" class="form-control form-control-sm" required>
                                </td>
                                <td>
                                    <select name="role" class="form-select form-select-sm">
                                        <option value="admin" @selected($staff->role === 'admin')>Admin</option>
                                        <option value="operator" @selected($staff->role === 'operator')>Operator</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="password" name="password" class="form-control form-control-sm" placeholder="Kosongkan jika tetap">
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                            </form>
                                        @if ($staff->id !== auth()->id())
                                            <form method="POST" action="{{ route('staff.destroy', $staff) }}" onsubmit="return confirm('Hapus akun staff ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection