@extends('layouts.app')

@section('title', 'Daftar Participant - KursusKu')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1 text-white">Daftar Participant</h2>
        <p class="text-light opacity-75 mb-0">Admin dan Operator dapat menambah atau memperbarui data participant. Aksi hapus khusus Admin.</p>
    </div>
    <div class="d-flex align-items-center gap-3">
        <span class="badge bg-secondary fs-6">
            Total: <strong>{{ $participants->total() }}</strong>
        </span>
        <a href="{{ route('participants.create') }}" class="btn btn-primary fw-bold px-3 py-2">
            + Tambah Participant
        </a>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Form Pencarian --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('participants.index') }}" class="row g-2">
            <div class="col-md-9">
                <input type="search"
                       name="q"
                       value="{{ $q ?? '' }}"
                       class="form-control"
                       placeholder="Cari nama atau email participant...">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Cari</button>
                <a href="{{ route('participants.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center py-3" style="width: 50px;">NO</th>
                        <th class="text-center py-3" style="width: 80px;">FOTO</th>
                        <th class="py-3">NAMA</th>
                        <th class="py-3">EMAIL</th>
                        <th class="py-3">NO. HP</th>
                        <th class="text-center py-3">ENROLLMENT</th>
                        <th class="text-center py-3" style="width: 160px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($participants as $index => $participant)
                        <tr>
                            <td class="text-center fw-bold">{{ $participants->firstItem() + $index }}</td>
                            <td class="text-center">
                                <img src="{{ $participant->photo_url }}"
                                     alt="{{ $participant->name }}"
                                     width="44"
                                     height="44"
                                     class="rounded-circle border"
                                     style="object-fit: cover;">
                            </td>
                            <td class="fw-bold">{{ $participant->name }}</td>
                            <td>{{ $participant->email }}</td>
                            <td>{{ $participant->phone ?: '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark">{{ $participant->enrollments_count }} kursus</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('participants.show', $participant) }}" class="btn btn-sm btn-outline-primary">Detail</a>
<a href="{{ route('participants.edit', $participant) }}" class="btn btn-sm btn-outline-warning">
                                        Edit
                                    </a>
                                    @if (auth()->user()->isAdmin())
                                        <form method="POST" action="{{ route('participants.destroy', $participant) }}" onsubmit="return confirm('Hapus data participant ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada data participant.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($participants->hasPages())
        <div class="card-footer d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <small class="pagination-info">
                Menampilkan {{ $participants->firstItem() }}–{{ $participants->lastItem() }} dari {{ $participants->total() }} participant
            </small>
            {{ $participants->links() }}
        </div>
    @endif
</div>
@endsection