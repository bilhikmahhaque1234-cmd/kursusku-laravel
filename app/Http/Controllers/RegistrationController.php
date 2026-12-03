<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RegistrationController extends Controller
{
    // Halaman form pendaftaran publik (tanpa login): daftar kursus diambil dari database
    public function create()
    {
        $courses = Course::where('status', 'open')
            ->orderBy('name')
            ->get();

        return view('register', compact('courses'));
    }

    // Endpoint kuota (dipanggil fetch di halaman pendaftaran)
    public function availability(Request $request): JsonResponse
    {
        $course = Course::withCount('enrollments')->find($request->query('course'));

        if (! $course) {
            return response()->json(['message' => 'Kursus tidak ditemukan.'], 404);
        }

        return response()->json([
            'course'    => $course->name,
            'quota'     => $course->quota,
            'remaining' => max($course->quota - $course->enrollments_count, 0),
        ]);
    }

    // Simpan pendaftaran publik: validasi server, cek email participant lama/baru, upload foto, cegah duplikat
    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'nama'   => ['required', 'string', 'max:100'],
                'email'  => ['required', 'email', 'max:120'],
                'phone'  => ['nullable', 'string', 'max:25'],
                'kursus' => ['required', 'integer', 'exists:courses,id'],
                'photo'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'nama.required'   => 'Nama lengkap wajib diisi.',
                'email.required'  => 'Alamat email wajib diisi.',
                'email.email'     => 'Format email tidak valid.',
                'kursus.required' => 'Silakan pilih kursus.',
                'kursus.exists'   => 'Kursus tidak ditemukan.',
                'photo.image'     => 'File foto harus berupa gambar.',
                'photo.mimes'     => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
                'photo.max'       => 'Ukuran foto maksimal 2 MB.',
            ]
        );

        $course = Course::withCount('enrollments')->findOrFail($data['kursus']);

        // Validasi server: tolak jika status course bukan open (misal closed atau draft)
        if ($course->status !== 'open') {
            return back()->withInput()->withErrors(['kursus' => 'Pendaftaran kursus ini sedang ditutup.']);
        }

        if ($course->enrollments_count >= $course->quota) {
            return back()->withInput()->withErrors(['kursus' => 'Kuota kursus ini sudah penuh.']);
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('participants', 'public');
        }

        // Cek apakah email Participant sudah ada di database
        $participant = Participant::where('email', $data['email'])->first();

        if ($participant) {
            // Gunakan Participant lama & perbarui data/foto jika diisi
            $participant->name = $data['nama'];
            if (! empty($data['phone'])) {
                $participant->phone = $data['phone'];
            }
            if ($photoPath) {
                if ($participant->photo && Storage::disk('public')->exists($participant->photo)) {
                    Storage::disk('public')->delete($participant->photo);
                }
                $participant->photo = $photoPath;
            }
            $participant->save();
        } else {
            // Buat Participant baru
            $participant = Participant::create([
                'name'  => $data['nama'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'photo' => $photoPath,
            ]);
        }

        // Tolak jika Participant yang sama mendaftar Course yang sama dua kali
        if ($participant->enrollments()->where('course_id', $course->id)->exists()) {
            return back()->withInput()->withErrors(['kursus' => 'Email ini sudah terdaftar pada kursus tersebut.']);
        }

        $participant->enrollments()->create([
            'course_id' => $course->id,
            'status'    => 'registered',
        ]);

        return redirect()->route('pendaftaran')
            ->with('success', 'Pendaftaran berhasil! ' . $participant->name . ' terdaftar di ' . $course->name . '.');
    }
}