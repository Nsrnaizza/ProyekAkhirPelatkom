<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AuthController
 * Mengatur autentikasi pengguna: login (pelanggan & admin),
 * registrasi pelanggan baru, halaman profil, dan logout.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login untuk pelanggan (/login) atau admin (/admin/login).
     */
    public function showLogin(Request $request)
    {
        $title = $request->is('admin/*') ? 'Login Admin' : 'Login Pelanggan';

        return view('auth.login', compact('title'));
    }

    /**
     * Memvalidasi kredensial email & password, lalu mengarahkan sesuai peran user.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Gagal login -> kembali ke form dengan pesan error pada field email
        if (! Auth::attempt($data)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->onlyInput('email');
        }

        // Regenerasi ID session untuk mencegah session fixation
        $request->session()->regenerate();

        return redirect()->route(
            Auth::user()->isAdmin() ? 'admin.dashboard' : 'booking.index'
        );
    }

    /**
     * Menampilkan halaman form pendaftaran akun pelanggan baru.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Memvalidasi data pendaftaran, membuat akun pelanggan baru, lalu langsung login.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        Auth::login(User::create($data));
        $request->session()->regenerate();

        return redirect()->route('booking.create');
    }

    /**
     * Menampilkan halaman profil akun yang sedang login (pelanggan atau admin).
     */
    public function profile(Request $request)
    {
        $user = $request->user();
        $totalBookings = $user->bookings()->count();

        return view('profile', compact('user', 'totalBookings'));
    }

    /**
     * Mengakhiri sesi login pengguna dan mengarahkan kembali ke halaman beranda.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
