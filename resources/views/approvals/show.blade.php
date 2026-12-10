@extends('layouts.app')
@section('title','Detail Permintaan')
@section('content')
<div class="head"><h1>Detail Permintaan #{{ $req->id }}</h1><a class="btn btn-quiet" href="{{ route('approvals.index') }}">Kembali ke daftar</a></div>
<section class="panel" aria-label="Detail">
  <dl class="detail">
    <dt>Status</dt><dd><span class="tag {{ $req->status }}">{{ $req->statusLabel() }}</span></dd>
    <dt>Pemohon</dt><dd>{{ $req->user->name }}</dd>
    <dt>Tanggal</dt><dd>{{ $req->tanggal->format('d/m/Y') }}</dd>
    <dt>Nama barang</dt><dd>{{ $req->item->kode }} | {{ $req->item->nama }}</dd>
    <dt>Jumlah diminta</dt><dd>{{ $req->jumlah }} {{ $req->item->satuan }}</dd>
    <dt>Stok tersedia</dt><dd>{{ $req->item->stok }} {{ $req->item->satuan }}</dd>
    <dt>Keterangan</dt><dd>{{ $req->keterangan }}</dd>
    @if($req->status!=='pending')
    <dt>Diproses oleh</dt><dd>{{ $req->decider->name ?? '-' }} ({{ optional($req->decided_at)->format('d/m/Y H:i') }})</dd>
    @if($req->catatan)<dt>Catatan</dt><dd>{{ $req->catatan }}</dd>@endif
    @endif
  </dl>
</section>
@if($req->status==='pending')
<div class="grid2">
  <section class="panel" aria-labelledby="a1"><h2 id="a1">Setujui</h2>
    <p class="hint" style="margin-bottom:16px">Stok berkurang {{ $req->jumlah }} {{ $req->item->satuan }} dan tercatat sebagai barang keluar (OUT).</p>
    <form method="post" action="{{ route('approvals.approve',$req) }}">@csrf<button class="btn" type="submit" data-loading="Menyetujui...">Approve permintaan</button></form>
  </section>
  <section class="panel" aria-labelledby="a2"><h2 id="a2">Tolak</h2>
    <form method="post" action="{{ route('approvals.reject',$req) }}">@csrf
      <div class="field"><label for="catatan">Alasan penolakan (opsional)</label><input id="catatan" name="catatan" maxlength="255">@error('catatan')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
      <button class="btn btn-bad" type="submit" data-loading="Menolak...">Reject permintaan</button></form>
  </section>
</div>
@endif
@endsection
