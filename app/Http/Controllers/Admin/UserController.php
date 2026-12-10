<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $r)
    {
        $q = User::query();
        if ($r->filled('q')) {
            $s = $r->query('q');
            $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('username', 'like', "%$s%")->orWhere('email', 'like', "%$s%"));
        }
        if (in_array($r->query('department'), ['admin', 'ppic', 'produksi'])) $q->where('department', $r->query('department'));
        if (in_array($r->query('status'), ['active', 'inactive', 'pending'])) $q->where('status', $r->query('status'));
        $users = $q->orderBy('name')->simplePaginate(15)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function create() { return view('admin.users.form', ['user' => null]); }

    public function store(Request $r)
    {
        $d = $this->validated($r);
        $u = User::create($d);
        ActivityLog::record('user', "Menambah pengguna {$u->username} ({$u->departmentLabel()})");
        return redirect()->route('admin.users.index')->with('ok', 'Pengguna ditambahkan.');
    }

    public function edit(User $user) { return view('admin.users.form', compact('user')); }

    public function update(Request $r, User $user)
    {
        $d = $this->validated($r, $user);
        if ($user->id === auth()->id() && ($d['department'] !== 'admin' || $d['status'] !== 'active')) {
            return back()->withInput()->with('err', 'Anda tidak bisa mengubah peran atau status akun Anda sendiri.');
        }
        if (empty($d['password'])) unset($d['password']);
        $user->update($d);
        ActivityLog::record('user', "Mengubah pengguna {$user->username}" . (isset($d['password']) ? ' (password direset)' : ''));
        return redirect()->route('admin.users.index')->with('ok', 'Data pengguna diperbarui.');
    }

    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('err', 'Anda tidak bisa menonaktifkan akun sendiri.');
        }
        $new = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $new]);
        ActivityLog::record('user', ($new === 'active' ? 'Mengaktifkan' : 'Menonaktifkan') . " pengguna {$user->username}");
        return back()->with('ok', $new === 'active' ? 'Pengguna diaktifkan.' : 'Pengguna dinonaktifkan.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('err', 'Anda tidak bisa menghapus akun sendiri.');
        }
        try {
            $user->delete();
        } catch (QueryException $e) {
            return back()->with('err', 'Pengguna tidak bisa dihapus karena sudah punya riwayat transaksi. Nonaktifkan saja.');
        }
        ActivityLog::record('user', "Menghapus pengguna {$user->username}");
        return redirect()->route('admin.users.index')->with('ok', 'Pengguna dihapus.');
    }

    private function validated(Request $r, ?User $user = null): array
    {
        return $r->validate([
            'name' => 'required|string|max:100',
            'username' => ['required', 'alpha_dash', 'min:4', 'max:30', Rule::unique('users', 'username')->ignore($user?->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'department' => 'required|in:admin,ppic,produksi',
            'status' => 'required|in:active,inactive,pending',
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ]);
    }
}
