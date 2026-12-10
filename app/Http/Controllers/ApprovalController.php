<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function index(Request $r)
    {
        $status = in_array($r->query('status'), ['pending', 'approved', 'rejected']) ? $r->query('status') : null;
        $q = ItemRequest::with(['item', 'user'])->latest('id');
        if ($status) $q->where('status', $status);
        $requests = $q->simplePaginate(15)->withQueryString();
        return view('approvals.index', compact('requests', 'status'));
    }

    public function show(ItemRequest $itemRequest)
    {
        $itemRequest->load(['item', 'user', 'decider']);
        return view('approvals.show', ['req' => $itemRequest]);
    }

    public function approve(Request $r, ItemRequest $itemRequest)
    {
        $err = null;
        DB::transaction(function () use ($itemRequest, $r, &$err) {
            $req = ItemRequest::with('user')->lockForUpdate()->find($itemRequest->id);
            if ($req->status !== 'pending') { $err = 'Permintaan ini sudah diproses.'; return; }
            $item = Item::lockForUpdate()->find($req->item_id);
            if ($item->stok < $req->jumlah) { $err = "Stok tidak cukup. Tersedia {$item->stok} {$item->satuan}."; return; }
            $item->decrement('stok', $req->jumlah);
            $req->update(['status' => 'approved', 'decided_by' => $r->user()->id, 'decided_at' => now()]);
            StockTransaction::create([
                'item_id' => $item->id, 'user_id' => $r->user()->id, 'request_id' => $req->id,
                'type' => 'OUT', 'jumlah' => $req->jumlah, 'tanggal' => now()->toDateString(),
                'keterangan' => "Permintaan #{$req->id} dari {$req->user->name}: {$req->keterangan}",
            ]);
        });
        if (!$err) ActivityLog::record('approval', "Menyetujui permintaan #{$itemRequest->id}");
        return $err
            ? back()->with('err', $err)
            : redirect()->route('approvals.index')->with('ok', 'Permintaan disetujui. Stok berkurang dan tercatat sebagai barang keluar.');
    }

    public function reject(Request $r, ItemRequest $itemRequest)
    {
        $d = $r->validate(['catatan' => 'nullable|string|max:255']);
        if ($itemRequest->status !== 'pending') {
            return back()->with('err', 'Permintaan ini sudah diproses.');
        }
        $itemRequest->update(['status' => 'rejected', 'decided_by' => $r->user()->id, 'decided_at' => now(), 'catatan' => $d['catatan'] ?? null]);
        ActivityLog::record('approval', "Menolak permintaan #{$itemRequest->id}");
        return redirect()->route('approvals.index')->with('ok', 'Permintaan ditolak. Stok tidak berubah.');
    }
}
