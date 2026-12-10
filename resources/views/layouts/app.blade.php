<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') | Inventory Arjaya</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<a class="skip" href="#main">Lewati ke konten</a>
@php($u = auth()->user())
<div class="shell">
<header class="side">
  <div class="brand"><strong>PT. Arjaya Mukti Santosa</strong><span>Sistem Inventory</span></div>
  <nav aria-label="Menu utama">
    @if($u->isAdmin())
    @php($pu = \App\Models\User::where('status','pending')->count())
    <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>Dashboard Admin</a>
    <a href="{{ route('admin.users.index') }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>Pengguna</a>
    <a href="{{ route('admin.registrations.index') }}" @if(request()->routeIs('admin.registrations.*')) aria-current="page" @endif>Pendaftaran @if($pu)<span class="count" aria-label="{{ $pu }} menunggu">{{ $pu }}</span>@endif</a>
    <a href="{{ route('admin.logs.index') }}" @if(request()->routeIs('admin.logs.*')) aria-current="page" @endif>Log Aktivitas</a>
    <a href="{{ route('items.index') }}" @if(request()->routeIs('items.*')) aria-current="page" @endif>Data Barang</a>
    <a href="{{ route('reports.index') }}" @if(request()->routeIs('reports.*')) aria-current="page" @endif>Laporan &amp; Riwayat</a>
    @else
    <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" @endif>Dashboard</a>
    <a href="{{ route('items.index') }}" @if(request()->routeIs('items.*')) aria-current="page" @endif>Data Barang</a>
    <a href="{{ route('transactions.index') }}" @if(request()->routeIs('transactions.*')) aria-current="page" @endif>Transaksi Barang</a>
    @if($u->isPpic())
    @php($pend = \App\Models\ItemRequest::where('status','pending')->count())
    <a href="{{ route('approvals.index') }}" @if(request()->routeIs('approvals.*')) aria-current="page" @endif>Persetujuan Barang @if($pend)<span class="count" aria-label="{{ $pend }} pending">{{ $pend }}</span>@endif</a>
    @endif
    <a href="{{ route('reports.index') }}" @if(request()->routeIs('reports.*')) aria-current="page" @endif>Laporan &amp; Riwayat</a>
    @endif
  </nav>
  <div class="who">
    <div><strong>{{ $u->name }}</strong><small>{{ $u->department }}</small></div>
    <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-quiet" type="submit" data-loading="Keluar...">Keluar</button></form>
  </div>
</header>
<main id="main">
  @if(session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
  @if(session('err'))<div class="flash bad" role="alert">{{ session('err') }}</div>@endif
  @yield('content')
  <footer class="foot">PT. Arjaya Mukti Santosa, Sistem Inventory</footer>
</main>
</div>
<script>
document.addEventListener('submit',function(e){
  var f=e.target;
  if(f.dataset.confirm&&!confirm(f.dataset.confirm)){e.preventDefault();return;}
  var b=f.querySelector('button[type=submit],button:not([type])');
  if(b){setTimeout(function(){b.disabled=true;b.textContent=b.dataset.loading||'Memproses...';},0);}
});
</script>
</body>
</html>
