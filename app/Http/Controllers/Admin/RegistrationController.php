<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index()
    {
        $pending = User::where('status', 'pending')->orderBy('created_at')->get();
        return view('admin.registrations.index', compact('pending'));
    }

    public function approve(Request $r, User $user)
    {
        abort_unless($user->status === 'pending', 404);
        $d = $r->validate(['department' => 'required|in:ppic,produksi']);
        $user->update(['department' => $d['department'], 'status' => 'active']);
        ActivityLog::record('register', "Menyetujui pendaftaran {$user->username} sebagai {$user->departmentLabel()}");
        return back()->with('ok', "Pendaftaran {$user->username} disetujui.");
    }

    public function reject(User $user)
    {
        abort_unless($user->status === 'pending', 404);
        $name = $user->username;
        $user->delete();
        ActivityLog::record('register', "Menolak pendaftaran {$name}");
        return back()->with('ok', "Pendaftaran {$name} ditolak.");
    }
}
