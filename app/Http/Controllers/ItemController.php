<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $r)
    {
        $q = Item::query();
        if ($r->filled('q')) {
            $s = $r->query('q');
            $q->where(fn ($w) => $w->where('kode', 'like', "%$s%")->orWhere('nama', 'like', "%$s%")->orWhere('kategori', 'like', "%$s%"));
        }
        $items = $q->orderBy('kode')->simplePaginate(15)->withQueryString();
        return view('items.index', compact('items'));
    }

    public function create()
    {
        return view('items.form', ['item' => null, 'kategori' => Item::distinct()->pluck('kategori')]);
    }

    public function store(Request $r)
    {
        $d = $r->validate($this->rules() + ['kode' => 'required|string|max:50|unique:items,kode', 'stok' => 'required|integer|min:0']);
        $item = DB::transaction(function () use ($d, $r) {
            $item = Item::create($d);
            if ($item->stok > 0) {
                StockTransaction::create(['item_id' => $item->id, 'user_id' => $r->user()->id, 'type' => 'IN', 'jumlah' => $item->stok, 'tanggal' => now()->toDateString(), 'keterangan' => 'Stok awal']);
            }
            return $item;
        });
        ActivityLog::record('item', "Menambah barang {$item->kode} ({$item->nama})");
        return redirect()->route('items.index')->with('ok', 'Barang ditambahkan.');
    }

    public function edit(Item $item)
    {
        return view('items.form', ['item' => $item, 'kategori' => Item::distinct()->pluck('kategori')]);
    }

    public function update(Request $r, Item $item)
    {
        $d = $r->validate($this->rules() + ['kode' => ['required', 'string', 'max:50', Rule::unique('items', 'kode')->ignore($item->id)]]);
        $item->update($d);
        ActivityLog::record('item', "Mengubah barang {$item->kode}");
        return redirect()->route('items.index')->with('ok', 'Data barang diperbarui.');
    }

    public function destroy(Item $item)
    {
        try {
            $item->delete();
        } catch (QueryException $e) {
            return back()->with('err', 'Barang tidak bisa dihapus karena sudah punya riwayat transaksi atau permintaan.');
        }
        ActivityLog::record('item', "Menghapus barang {$item->kode} ({$item->nama})");
        return redirect()->route('items.index')->with('ok', 'Barang dihapus.');
    }

    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'satuan' => 'required|string|max:30',
            'minimum_stok' => 'required|integer|min:0',
        ];
    }
}
