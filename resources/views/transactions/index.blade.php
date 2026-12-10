@extends('layouts.app')
@section('title','Transaksi Barang')
@section('content')
@php($ppic = auth()->user()->isPpic())
<div class="head"><h1>Transaksi Barang</h1></div>
@if($items->isEmpty())
  <div class="empty">Belum ada data barang.@if($ppic) <a href="{{ route('items.create') }}">Tambah barang</a> dulu sebelum mencatat transaksi.@endif</div>
@else
<section class="panel form" aria-labelledby="ft">
  <h2 id="ft">{{ $ppic ? 'Barang masuk (IN)' : 'Permintaan barang (REQUEST)' }}</h2>
  <form method="post" action="{{ $ppic ? route('transactions.in') : route('transactions.request') }}">
    @csrf
    <div class="field"><label for="item_id">Barang</label>
      <select id="item_id" name="item_id" required><option value="">Pilih barang</option>
      @foreach($items as $i)<option value="{{ $i->id }}" @selected(old('item_id')==$i->id)>{{ $i->kode }} | {{ $i->nama }} (stok {{ $i->stok }} {{ $i->satuan }})</option>@endforeach</select>
      @error('item_id')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="grid2">
      <div class="field"><label for="jumlah">Jumlah</label><input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah') }}" required>@error('jumlah')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
      @if($ppic)<div class="field"><label for="tanggal">Tanggal penerimaan</label><input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal',now()->toDateString()) }}" required>@error('tanggal')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>@endif
    </div>
    <div class="field"><label for="keterangan">{{ $ppic ? 'Keterangan penerimaan' : 'Keterangan atau tujuan penggunaan' }}</label><textarea id="keterangan" name="keterangan" @if(!$ppic) required @endif>{{ old('keterangan') }}</textarea>@error('keterangan')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    @unless($ppic)<p class="hint" style="margin-bottom:16px">Stok belum berkurang selama permintaan belum disetujui PPIC.</p>@endunless
    <button class="btn" type="submit" data-loading="Menyimpan...">{{ $ppic ? 'Simpan barang masuk' : 'Kirim permintaan ke PPIC' }}</button>
  </form>
</section>
@endif

<h2>{{ $ppic ? 'Barang masuk terbaru' : 'Permintaan saya' }}</h2>
@if($recent->isEmpty())
  <div class="empty">{{ $ppic ? 'Belum ada barang masuk.' : 'Belum ada permintaan.' }}</div>
@else
<div class="table-wrap"><table>
  @if($ppic)
  <thead><tr><th>Tanggal</th><th>Barang</th><th class="num">Jumlah</th><th>Pengguna</th><th>Keterangan</th></tr></thead>
  <tbody>@foreach($recent as $t)<tr><td>{{ $t->tanggal->format('d/m/Y') }}</td><td>{{ $t->item->nama }}</td><td class="num">{{ $t->jumlah }} {{ $t->item->satuan }}</td><td>{{ $t->user->name }}</td><td>{{ $t->keterangan ?: '-' }}</td></tr>@endforeach</tbody>
  @else
  <thead><tr><th>Tanggal</th><th>Barang</th><th class="num">Jumlah</th><th>Keterangan</th><th>Status</th></tr></thead>
  <tbody>@foreach($recent as $t)<tr><td>{{ $t->tanggal->format('d/m/Y') }}</td><td>{{ $t->item->nama }}</td><td class="num">{{ $t->jumlah }} {{ $t->item->satuan }}</td><td>{{ $t->keterangan }}@if($t->catatan)<br><small>Catatan PPIC: {{ $t->catatan }}</small>@endif</td><td><span class="tag {{ $t->status }}">{{ $t->statusLabel() }}</span></td></tr>@endforeach</tbody>
  @endif
</table></div>
@endif
@endsection
