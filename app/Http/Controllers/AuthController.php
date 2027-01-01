<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Halaman Register
    public function register()
    {
        return view('auth.register');
    }

    // Proses Register
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:1000',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'password' => $validated['password'],
            'role' => 'customer',
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Pendaftaran berhasil! Silakan login menggunakan akun kamu.');
    }

    // Halaman Login
    public function login()
    {
        return view('auth.login');
    }

    
    // Proses Login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()
                    ->intended(route('admin.dashboard'))
                    ->with('success', 'Berhasil login sebagai Admin.');
            }

            return redirect()
                ->intended(route('home'))
                ->with('success', 'Berhasil login. Selamat datang kembali!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ])
            ->onlyInput('email');
    }


    // Halaman Reset Password
    public function resetPasswordForm()
    {
        return view('auth.reset-password');
    }

    // Proses Reset Password
    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.exists' => 'Email tersebut belum terdaftar.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        $user->password = $validated['password'];
        $user->save();

        return redirect()
            ->route('login')
            ->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru.');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/dashboard')
            ->with('success', 'Kamu berhasil logout.');
    }
}
