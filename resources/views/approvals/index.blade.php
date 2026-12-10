@extends('layouts.app')
@section('title','Persetujuan Barang')
@section('content')
<div class="head"><h1>Persetujuan Barang</h1></div>
<nav class="tabs" aria-label="Filter status">
  <a href="{{ route('approvals.index') }}" @if(!$status) aria-current="page" @endif>Semua</a>
  <a href="{{ route('approvals.index',['status'=>'pending']) }}" @if($status==='pending') aria-current="page" @endif>Pending</a>
  <a href="{{ route('approvals.index',['status'=>'approved']) }}" @if($status==='approved') aria-current="page" @endif>Approved</a>
  <a href="{{ route('approvals.index',['status'=>'rejected']) }}" @if($status==='rejected') aria-current="page" @endif>Rejected</a>
</nav>
@if($requests->isEmpty())
  <div class="empty">Tidak ada permintaan{{ $status ? ' dengan status ini' : '' }}.</div>
@else
<div class="table-wrap"><table>
  <thead><tr><th>Tanggal</th><th>Pemohon</th><th>Barang</th><th class="num">Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
  @foreach($requests as $q)
    <tr><td>{{ $q->tanggal->format('d/m/Y') }}</td><td>{{ $q->user->name }}</td><td>{{ $q->item->nama }}</td><td class="num">{{ $q->jumlah }} {{ $q->item->satuan }}</td>
    <td><span class="tag {{ $q->status }}">{{ $q->statusLabel() }}</span></td>
    <td><a class="btn btn-quiet" href="{{ route('approvals.show',$q) }}">{{ $q->status==='pending' ? 'Periksa' : 'Lihat detail' }}</a></td></tr>
  @endforeach
  </tbody>
</table></div>
@include('partials.pager',['p'=>$requests])
@endif
@endsection
