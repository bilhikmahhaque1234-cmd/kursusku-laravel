<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Participant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials =$request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember =$request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {$request->session()->regenerate();

            AuditLog::record(
                'LOGIN',
                'Auth',
                'Berhasil masuk ke sistem sebagai ' . strtoupper(Auth::user()->role)
            );

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Berhasil login! Selamat datang, ' . Auth::user()->name . '.');
        }

        return back()
            ->withErrors(['email' => 'Email atau password yang Anda masukkan salah.'])
            ->onlyInput('email');
    }

    public function dashboard()
    {
        $user = Auth::user();

        $allCourses = Course::withCount('enrollments')->get();
        $totalCourses =$allCourses->count();
        $openCourses =$allCourses->where('status', 'open')->count();
        $closedCourses =$allCourses->where('status', 'closed')->count();
        $draftCourses =$allCourses->where('status', 'draft')->count();

        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();$totalQuota = $allCourses->sum('quota');$totalRevenue = $allCourses->sum(fn ($course) => $course->fee * $course->enrollments_count);
        $occupancyRate =$totalQuota > 0 ? round(($totalEnrollments / $totalQuota) * 100, 1) : 0;

        $favorite = $allCourses->where('enrollments_count', '>', 0)->sortByDesc('enrollments_count')->first();

        $stats = [
            'favorite_course'    => $favorite?->name ?? '-',
            'total_courses'      => $totalCourses,
            'open_courses'       => $openCourses,
            'closed_courses'     => $closedCourses,
            'draft_courses'      => $draftCourses,
            'total_participants' => $totalParticipants,
            'total_enrollments'  => $totalEnrollments,
            'total_quota'        => $totalQuota,
            'total_revenue'      => $totalRevenue,
            'occupancy_rate'     => $occupancyRate,
        ];

        // Data Grafik 1: Top 6 Kursus dengan Peserta Terbanyak
        $topCourses =$allCourses->sortByDesc('enrollments_count')->take(6)->values();
        $courseChartLabels =$topCourses->pluck('code')->toArray();
        $courseChartCounts =$topCourses->pluck('enrollments_count')->toArray();
        $courseChartQuotas =$topCourses->pluck('quota')->toArray();

        // Data Grafik 2: Tren Pendaftaran 6 Bulan Terakhir
        $monthlyLabels = [];$monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {$month = now()->startOfMonth()->subMonths($i);$monthlyLabels[] = $month->translatedFormat('M Y');$monthlyCounts[] = Enrollment::whereBetween('created_at', [
                $month->copy()->startOfMonth(),$month->copy()->endOfMonth(),
            ])->count();
        }

        // 5 Aktivitas Audit Log Terbaru
        $recentLogs = AuditLog::latest()->take(5)->get();

        return view('auth.dashboard', compact(
            'user',
            'stats',
            'courseChartLabels',
            'courseChartCounts',
            'courseChartQuotas',
            'monthlyLabels',
            'monthlyCounts',
            'recentLogs'
        ));
    }

    public function updateProfile(Request $request)
    {
        /** @var User $user */$user = Auth::user();

        $validated =$request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name =$validated['name'];
        $user->email =$validated['email'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        AuditLog::record(
            'UPDATE',
            'Auth',
            'Memperbarui profil dan/atau password akun sendiri'
        );

        return back()->with('success', 'Profil dan password berhasil diperbarui.');
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            AuditLog::record(
                'LOGOUT',
                'Auth',
                'Keluar (logout) dari sistem'
            );
        }

        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'Email tidak terdaftar di sistem.',
        ]);

        $user = User::where('email',$request->email)->first();
        $token = Password::createToken($user);

        return redirect()->route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ])->with('status', 'Email ditemukan! Silakan masukkan password baru Anda.');
    }

    public function showResetPassword(Request $request, string$token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::where('email',$request->email)->first();

        if (! $user || ! Password::tokenExists($user,$request->token)) {
            return back()->withErrors(['email' => 'Token reset password tidak valid atau sudah kedaluwarsa.']);
        }

        $user->password = Hash::make($request->password);$user->save();

        Password::deleteToken($user);

        AuditLog::record(
            'UPDATE',
            'Auth',
            "Mereset password akun {$user->email}"
        );

        return redirect()->route('login')
            ->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru.');
    }
}