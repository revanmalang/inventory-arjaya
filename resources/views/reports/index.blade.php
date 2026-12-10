@extends('layouts.app')
@section('title','Laporan & Riwayat')
@section('content')
@php($qs = request()->except(['page','jenis']))
<div class="head">
  <h1>Laporan &amp; Riwayat</h1>
  <a class="btn" href="{{ route('reports.export', array_merge(request()->except('page'), ['jenis'=>$jenis])) }}">Export Excel</a>
</div>
<nav class="tabs" aria-label="Jenis riwayat">
  <a href="{{ route('reports.index', array_merge($qs,['jenis'=>'in'])) }}" @if($jenis==='in') aria-current="page" @endif>Riwayat IN</a>
  <a href="{{ route('reports.index', array_merge($qs,['jenis'=>'out'])) }}" @if($jenis==='out') aria-current="page" @endif>Riwayat OUT</a>
  <a href="{{ route('reports.index', array_merge($qs,['jenis'=>'permintaan'])) }}" @if($jenis==='permintaan') aria-current="page" @endif>Riwayat Permintaan</a>
</nav>
<form class="filter" method="get" role="search">
  <input type="hidden" name="jenis" value="{{ $jenis }}">
  <div class="field"><label for="q">Nama atau kode barang</label><input id="q" name="q" value="{{ request('q') }}"></div>
  <div class="field"><label for="dari">Dari tanggal</label><input id="dari" name="dari" type="date" value="{{ request('dari') }}"></div>
  <div class="field"><label for="sampai">Sampai tanggal</label><input id="sampai" name="sampai" type="date" value="{{ request('sampai') }}"></div>
  <button class="btn btn-quiet" type="submit" data-loading="Memfilter...">Terapkan filter</button>
</form>
@error('dari')<p class="err-text" role="alert">{{ $message }}</p>@enderror
@error('sampai')<p class="err-text" role="alert">{{ $message }}</p>@enderror
@if($rows->isEmpty())
  <div class="empty">Tidak ada data untuk filter ini.</div>
@else
<div class="table-wrap"><table>
  <thead><tr>@foreach($head as $h)<th @if($h==='Jumlah') class="num" @endif>{{ $h }}</th>@endforeach</tr></thead>
  <tbody>@foreach($rows as $row)<tr>@foreach($row as $k=>$c)<td @if($head[$k]==='Jumlah') class="num" @endif>{{ $c }}</td>@endforeach</tr>@endforeach</tbody>
</table></div>
@include('partials.pager',['p'=>$paginator])
@endif
@endsection
