<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //memvalidassi email dan pw khusus admin
    public function showAdminLogin()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt([...$credentials, 'role' => 'admin'])) {
            $request->session()->regenerate();

            return redirect()->route('admin.portal');
        }

        return back()->withErrors([
            'email' => 'Email, password, atau akses admin tidak valid.',
        ])->onlyInput('email');
    }

    public function showAdminRegister()
    {
        return view('auth.admin-register');
    }

    public function adminRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'admin',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.portal')->with('success', 'Akun admin berhasil dibuat.');
    }

    //siswa/pelanggan
    public function showUserLogin()
    {
        return redirect()->to(route('landing').'#akses');
    }
     //mengecek login
    public function userLogin(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Login hanya menggunakan Email atau NIS
        $loginInput = trim($request->input('email'));
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'nis';

        if (Auth::attempt([$field => $loginInput, 'password' => $request->password], $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Arahkan sesuai role
            if (Auth::user()->role === 'admin') {
                return redirect()->intended(route('admin.portal'));
            }

            // Tidak ada akses login khusus kasir; masuk ke sistem kasir melalui akun Admin
            if (Auth::user()->role === 'kasir') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors(['user_login' => 'Akses kasir hanya melalui akun Admin.'])->withInput();
            }

            if (Auth::user()->role === 'guru') {
                return redirect()->intended(route('guru.dashboard'));
            }

            return redirect()->intended(route('siswa.dashboard'));
        }

        return back()->withErrors(['user_login' => 'Email / NIS atau password tidak valid.'])->withInput();
    }
    
    //register siswa/pelanggan
    public function userRegister(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nis' => ['required', 'string', 'max:50', 'unique:users,nis'],
            'kelas' => ['nullable', 'string', 'max:100'],
            'no_whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);
        $user = User::create([...$validated, 'role' => 'pelanggan']);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('siswa.dashboard')->with('success', 'Akun user berhasil dibuat.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    public function userLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }
}
