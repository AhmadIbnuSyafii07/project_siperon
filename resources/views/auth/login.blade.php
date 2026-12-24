<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Masuk SiPeron</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('auth/css/petani-auth.css') }}">
  <script src="{{ asset('auth/js/petani-auth.js') }}" defer></script>
</head>
<body>
  <div class="scene-wrap" aria-hidden="true">
    <canvas id="sceneCanvas"></canvas>
    <div class="scene-overlay"></div>
  </div>

  <main class="page">
    <section class="hero">
      <div class="brand">
        <div class="brand__mark">S</div>
        <div>
          <div class="brand__name">SiPeron</div>
          <div class="brand__sub">Sistem Informasi Peron Sawit</div>
        </div>
      </div>

      <h1>Masuk SiPeron</h1>

      <div class="info-panel">
        <div class="price-banner">
          <span class="price-banner__label">Akses internal</span>
          <span class="price-banner__val">Admin &amp; Operator</span>
        </div>
        <div class="schedule">Gunakan akun yang sudah di-seed</div>
      </div>
    </section>

    <section class="card-stage">
      <div class="auth-card" id="authCard">
        <div class="card-head">
          <h2>Masuk SiPeron</h2>
          <p>Gunakan akun admin atau operator yang sudah di-seed.</p>
        </div>

        @if ($errors->any())
          <div class="alert alert--err is-visible" role="alert">
            {{ $errors->first() }}
          </div>
        @endif

        <form class="panel is-active" method="POST" action="{{ route('login.submit') }}" novalidate>
          @csrf

          <div class="field @error('email') is-invalid @enderror">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@siperon.local" autocomplete="username" required>
            @error('email')
              <span class="field__err">{{ $message }}</span>
            @enderror
          </div>

          <div class="field @error('password') is-invalid @enderror">
            <label for="password">Password</label>
            <div class="pass-box">
              <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" autocomplete="current-password" required>
              <button type="button" class="pass-toggle" id="toggleLoginPass">Lihat</button>
            </div>
            @error('password')
              <span class="field__err">{{ $message }}</span>
            @enderror
          </div>

          <div class="row-meta">
            <label class="check-label">
              <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
              <span>Ingat perangkat ini</span>
            </label>
            <a class="link-btn" href="{{ route('auth.petani') }}">Portal petani</a>
          </div>

          <button type="submit" class="btn-primary">Masuk</button>
        </form>
      </div>
    </section>
  </main>
</body>
</html>