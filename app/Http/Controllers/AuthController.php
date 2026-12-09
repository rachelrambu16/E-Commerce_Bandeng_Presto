<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function formLogin()
    {
        return view('auth.login');
    }

    public function formRegister()
    {
        return view('auth.register');
    }

    public function formForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $request->validate([
            'email' => ['required', 'email:rfc', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.regex' => 'Domain email harus memiliki akhiran seperti .com atau .id.',
        ]);

        $user = User::where('email', $request->input('email'))->first();
        if ($user && $user->role !== 'pelanggan') {
            return back()->withInput()->with('error', 'Reset melalui halaman umum hanya tersedia untuk akun pelanggan. Akun admin dan karyawan harus menghubungi administrator.');
        }

        $status = Password::sendResetLink($request->only('email'));

        $message = match ($status) {
            Password::RESET_LINK_SENT => 'Email reset password sudah disimulasikan dan tersedia di inbox simulasi di bawah.',
            Password::RESET_THROTTLED => 'Tautan reset baru saja diminta. Tunggu sekitar 60 detik sebelum meminta tautan baru.',
            Password::INVALID_USER => 'Email ini belum terdaftar pada akun pelanggan. Gunakan email akun pelanggan yang tepat.',
            default => 'Permintaan reset tidak dapat diproses. Periksa email lalu coba lagi.',
        };

        return back()->withInput()->with($status === Password::RESET_LINK_SENT ? 'status' : 'error', $message);
    }

    public function formResetPassword(string $token)
    {
        $email = Str::lower(trim((string) request('email')));
        $user = $email ? User::where('email', $email)->first() : null;

        if ($user && $user->role !== 'pelanggan') {
            return redirect()->route('password.request')->with('error', 'Reset melalui halaman umum hanya tersedia untuk akun pelanggan. Akun admin dan karyawan harus menghubungi administrator.');
        }

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $credentials = $request->validate([
            'token' => 'required',
            'email' => ['required', 'email:rfc', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/'],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.regex' => 'Domain email harus memiliki akhiran seperti .com atau .id.',
        ]);

        $user = User::where('email', $credentials['email'])->first();
        if (!$user || $user->role !== 'pelanggan') {
            return back()->withErrors([
                'email' => 'Reset password di halaman umum hanya tersedia untuk akun pelanggan.',
            ])->withInput($request->only('email'));
        }

        $status = Password::reset($credentials, function (User $user, string $password) {
            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
            ])->save();
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Password berhasil diubah. Silakan masuk dengan password baru.')
            : back()->withErrors(['email' => 'Tautan reset tidak valid atau sudah kedaluwarsa.']);
    }

    public function ProcessRegister(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        // Validasi input dari pengguna
        $validatedData = $request->validate([
            "name" => "required|string|max:255",
            "email" => ["required", "email:rfc", "regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/", "unique:users,email"],
            "password" => "required|min:8|confirmed",
            "phone_number" => ['required', 'string', 'max:16', 'regex:/^(?:\\+?62|0)8[1-9][0-9]{6,11}$/'],
        ], [
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.regex' => 'Domain email harus memiliki akhiran seperti .com atau .id.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        // Membuat user baru di database
        $user = User::create([
            "name" => $validatedData["name"],
            "email" => $validatedData["email"],
            "password" => Hash::make($validatedData["password"]),
            "phone_number" => $validatedData["phone_number"],
            "role" => "pelanggan",
            "status_akun" => "aktif"
        ]);

        // Login otomatis setelah registrasi berhasil
        Auth::login($user);

        return redirect("/katalog")
            ->with("success", "Registrasi berhasil!");
    }

    /**
     * Memproses upaya login pengguna.
     */
    public function ProcessLogin(Request $request)
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        // Validasi format email dan password
        $credentials = $request->validate([
            "email" => ["required", "email:rfc", "regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/"],
            "password" => "required"
        ], [
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.regex' => 'Domain email harus memiliki akhiran seperti .com atau .id.',
        ]);

        // Mencari pengguna berdasarkan email
        $user = User::where('email', $credentials['email'])->first();

        // Memeriksa status akun pelanggan sebelum login
        if (
            $user &&
            $user->role === 'pelanggan' &&
            $user->status_akun !== 'aktif'
        ) {
            return back()
                ->withErrors([
                    'email' => 'Akun Anda sedang diblokir. Silakan hubungi admin.'
                ])
                ->onlyInput('email');
        }

        // Mencoba mencocokkan email dan password
        if (Auth::attempt($credentials)) {

            // Mencegah Session Fixation
            $request->session()->regenerate();

            $userRole = Auth::user()->role;

            // Pengalihan halaman berdasarkan role pengguna
            if ($userRole === 'admin' || $userRole === 'karyawan') {
                return redirect()->route('admin.dashboard');
            } else {
                return redirect('/katalog');
            }
        }

        // Kembali ke halaman login jika kredensial salah
        return back()->withErrors([
            'email' => 'Akses Ditolak! Email atau password tidak cocok dengan sistem kami.'
        ])->onlyInput('email');
    }

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function profilPelanggan()
    {
        $pelanggan = Auth::user();

        return view('auth.profilpelanggan', compact('pelanggan'));
    }

    public function updateProfilPelanggan(Request $request)
    {
        $pelanggan = Auth::user();

        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email:rfc', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/', 'unique:users,email,' . $pelanggan->id],
            'password' => 'nullable|string|min:8',
            'alamat' => 'nullable|string|max:1000',
            'phone_number' => ['nullable', 'string', 'max:16', 'regex:/^(?:\\+?62|0)8[1-9][0-9]{6,11}$/'],
        ], [
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.regex' => 'Domain email harus memiliki akhiran seperti .com atau .id.',
            'email.unique' => 'Email sudah digunakan akun lain.',
        ]);

        $pelanggan->name = $validatedData['name'];
        $pelanggan->email = $validatedData['email'];
        $pelanggan->alamat = $validatedData['alamat'] ?? null;
        $pelanggan->phone_number = $validatedData['phone_number'] ?? null;

        // Password hanya diubah jika diisi
        if (!empty($validatedData['password'])) {
            $pelanggan->password = Hash::make($validatedData['password']);
        }

        $pelanggan->save();

        return redirect()
            ->route('pelanggan.profil')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
