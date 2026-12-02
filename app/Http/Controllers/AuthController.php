<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use HandlesUploads;
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRoute());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                return back()->with('error', 'Akun Anda dinonaktifkan. Hubungi admin klinik.');
            }

            return redirect()->intended(route($user->dashboardRoute()))
                ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
        }

        return back()->withInput($request->only('email'))
            ->with('error', 'Email atau kata sandi tidak sesuai.');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRoute());
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', new \App\Rules\IndonesianPhone()],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'city' => $data['city'],
            'address' => $data['address'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'is_active' => true,
        ]);

        AppNotification::send(
            $user->id,
            'Selamat Datang di HALOPAW',
            'Akun Anda berhasil dibuat. Tambahkan data hewan peliharaan Anda untuk mulai memesan layanan.',
            'system',
            '/pelanggan/hewan/tambah'
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard')
            ->with('success', 'Pendaftaran berhasil! Selamat datang di HALOPAW.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah keluar dari akun.');
    }

    public function quickLogin(Request $request, string $role)
    {
        $targetRole = $role === 'superadmin' ? 'super_admin' : $role;
        $user = User::where('role', $targetRole)->where('is_active', true)->first();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Akun demo untuk peran tersebut tidak ditemukan.');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRoute())
            ->with('success', 'Masuk sebagai akun demo: ' . $user->name . ' (' . str_replace('_', ' ', $user->role) . ').');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        Auth::user()->update([
            'password' => Hash::make($request->input('password')),
        ]);

        ActivityLog::record('Ubah Kata Sandi', Auth::user()->name . ' memperbarui kata sandi akun.');

        return back()->with('success', 'Kata sandi Anda berhasil diperbarui.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetToken(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $user = User::where('email', $request->input('email'))->first();
        if (! $user) {
            return back()->withInput()->with('error', 'Email tidak terdaftar dalam sistem HALOPAW.');
        }

        $token = Str::random(40);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

        return back()
            ->with('success', 'Tautan reset kata sandi berhasil dibuat. Klik tautan di bawah untuk mengatur ulang kata sandi.')
            ->with('reset_link', $resetUrl);
    }

    public function showResetForm(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->input('email'))->first();
        if (! $record || ! Hash::check($request->input('token'), $record->token) || now()->subMinutes(60)->gt($record->created_at)) {
            return back()->withInput()->with('error', 'Token reset kata sandi tidak valid atau sudah kedaluwarsa.');
        }

        $user = User::where('email', $request->input('email'))->firstOrFail();
        $user->update(['password' => Hash::make($request->input('password'))]);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        ActivityLog::record('Reset Kata Sandi', $user->name . ' melakukan reset kata sandi.');

        return redirect()->route('login')->with('success', 'Kata sandi berhasil direset. Silakan masuk dengan kata sandi baru.');
    }

    public function editProfile()
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', new \App\Rules\IndonesianPhone()],
            'city' => ['nullable', 'string', 'max:80'],
            'address' => ['nullable', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $this->saveUpload($request->file('avatar'), 'avatars');
        }

        $user->update($data);

        return back()->with('success', 'Profil akun berhasil diperbarui.');
    }
}
