<?php
namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockTransaction;

class DashboardController extends Controller
{
    public function __invoke()
    {
        if (auth()->user()->isAdmin()) return redirect()->route('admin.dashboard');

        $stats = [
            'jenis' => Item::count(),
            'in' => StockTransaction::where('type', 'IN')->count(),
            'out' => StockTransaction::where('type', 'OUT')->count(),
            'pending' => ItemRequest::where('status', 'pending')->count(),
        ];

        $trx = StockTransaction::with(['item', 'user'])->latest()->limit(10)->get()->map(fn ($t) => [
            'time' => $t->created_at,
            'jenis' => $t->type === 'IN' ? 'Barang masuk' : 'Barang keluar',
            'kelas' => strtolower($t->type),
            'item' => $t->item->nama,
            'jumlah' => $t->jumlah . ' ' . $t->item->satuan,
            'user' => $t->user->name,
        ]);
        $req = ItemRequest::with(['item', 'user'])->latest()->limit(10)->get()->map(fn ($q) => [
            'time' => $q->created_at,
            'jenis' => 'Permintaan (' . $q->statusLabel() . ')',
            'kelas' => 'req',
            'item' => $q->item->nama,
            'jumlah' => $q->jumlah . ' ' . $q->item->satuan,
            'user' => $q->user->name,
        ]);
        $activities = $trx->concat($req)->sortByDesc('time')->take(10)->values();

        return view('dashboard', compact('stats', 'activities'));
    }
}
