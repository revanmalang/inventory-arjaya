@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="head"><h1>Dashboard Inventory</h1></div>
<section class="stats" aria-label="Ringkasan">
  <div class="stat"><b>{{ $stats['jenis'] }}</b><span>Total jenis barang</span></div>
  <div class="stat"><b>{{ $stats['in'] }}</b><span>Barang masuk (IN)</span></div>
  <div class="stat"><b>{{ $stats['out'] }}</b><span>Barang keluar (OUT)</span></div>
  <div class="stat focus"><b>{{ $stats['pending'] }}</b><span>Permintaan pending</span></div>
</section>
<h2>Aktivitas terbaru</h2>
@if($activities->isEmpty())
  <div class="empty">Belum ada aktivitas. Transaksi dan permintaan akan muncul di sini.</div>
@else
<div class="table-wrap"><table>
  <thead><tr><th>Waktu</th><th>Aktivitas</th><th>Barang</th><th class="num">Jumlah</th><th>Pengguna</th></tr></thead>
  <tbody>
  @foreach($activities as $a)
    <tr><td>{{ $a['time']->format('d/m/Y H:i') }}</td><td>{{ $a['jenis'] }}</td><td>{{ $a['item'] }}</td><td class="num">{{ $a['jumlah'] }}</td><td>{{ $a['user'] }}</td></tr>
  @endforeach
  </tbody>
</table></div>
@endif
@endsection
