<?php
namespace App\Http\Controllers;

use App\Models\ItemRequest;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        [$jenis, $q, $head, $map] = $this->build($r);
        $paginator = $q->simplePaginate(20)->withQueryString();
        $rows = collect($paginator->items())->map($map);
        return view('reports.index', compact('jenis', 'head', 'rows', 'paginator'));
    }

    public function export(Request $r)
    {
        [$jenis, $q, $head, $map] = $this->build($r);
        $rows = $q->get()->map($map)->all();
        $ss = new Spreadsheet();
        $sh = $ss->getActiveSheet();
        $sh->setTitle('Laporan');
        $sh->fromArray($head, null, 'A1');
        if ($rows) $sh->fromArray($rows, null, 'A2');
        $last = chr(64 + count($head));
        $sh->getStyle("A1:{$last}1")->getFont()->setBold(true);
        foreach (range('A', $last) as $col) $sh->getColumnDimension($col)->setAutoSize(true);
        $name = 'laporan-' . $jenis . '-' . now()->format('Ymd-His') . '.xlsx';
        return response()->streamDownload(fn () => (new Xlsx($ss))->save('php://output'), $name, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function build(Request $r): array
    {
        $r->validate(['dari' => 'nullable|date', 'sampai' => 'nullable|date']);
        $jenis = in_array($r->query('jenis'), ['in', 'out', 'permintaan']) ? $r->query('jenis') : 'in';

        if ($jenis === 'permintaan') {
            $q = ItemRequest::with(['item', 'user']);
            $head = ['Tanggal', 'Kode', 'Nama Barang', 'Jumlah', 'Satuan', 'Pemohon', 'Keterangan', 'Status'];
            $map = fn ($x) => [$x->tanggal->format('d/m/Y'), $x->item->kode, $x->item->nama, $x->jumlah, $x->item->satuan, $x->user->name, $x->keterangan ?: '-', $x->statusLabel()];
        } else {
            $q = StockTransaction::with(['item', 'user'])->where('type', strtoupper($jenis));
            $head = ['Tanggal', 'Kode', 'Nama Barang', 'Jumlah', 'Satuan', 'Pengguna', 'Keterangan'];
            $map = fn ($x) => [$x->tanggal->format('d/m/Y'), $x->item->kode, $x->item->nama, $x->jumlah, $x->item->satuan, $x->user->name, $x->keterangan ?: '-'];
        }
        if ($r->filled('dari')) $q->whereDate('tanggal', '>=', $r->query('dari'));
        if ($r->filled('sampai')) $q->whereDate('tanggal', '<=', $r->query('sampai'));
        if ($r->filled('q')) {
            $s = $r->query('q');
            $q->whereHas('item', fn ($i) => $i->where(fn ($w) => $w->where('nama', 'like', "%$s%")->orWhere('kode', 'like', "%$s%")));
        }
        $q->orderByDesc('tanggal')->orderByDesc('id');
        return [$jenis, $q, $head, $map];
    }
}
