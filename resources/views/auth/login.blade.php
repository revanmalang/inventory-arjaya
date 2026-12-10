<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk | Inventory Arjaya</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth">
<header style="color:#fff;font-weight:700;margin-bottom:16px">PT. Arjaya Mukti Santosa</header>
<main class="auth-card">
  <span class="auth-brand">Sistem Inventory</span>
  <h1>Masuk</h1>
  <p class="hint" style="margin-bottom:20px">Gunakan akun departemen PPIC atau Produksi.</p>
  @if(session('ok'))<div class="flash" role="status">{{ session('ok') }}</div>@endif
  <form method="post" action="{{ route('login.attempt') }}">
    @csrf
    <div class="field">
      <label for="username">Username</label>
      <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
      @error('username')<p class="err-text" role="alert">{{ $message }}</p>@enderror
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
      @error('password')<p class="err-text" role="alert">{{ $message }}</p>@enderror
    </div>
    <button class="btn" style="width:100%" type="submit" data-loading="Memeriksa akun...">Masuk ke sistem</button>
  </form>
  <p class="hint" style="margin-top:16px">Belum punya akun? <a href="{{ route('register') }}">Daftar akun baru</a></p>
</main>
<footer class="foot" style="margin-top:20px">PT. Arjaya Mukti Santosa</footer>
<script>document.addEventListener('submit',function(e){var b=e.target.querySelector('button[type=submit]');if(b){setTimeout(function(){b.disabled=true;b.textContent=b.dataset.loading||'Memproses...';},0);}});</script>
</body>
</html>
