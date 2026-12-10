<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function show() { return view('auth.register'); }

    public function store(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|alpha_dash|min:4|max:30|unique:users,username',
            'email' => 'required|email|max:255|unique:users,email',
            'department' => 'required|in:ppic,produksi',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $u = User::create($d + ['status' => 'pending']);
        ActivityLog::record('register', "Pendaftaran akun baru {$u->username} (minta peran {$u->departmentLabel()})", $u->id);
        return redirect()->route('login')->with('ok', 'Pendaftaran terkirim. Akun aktif setelah disetujui admin.');
    }
}
