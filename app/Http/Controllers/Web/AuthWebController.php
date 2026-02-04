<?php
namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthWebController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username'  => 'required|string',
            'password'  => 'required|string',
            'role_type' => 'required|in:student,instructor,admin',
        ]);

        // Cek apakah input adalah email atau username
        $loginField = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginField => $request->username,
            'password'  => $request->password,
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();

            // Validasi role sesuai pilihan
            if ($request->role_type === 'student' && ! $user->isStudent()) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Akun Anda bukan akun mahasiswa. Silakan pilih role yang sesuai.',
                ])->onlyInput('username');
            }

            if ($request->role_type === 'instructor' && ! $user->isInstructor()) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Akun Anda bukan akun dosen. Silakan pilih role yang sesuai.',
                ])->onlyInput('username');
            }

            if ($request->role_type === 'admin' && ! $user->isAdmin()) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Akun Anda bukan akun admin. Silakan pilih role yang sesuai.',
                ])->onlyInput('username');
            }

            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'username' => 'Email/Username atau password salah.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:pengguna',
            'email'    => 'required|string|email|max:255|unique:pengguna',
            'password' => 'required|string|min:8|confirmed',
            'role_id'  => 'required|in:student,instructor',
        ]);

        $user = Pengguna::create([
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role_id'  => $request->role_id,
        ]);

        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang.');
    }
}
