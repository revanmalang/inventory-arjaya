<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function __invoke(Request $r)
    {
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $q = ActivityLog::with('user')->latest('id');
        if ($r->filled('action')) $q->where('action', $r->query('action'));
        if ($r->filled('dari')) $q->whereDate('created_at', '>=', $r->query('dari'));
        if ($r->filled('sampai')) $q->whereDate('created_at', '<=', $r->query('sampai'));
        if ($r->filled('q')) {
            $s = $r->query('q');
            $q->where(fn ($w) => $w->where('description', 'like', "%$s%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$s%")->orWhere('username', 'like', "%$s%")));
        }
        $logs = $q->simplePaginate(25)->withQueryString();
        $actions = ActivityLog::distinct()->orderBy('action')->pluck('action');
        return view('admin.logs.index', compact('logs', 'actions'));
    }
}
