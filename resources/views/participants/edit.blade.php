@extends('layouts.app')

@section('title', 'Edit Participant - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold text-white mb-0">Edit Data Participant</h3>
            <a href="{{ route('participants.index') }}" class="btn btn-light btn-sm fw-semibold">Kembali</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger border-0">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('participants.update', $participant) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img src="{{ $participant->photo_url }}"
                             alt="{{ $participant->name }}"
                             width="72"
                             height="72"
                             class="rounded-circle border"
                             style="object-fit: cover;">
                        <div>
                            <div class="fw-bold">{{ $participant->name }}</div>
                            <small class="text-muted">Foto profil saat ini</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name', $participant->name) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email', $participant->email) }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">No. HP</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $participant->phone) }}" class="form-control">
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label fw-semibold">Ganti Foto <small class="text-muted fw-normal">(kosongkan jika tidak ingin mengganti)</small></label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary fw-bold px-4">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection