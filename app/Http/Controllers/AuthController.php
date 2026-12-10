<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function show() { return view('auth.login'); }

    public function login(Request $r)
    {
        $c = $r->validate(['username' => 'required|string', 'password' => 'required|string']);
        $user = User::where('username', $c['username'])->first();

        if ($user && Hash::check($c['password'], $user->password)) {
            if ($user->status === 'pending') {
                return back()->withErrors(['username' => 'Akun Anda menunggu persetujuan admin.'])->onlyInput('username');
            }
            if ($user->status !== 'active') {
                return back()->withErrors(['username' => 'Akun Anda dinonaktifkan. Hubungi admin.'])->onlyInput('username');
            }
            Auth::login($user);
            $r->session()->regenerate();
            $user->update(['last_login_at' => now()]);
            ActivityLog::record('login', 'Masuk ke sistem', $user->id);
            return redirect()->intended('/');
        }

        ActivityLog::record('login_gagal', 'Percobaan masuk gagal untuk username ' . mb_substr($c['username'], 0, 50));
        return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
    }

    public function logout(Request $r)
    {
        ActivityLog::record('logout', 'Keluar dari sistem');
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
