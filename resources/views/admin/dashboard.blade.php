@extends('layouts.app')
@section('title','Dashboard Admin')
@section('content')
<div class="head"><h1>Dashboard Admin</h1></div>
<section class="stats six" aria-label="Ringkasan sistem">
  <div class="stat"><b>{{ $stats['users'] }}</b><span>Total pengguna ({{ $stats['active'] }} aktif)</span></div>
  <div class="stat {{ $stats['pending_users'] ? 'focus' : '' }}"><b>{{ $stats['pending_users'] }}</b><span>Pendaftaran menunggu</span></div>
  <div class="stat"><b>{{ $stats['pending_req'] }}</b><span>Permintaan barang pending</span></div>
  <div class="stat"><b>{{ $stats['items'] }}</b><span>Jenis barang</span></div>
  <div class="stat {{ $stats['low'] ? 'focus' : '' }}"><b>{{ $stats['low'] }}</b><span>Barang stok menipis</span></div>
  <div class="stat"><b>{{ $reqStatus['approved'] ?? 0 }} / {{ $reqStatus['rejected'] ?? 0 }}</b><span>Permintaan disetujui / ditolak</span></div>
</section>

<div class="split">
  <section class="panel" aria-labelledby="c1">
    <h2 id="c1">Pergerakan stok 14 hari terakhir</h2>
    @if(!$hasMoves)
      <div class="empty">Belum ada pergerakan stok pada 14 hari terakhir.</div>
    @else
    <p class="legend"><span><i class="in"></i>Masuk (IN)</span><span><i class="out"></i>Keluar (OUT)</span></p>
    <div class="chart" role="img" aria-label="Grafik batang jumlah barang masuk dan keluar per hari, 14 hari terakhir. Rincian ada pada tabel di bawahnya.">
      @foreach($series as $s)
      <div class="day" title="{{ $s['date']->format('d/m/Y') }}: masuk {{ $s['in'] }}, keluar {{ $s['out'] }}">
        <span class="bar in" style="height:{{ round($s['in']/$max*100) }}%"></span>
        <span class="bar out" style="height:{{ round($s['out']/$max*100) }}%"></span>
      </div>
      @endforeach
    </div>
    <div class="chart-x" aria-hidden="true">@foreach($series as $s)<span>{{ $s['date']->format('d') }}</span>@endforeach</div>
    <details class="more"><summary>Lihat rincian dalam tabel</summary>
      <div class="table-wrap"><table>
        <thead><tr><th>Tanggal</th><th class="num">Masuk</th><th class="num">Keluar</th></tr></thead>
        <tbody>@foreach($series as $s)<tr><td>{{ $s['date']->format('d/m/Y') }}</td><td class="num">{{ $s['in'] }}</td><td class="num">{{ $s['out'] }}</td></tr>@endforeach</tbody>
      </table></div>
    </details>
    @endif
  </section>

  <section class="panel" aria-labelledby="c2">
    <h2 id="c2">Pengguna per departemen</h2>
    <div class="table-wrap"><table>
      <thead><tr><th>Departemen</th><th class="num">Jumlah</th></tr></thead>
      <tbody>
        <tr><td>Admin</td><td class="num">{{ $byDept['admin'] ?? 0 }}</td></tr>
        <tr><td>PPIC</td><td class="num">{{ $byDept['ppic'] ?? 0 }}</td></tr>
        <tr><td>Produksi</td><td class="num">{{ $byDept['produksi'] ?? 0 }}</td></tr>
      </tbody>
    </table></div>
    <p style="margin-top:16px"><a class="btn btn-quiet" href="{{ route('admin.users.index') }}">Kelola pengguna</a></p>
  </section>
</div>

<div class="split" style="grid-template-columns:1fr 1fr">
  <section aria-labelledby="c3">
    <h2 id="c3">Barang paling banyak diminta</h2>
    @if($top->isEmpty())<div class="empty">Belum ada permintaan barang.</div>@else
    <div class="table-wrap"><table>
      <thead><tr><th>Barang</th><th class="num">Diminta (kali)</th><th class="num">Total jumlah</th></tr></thead>
      <tbody>@foreach($top as $t)<tr><td>{{ $t->item->nama }}</td><td class="num">{{ $t->kali }}</td><td class="num">{{ $t->total }} {{ $t->item->satuan }}</td></tr>@endforeach</tbody>
    </table></div>@endif
  </section>
  <section aria-labelledby="c4">
    <h2 id="c4">Stok menipis</h2>
    @if($lowItems->isEmpty())<div class="empty">Semua stok di atas batas minimum.</div>@else
    <div class="table-wrap"><table>
      <thead><tr><th>Barang</th><th class="num">Stok</th><th class="num">Minimum</th></tr></thead>
      <tbody>@foreach($lowItems as $i)<tr><td>{{ $i->kode }} | {{ $i->nama }}</td><td class="num">{{ $i->stok }} {{ $i->satuan }}</td><td class="num">{{ $i->minimum_stok }}</td></tr>@endforeach</tbody>
    </table></div>@endif
  </section>
</div>

<section aria-labelledby="c5">
  <div class="head" style="margin:20px 0 12px"><h2 id="c5" style="margin:0">Aktivitas terakhir</h2><a class="btn btn-quiet" href="{{ route('admin.logs.index') }}">Buka log lengkap</a></div>
  @if($logs->isEmpty())<div class="empty">Belum ada aktivitas tercatat.</div>@else
  <div class="table-wrap"><table>
    <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aktivitas</th></tr></thead>
    <tbody>@foreach($logs as $l)<tr><td>{{ $l->created_at->format('d/m/Y H:i') }}</td><td>{{ $l->user->name ?? 'Tidak dikenal' }}</td><td>{{ $l->description }}</td></tr>@endforeach</tbody>
  </table></div>@endif
</section>
@endsection
