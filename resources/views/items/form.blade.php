@extends('layouts.app')
@section('title', $item ? 'Ubah Barang' : 'Tambah Barang')
@section('content')
<div class="head"><h1>{{ $item ? 'Ubah Barang' : 'Tambah Barang' }}</h1></div>
<form class="panel form" method="post" action="{{ $item ? route('items.update',$item) : route('items.store') }}">
  @csrf @if($item) @method('PUT') @endif
  <div class="field"><label for="kode">Kode barang</label><input id="kode" name="kode" value="{{ old('kode',$item->kode ?? '') }}" required>@error('kode')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
  <div class="field"><label for="nama">Nama barang</label><input id="nama" name="nama" value="{{ old('nama',$item->nama ?? '') }}" required>@error('nama')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
  <div class="grid2">
    <div class="field"><label for="kategori">Kategori</label><input id="kategori" name="kategori" list="kat" value="{{ old('kategori',$item->kategori ?? '') }}" required>
      <datalist id="kat">@foreach($kategori as $k)<option value="{{ $k }}">@endforeach</datalist>@error('kategori')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="satuan">Satuan</label><input id="satuan" name="satuan" list="sat" value="{{ old('satuan',$item->satuan ?? '') }}" required>
      <datalist id="sat"><option value="pcs"><option value="unit"><option value="meter"><option value="box"></datalist>@error('satuan')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
  </div>
  <div class="grid2">
    <div class="field">
      <label for="stok">Stok</label>
      @if($item)<input id="stok" value="{{ $item->stok }}" readonly aria-describedby="stok-h"><p id="stok-h" class="hint">Stok berubah lewat transaksi barang masuk dan persetujuan permintaan.</p>
      @else<input id="stok" name="stok" type="number" min="0" value="{{ old('stok',0) }}" required>@error('stok')<p class="err-text" role="alert">{{ $message }}</p>@enderror<p class="hint">Stok awal, dicatat sebagai barang masuk.</p>@endif
    </div>
    <div class="field"><label for="minimum_stok">Minimum stok</label><input id="minimum_stok" name="minimum_stok" type="number" min="0" value="{{ old('minimum_stok',$item->minimum_stok ?? 0) }}" required>@error('minimum_stok')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
  </div>
  <div class="actions"><button class="btn" type="submit" data-loading="Menyimpan...">Simpan barang</button><a class="btn btn-quiet" href="{{ route('items.index') }}">Batal</a></div>
</form>
@endsection
