@extends('layouts.app')

@section('title', 'Pendaftaran - KursusKu')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0" style="border-top: 4px solid #dc3545 !important;">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3 pb-2 border-bottom">Form Pendaftaran Kursus</h5>

                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ url('/pendaftaran') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               value="{{ old('nama') }}"
                               class="form-control @error('nama') is-invalid @enderror"
                               placeholder="Masukkan nama Anda"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@domain.com"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">No. HP</label>
                        <input type="text"
                               id="phone"
                               name="phone"
                               value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="mb-3">
                        <label for="kursus" class="form-label fw-semibold">Pilihan Kursus <span class="text-danger">*</span></label>
                        <select id="kursus"
                                name="kursus"
                                class="form-select @error('kursus') is-invalid @enderror"
                                required>
                            <option value="">-- Pilih Program Kursus --</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}" @selected(old('kursus') == $course->id)>
                                    {{ $course->code }} - {{ $course->name }} (Rp {{ number_format($course->fee, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
<div id="quota-box" class="form-text fw-bold" aria-live="polite"></div>
                    </div>

                    <div class="mb-4">
                        <label for="photo" class="form-label fw-semibold">
                            Foto Participant <small class="text-muted fw-normal">(Opsional)</small>
                        </label>
                        <input type="file"
                               id="photo"
                               name="photo"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="form-control @error('photo') is-invalid @enderror">
                        <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG, WEBP (Maks. 2 MB)</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                        Daftar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    const kursus = document.querySelector('select[name="kursus"]');
    async function cekKuota() {
        const box = document.getElementById('quota-box');
        const id = kursus.value;
        if (!id) { box.textContent = ''; return; }
        box.textContent = 'Mengecek kuota...';
        try {
            const res = await fetch(`{{ route('course.availability') }}?course=${encodeURIComponent(id)}`);
            if (!res.ok) throw new Error();
            const d = await res.json();
            box.textContent = d.remaining > 0 ? `Sisa kuota: ${d.remaining} dari ${d.quota}` : 'Kuota penuh';
        } catch (e) {
            box.textContent = 'Gagal mengecek kuota.';
        }
    }
    kursus.addEventListener('change', cekKuota);
    cekKuota();
</script>
@endsection