<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Akun | Inventory Arjaya</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth">
<header style="color:#fff;font-weight:700;margin-bottom:16px">PT. Arjaya Mukti Santosa</header>
<main class="auth-card">
  <span class="auth-brand">Sistem Inventory</span>
  <h1>Daftar akun</h1>
  <p class="hint" style="margin-bottom:20px">Akun aktif setelah disetujui admin.</p>
  <form method="post" action="{{ route('register.store') }}">
    @csrf
    <div class="field"><label for="name">Nama lengkap</label><input id="name" name="name" value="{{ old('name') }}" autocomplete="name" required autofocus>@error('name')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="username">Username</label><input id="username" name="username" value="{{ old('username') }}" autocomplete="username" required aria-describedby="u-h"><p id="u-h" class="hint">4 sampai 30 karakter: huruf, angka, strip, garis bawah.</p>@error('username')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="department">Departemen</label>
      <select id="department" name="department" required>
        <option value="produksi" @selected(old('department','produksi')==='produksi')>Produksi</option>
        <option value="ppic" @selected(old('department')==='ppic')>PPIC</option>
      </select>@error('department')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="new-password" required aria-describedby="p-h"><p id="p-h" class="hint">Minimal 8 karakter.</p>@error('password')<p class="err-text" role="alert">{{ $message }}</p>@enderror</div>
    <div class="field"><label for="password_confirmation">Ulangi password</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
    <button class="btn" style="width:100%" type="submit" data-loading="Mengirim pendaftaran...">Kirim pendaftaran</button>
  </form>
  <p class="hint" style="margin-top:16px">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</main>
<footer class="foot" style="margin-top:20px">PT. Arjaya Mukti Santosa</footer>
<script>document.addEventListener('submit',function(e){var b=e.target.querySelector('button[type=submit]');if(b){setTimeout(function(){b.disabled=true;b.textContent=b.dataset.loading||'Memproses...';},0);}});</script>
</body>
</html>
