@extends('layouts.app')

@section('title', 'Tambah Participant - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold text-white mb-0">Tambah Participant Baru</h3>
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

                <form method="POST" action="{{ route('participants.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">No. HP</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label fw-semibold">Foto Participant <small class="text-muted fw-normal">(JPG, JPEG, PNG, WEBP — maks. 2 MB)</small></label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary fw-bold px-4">Simpan Participant</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection