@extends('layouts.app')

@section('title', 'Edit Kursus - KursusKu')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-9 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white fw-bold fs-5 d-flex justify-content-between align-items-center">
                <span>Edit Kursus</span>
                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-light">Batal</a>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('courses.update', $course) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4 text-center">
                        <img src="{{ $course->photo_url }}"
                             alt="{{ $course->name }}"
                             class="img-fluid rounded border shadow-sm"
                             style="max-height: 200px; width: 100%; object-fit: cover;">
                        <small class="text-muted d-block mt-1">Foto / Banner kursus saat ini</small>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="code" class="form-label fw-bold">Kode Kursus *</label>
                            <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $course->code) }}" required maxlength="20">
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label for="name" class="form-label fw-bold">Nama Kursus *</label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $course->name) }}" required maxlength="120">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="instructor" class="form-label fw-bold">Instruktur / Pengajar</label>
                            <input type="text" id="instructor" name="instructor" class="form-control @error('instructor') is-invalid @enderror" value="{{ old('instructor', $course->instructor) }}" placeholder="Contoh: Budi Santoso, M.Kom" maxlength="100">
                            @error('instructor') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="duration" class="form-label fw-bold">Durasi Pertemuan</label>
                            <input type="text" id="duration" name="duration" class="form-control @error('duration') is-invalid @enderror" value="{{ old('duration', $course->duration) }}" placeholder="Contoh: 8 Pertemuan (16 Jam)" maxlength="60">
                            @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="photo" class="form-label fw-bold">Ganti Foto / Banner <small class="text-muted fw-normal">(Kosongkan jika tetap)</small></label>
                        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('photo') is-invalid @enderror">
                        <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG, WEBP (Maks. 2 MB)</small>
                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Icon Kursus (maks. 1 MB)</label>
                        <input type="file" name="icon" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('icon') is-invalid @enderror">
                        @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Video Singkat MP4/WEBM (maks. 20 MB)</label>
                        <input type="file" name="video" accept=".mp4,.webm" class="form-control @error('video') is-invalid @enderror">
                        @error('video') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Deskripsi Singkat</label>
                        <textarea id="description" name="description" class="form-control @error('description') is-invalid @enderror" rows="2">{{ old('description', $course->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="syllabus" class="form-label fw-bold">Detail Materi / Silabus</label>
                        <textarea id="syllabus" name="syllabus" class="form-control @error('syllabus') is-invalid @enderror" rows="4" placeholder="Tuliskan pokok bahasan atau modul pembelajaran...">{{ old('syllabus', $course->syllabus) }}</textarea>
                        @error('syllabus') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="fee" class="form-label fw-bold">Biaya (Rp) *</label>
                            <input type="number" id="fee" name="fee" class="form-control @error('fee') is-invalid @enderror" value="{{ old('fee', $course->fee) }}" min="0" required>
                            @error('fee') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="quota" class="form-label fw-bold">Kuota *</label>
                            <input type="number" id="quota" name="quota" class="form-control @error('quota') is-invalid @enderror" value="{{ old('quota', $course->quota) }}" min="1" max="500" required>
                            @error('quota') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="start_date" class="form-label fw-bold">Tanggal Mulai *</label>
                            <input type="date" id="start_date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date', $course->start_date ? \Carbon\Carbon::parse($course->start_date)->format('Y-m-d') : '') }}" required>
                            @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label fw-bold">Status *</label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed'] as $val => $label)
                                    <option value="{{ $val }}" @selected(old('status', $course->status) === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">Simpan Perubahan</button>
                    <a href="{{ route('courses.show', $course) }}" class="btn btn-link text-decoration-none w-100 text-center mt-2">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection