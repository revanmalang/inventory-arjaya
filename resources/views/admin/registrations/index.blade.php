@extends('layouts.app')
@section('title','Pendaftaran')
@section('content')
<div class="head"><h1>Pendaftaran Menunggu Persetujuan</h1></div>
@if($pending->isEmpty())
  <div class="empty">Tidak ada pendaftaran yang menunggu.</div>
@else
<div class="table-wrap"><table>
  <thead><tr><th>Tanggal daftar</th><th>Nama</th><th>Username</th><th>Email</th><th>Setujui sebagai</th><th>Tolak</th></tr></thead>
  <tbody>
  @foreach($pending as $p)
    <tr>
      <td>{{ $p->created_at->format('d/m/Y H:i') }}</td><td>{{ $p->name }}</td><td>{{ $p->username }}</td><td>{{ $p->email }}</td>
      <td>
        <form class="row-form" method="post" action="{{ route('admin.registrations.approve',$p) }}">@csrf
          <label class="vh" for="dep{{ $p->id }}">Departemen untuk {{ $p->username }}</label>
          <select id="dep{{ $p->id }}" name="department">
            <option value="produksi" @selected($p->department==='produksi')>Produksi</option>
            <option value="ppic" @selected($p->department==='ppic')>PPIC</option>
          </select>
          <button class="btn" type="submit" data-loading="Menyetujui...">Setujui</button>
        </form>
      </td>
      <td><form method="post" action="{{ route('admin.registrations.reject',$p) }}" data-confirm="Tolak pendaftaran {{ $p->username }}?">@csrf @method('DELETE')<button class="btn btn-bad" type="submit" data-loading="Menolak...">Tolak</button></form></td>
    </tr>
  @endforeach
  </tbody>
</table></div>
@endif
@endsection
