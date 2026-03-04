<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Redirect berdasarkan role
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif (Auth::user()->role === 'penjual') {
                return redirect()->route('penjual.dashboard');
            } else {
                return redirect()->route('user.dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    /**
     * Tampilkan halaman daftar.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Proses pendaftaran.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'kelas'    => ['required', 'string', 'in:10,11,12'],
            'jurusan'  => ['required', 'string', 'in:Rekayasa Perangkat Lunak,Manjemen Perkantoran,Desain Komunikasi Visual 1,Desain Komunikasi Visual 2,Bisnis Retail,Akutansi'],
            'nomer_hp' => ['nullable', 'string', 'max:15'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'kelas.required'     => 'Kelas wajib dipilih.',
            'kelas.in'           => 'Kelas tidak valid.',
            'jurusan.required'   => 'Jurusan wajib dipilih.',
            'jurusan.in'         => 'Jurusan tidak valid.',
            'nomer_hp.max'       => 'Nomor HP maksimal 15 karakter.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'kelas'    => $request->kelas,
            'jurusan'  => $request->jurusan,
            'nomer_hp' => $request->nomer_hp,
            'role'     => 'user',
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('user.dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang di E-Kanteen.');
    }

    /**
     * Tampilkan halaman daftar admin.
     */
    public function showRegisterAdmin()
    {
        return view('auth.register-admin');
    }

    /**
     * Proses pendaftaran admin.
     */
    public function registerAdmin(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nomer_hp' => ['nullable', 'string', 'max:15'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'nomer_hp.max'       => 'Nomor HP maksimal 15 karakter.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'nomer_hp' => $request->nomer_hp,
            'role'     => 'admin',
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Pendaftaran admin berhasil! Selamat datang di E-Kanteen.');
    }
    /**
     * Dashboard redirect berdasarkan role.
     */
    public function dashboard()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->role === 'penjual') {
            return redirect()->route('penjual.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }

    /**
     * Dashboard untuk user biasa.
     */
    public function userDashboard()
    {
        // Check if user is actually a user, not admin
        if (Auth::user()->role !== 'user') {
            return redirect()->route('dashboard');
        }

        return view('user.dashboard');
    }

    /**
     * Dashboard untuk admin.
     */
    public function adminDashboard()
    {
        // Check if user is actually an admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }

        return view('admin.dashboard');
    }

    /**
     * Tampilkan halaman daftar penjual.
     */
    public function showRegisterPenjual()
    {
        return view('auth.register-penjual');
    }

    /**
     * Proses pendaftaran penjual.
     */
    public function registerPenjual(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nomer_hp' => ['nullable', 'string', 'max:15'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'nomer_hp.max'       => 'Nomor HP maksimal 15 karakter.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'nomer_hp' => $request->nomer_hp,
            'role'     => 'penjual',
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('penjual.dashboard')->with('success', 'Pendaftaran penjual berhasil! Selamat datang di E-Kanteen.');
    }

    /**
     * Dashboard untuk penjual.
     */
    public function penjualDashboard()
    {
        // Check if user is actually a penjual
        if (Auth::user()->role !== 'penjual') {
            return redirect()->route('dashboard');
        }

        return view('penjual.dashboard');
    }
    /**
     * Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
