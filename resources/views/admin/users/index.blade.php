@extends('layouts.app')
@section('title','Pengguna')
@section('content')
<div class="head"><h1>Pengguna</h1><a class="btn" href="{{ route('admin.users.create') }}">Tambah pengguna</a></div>
<form class="filter" method="get" role="search">
  <div class="field"><label for="q">Nama, username, atau email</label><input id="q" name="q" value="{{ request('q') }}"></div>
  <div class="field"><label for="department">Departemen</label>
    <select id="department" name="department"><option value="">Semua</option>
      @foreach(['admin'=>'Admin','ppic'=>'PPIC','produksi'=>'Produksi'] as $k=>$v)<option value="{{ $k }}" @selected(request('department')===$k)>{{ $v }}</option>@endforeach</select></div>
  <div class="field"><label for="status">Status</label>
    <select id="status" name="status"><option value="">Semua</option>
      @foreach(['active'=>'Aktif','inactive'=>'Nonaktif','pending'=>'Menunggu'] as $k=>$v)<option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>@endforeach</select></div>
  <button class="btn btn-quiet" type="submit" data-loading="Memfilter...">Terapkan filter</button>
</form>
@if($users->isEmpty())
  <div class="empty">Tidak ada pengguna yang cocok.</div>
@else
<div class="table-wrap"><table>
  <thead><tr><th>Nama</th><th>Username</th><th>Email</th><th>Departemen</th><th>Status</th><th>Terakhir masuk</th><th>Aksi</th></tr></thead>
  <tbody>
  @foreach($users as $u)
    <tr>
      <td>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->email }}</td><td>{{ $u->departmentLabel() }}</td>
      <td><span class="tag {{ $u->status==='pending' ? 'menunggu' : $u->status }}">{{ $u->statusLabel() }}</span></td>
      <td>{{ $u->last_login_at ? $u->last_login_at->format('d/m/Y H:i') : 'Belum pernah' }}</td>
      <td><div class="actions">
        <a class="btn btn-quiet" href="{{ route('admin.users.edit',$u) }}">Ubah</a>
        @if($u->id !== auth()->id())
          @if($u->status !== 'pending')
          <form method="post" action="{{ route('admin.users.status',$u) }}">@csrf<button class="btn btn-quiet" type="submit" data-loading="Memproses...">{{ $u->status==='active' ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
          @endif
          <form method="post" action="{{ route('admin.users.destroy',$u) }}" data-confirm="Hapus pengguna {{ $u->username }}?">@csrf @method('DELETE')<button class="btn btn-bad" type="submit" data-loading="Menghapus...">Hapus</button></form>
        @else
          <span class="muted">Akun Anda</span>
        @endif
      </div></td>
    </tr>
  @endforeach
  </tbody>
</table></div>
@include('partials.pager',['p'=>$users])
@endif
@endsection
