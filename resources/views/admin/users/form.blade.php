@extends('layouts.app')
@section('title', $user ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('content')
<div class="head"><h1>{{ $user ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h1></div>
<form class="panel form" method="post" action="{{ $user ? route('admin.users.update',$user) : route('admin.users.store') }}">
  @csrf @if($user) @method('PUT') @endif
  <div class="field"><label for="name">Nama lengkap</label><input id="name" name="name" value="{{ old('name',$user->name ?? '') }}" required>@error('name')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
  <div class="grid2">
    <div class="field"><label for="username">Username</label><input id="username" name="username" value="{{ old('username',$user->username ?? '') }}" required>@error('username')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email',$user->email ?? '') }}" required>@error('email')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
  </div>
  <div class="grid2">
    <div class="field"><label for="department">Departemen</label>
      <select id="department" name="department" required>
        @foreach(['admin'=>'Admin','ppic'=>'PPIC','produksi'=>'Produksi'] as $k=>$v)<option value="{{ $k }}" @selected(old('department',$user->department ?? 'produksi')===$k)>{{ $v }}</option>@endforeach
      </select>@error('department')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="status">Status</label>
      <select id="status" name="status" required>
        @foreach(['active'=>'Aktif','inactive'=>'Nonaktif','pending'=>'Menunggu'] as $k=>$v)<option value="{{ $k }}" @selected(old('status',$user->status ?? 'active')===$k)>{{ $v }}</option>@endforeach
      </select>@error('status')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
  </div>
  <div class="grid2">
    <div class="field"><label for="password">{{ $user ? 'Password baru' : 'Password' }}</label><input id="password" name="password" type="password" autocomplete="new-password" @if(!$user) required @endif aria-describedby="p-h"><p id="p-h" class="hint">{{ $user ? 'Kosongkan jika tidak diganti. Isi untuk mereset password.' : 'Minimal 8 karakter.' }}</p>@error('password')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="password_confirmation">Ulangi password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @if(!$user) required @endif></div>
  </div>
  <div class="actions"><button class="btn" type="submit" data-loading="Menyimpan...">Simpan pengguna</button><a class="btn btn-quiet" href="{{ route('admin.users.index') }}">Batal</a></div>
</form>
@endsection
