<?php

namespace App\Http\Controllers;

use App\Models\StaffProvinces;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use App\Models\StaffProvince;

class UserController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('pages.login');
    }

    // Menangani proses login
    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
    
        if (Auth::attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();
            $user = Auth::user();
    
            switch ($user->role) {
                case 'HEAD_STAFF':
                    return redirect()->route('headstaff.dashboard')
                        ->with('success', 'Selamat datang, Head Staff!');
                case 'STAFF':
                    return redirect()->route('staff.response', ['id' => $user->id])
                        ->with('success', 'Selamat datang, Staff!');
                case 'GUEST':
                    return redirect()->route('report.monitoring')
                        ->with('success', 'Selamat datang, Guest!');
                default:
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    return redirect()->route('login')->withErrors(['role' => 'Role tidak valid!']);
            }
        }
    
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }
    

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('pages.register');
    }

    // Menangani proses pendaftaran
    public function registerAuth(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Buat pengguna baru
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'GUEST', 
        ]);

        // Login otomatis setelah registrasi
        Auth::login($user);

        return redirect()->route('report.article')->with('success', 'Akun berhasil dibuat! Anda telah login.');
    }

    // Menangani proses logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('landing-page')->with('success', 'Berhasil logout!');
    }
}