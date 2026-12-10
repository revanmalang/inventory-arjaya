<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockTransaction;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'users' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'pending_users' => User::where('status', 'pending')->count(),
            'items' => Item::count(),
            'low' => Item::whereColumn('stok', '<=', 'minimum_stok')->count(),
            'pending_req' => ItemRequest::where('status', 'pending')->count(),
        ];
        $byDept = User::selectRaw('department, count(*) as c')->groupBy('department')->pluck('c', 'department');
        $reqStatus = ItemRequest::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->startOfDay());
        $rows = StockTransaction::selectRaw('tanggal, type, SUM(jumlah) as total')
            ->where('tanggal', '>=', $days->first()->toDateString())
            ->groupBy('tanggal', 'type')->get();
        $map = [];
        foreach ($rows as $r) $map[$r->tanggal->toDateString()][$r->type] = (int) $r->total;
        $series = $days->map(fn ($d) => [
            'date' => $d,
            'in' => $map[$d->toDateString()]['IN'] ?? 0,
            'out' => $map[$d->toDateString()]['OUT'] ?? 0,
        ]);
        $max = max(1, $series->max(fn ($s) => max($s['in'], $s['out'])));
        $hasMoves = $series->sum(fn ($s) => $s['in'] + $s['out']) > 0;

        $top = ItemRequest::with('item')->selectRaw('item_id, count(*) as kali, SUM(jumlah) as total')
            ->groupBy('item_id')->orderByDesc('total')->limit(5)->get();
        $lowItems = Item::whereColumn('stok', '<=', 'minimum_stok')->orderBy('stok')->limit(5)->get();
        $logs = ActivityLog::with('user')->latest('id')->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'byDept', 'reqStatus', 'series', 'max', 'hasMoves', 'top', 'lowItems', 'logs'));
    }
}
