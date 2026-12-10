<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $r)
    {
        $items = Item::orderBy('nama')->get();
        $recent = $r->user()->isPpic()
            ? StockTransaction::with(['item', 'user'])->where('type', 'IN')->latest()->limit(10)->get()
            : ItemRequest::with('item')->where('user_id', $r->user()->id)->latest()->limit(10)->get();
        return view('transactions.index', compact('items', 'recent'));
    }

    public function storeIn(Request $r)
    {
        $d = $r->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string|max:500',
        ]);
        DB::transaction(function () use ($d, $r) {
            $item = Item::lockForUpdate()->find($d['item_id']);
            $item->increment('stok', $d['jumlah']);
            StockTransaction::create($d + ['user_id' => $r->user()->id, 'type' => 'IN']);
        });
        ActivityLog::record('stok', "Barang masuk: barang #{$d['item_id']} sebanyak {$d['jumlah']}");
        return redirect()->route('transactions.index')->with('ok', 'Barang masuk tersimpan. Stok sudah bertambah.');
    }

    public function storeRequest(Request $r)
    {
        $d = $r->validate([
            'item_id' => 'required|exists:items,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'required|string|max:500',
        ]);
        $req = ItemRequest::create($d + ['user_id' => $r->user()->id, 'tanggal' => now()->toDateString(), 'status' => 'pending']);
        ActivityLog::record('permintaan', "Mengajukan permintaan #{$req->id}: barang #{$d['item_id']} sebanyak {$d['jumlah']}");
        return redirect()->route('transactions.index')->with('ok', 'Permintaan terkirim ke PPIC. Stok belum berkurang sebelum disetujui.');
    }
}
