@extends('layouts.app')
@section('title','Data Barang')
@section('content')
<div class="head">
  <h1>Data Barang</h1>
  @if(auth()->user()->isPpic())<a class="btn" href="{{ route('items.create') }}">Tambah barang</a>@endif
</div>
<form class="filter" method="get" role="search">
  <div class="field"><label for="q">Cari kode, nama, atau kategori</label><input id="q" name="q" value="{{ request('q') }}"></div>
  <button class="btn btn-quiet" type="submit" data-loading="Mencari...">Cari</button>
</form>
@if($items->isEmpty())
  <div class="empty">{{ request('q') ? 'Tidak ada barang yang cocok dengan pencarian.' : 'Belum ada data barang.' }}</div>
@else
<div class="table-wrap"><table>
  <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th class="num">Stok</th><th class="num">Minimum</th><th>Status</th>@if(auth()->user()->isPpic())<th>Aksi</th>@endif</tr></thead>
  <tbody>
  @foreach($items as $i)
    <tr>
      <td>{{ $i->kode }}</td><td>{{ $i->nama }}</td><td>{{ $i->kategori }}</td><td>{{ $i->satuan }}</td>
      <td class="num">{{ $i->stok }}</td><td class="num">{{ $i->minimum_stok }}</td>
      <td>@if($i->isLow())<span class="tag low">Stok menipis</span>@else Aman @endif</td>
      @if(auth()->user()->isPpic())
      <td><div class="actions">
        <a class="btn btn-quiet" href="{{ route('items.edit',$i) }}">Ubah</a>
        <form method="post" action="{{ route('items.destroy',$i) }}" data-confirm="Hapus barang {{ $i->nama }}?">@csrf @method('DELETE')<button class="btn btn-bad" type="submit" data-loading="Menghapus...">Hapus</button></form>
      </div></td>
      @endif
    </tr>
  @endforeach
  </tbody>
</table></div>
@include('partials.pager',['p'=>$items])
@endif
@endsection
