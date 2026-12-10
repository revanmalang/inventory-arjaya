@extends('layouts.app')
@section('title','Log Aktivitas')
@section('content')
<div class="head"><h1>Log Aktivitas</h1></div>
<form class="filter" method="get" role="search">
  <div class="field"><label for="q">Pengguna atau keterangan</label><input id="q" name="q" value="{{ request('q') }}"></div>
  <div class="field"><label for="action">Jenis</label>
    <select id="action" name="action"><option value="">Semua</option>
      @foreach($actions as $a)<option value="{{ $a }}" @selected(request('action')===$a)>{{ str_replace('_',' ',$a) }}</option>@endforeach</select></div>
  <div class="field"><label for="dari">Dari tanggal</label><input id="dari" name="dari" type="date" value="{{ request('dari') }}"></div>
  <div class="field"><label for="sampai">Sampai tanggal</label><input id="sampai" name="sampai" type="date" value="{{ request('sampai') }}"></div>
  <button class="btn btn-quiet" type="submit" data-loading="Memfilter...">Terapkan filter</button>
</form>
@error('dari')<p class="err-text" role="alert">{{ $message }}</p>@enderror
@error('sampai')<p class="err-text" role="alert">{{ $message }}</p>@enderror
@if($logs->isEmpty())
  <div class="empty">Tidak ada log untuk filter ini.</div>
@else
<div class="table-wrap"><table>
  <thead><tr><th>Waktu</th><th>Pengguna</th><th>Jenis</th><th>Keterangan</th><th>IP</th></tr></thead>
  <tbody>
  @foreach($logs as $l)
    <tr><td>{{ $l->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $l->user ? $l->user->name.' ('.$l->user->username.')' : 'Tidak dikenal' }}</td><td><span class="tag {{ $l->action==='login_gagal' ? 'rejected' : '' }}">{{ str_replace('_',' ',$l->action) }}</span></td><td>{{ $l->description }}</td><td>{{ $l->ip ?: '-' }}</td></tr>
  @endforeach
  </tbody>
</table></div>
@include('partials.pager',['p'=>$logs])
@endif
@endsection
