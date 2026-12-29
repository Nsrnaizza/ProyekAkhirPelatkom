<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /** Form login pelanggan atau admin */
    public function showLogin(Request $request)
    {
        return view('auth.login', ['title' => $request->is('admin/*') ? 'Login Admin' : 'Login Pelanggan']);
    }

    /** Memeriksa email dan password, lalu mengarahkan sesuai role */
    public function login(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'password' => 'required']);
        if (! Auth::attempt($data)) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'booking.index');
    }

    public function showRegister() { return view('auth.register'); }

    /** Mendaftarkan pelanggan baru */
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

    /** Menampilkan halaman profil akun yang sedang login (user atau admin) */
    public function profile(Request $request)
    {
        $user = $request->user();
        $totalBookings = $user->bookings()->count();

        return view('profile', compact('user', 'totalBookings'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
