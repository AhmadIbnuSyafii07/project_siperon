<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>SiPeron — Masuk &amp; Daftar Petani</title>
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

  <main
    class="page"
    data-petani-auth
    data-login-url="{{ route('auth.petani.login') }}"
    data-register-url="{{ route('auth.petani.register') }}"
    data-verify-otp-url="{{ route('auth.petani.otp.verify') }}"
    data-resend-otp-url="{{ route('auth.petani.otp.resend') }}"
    data-forgot-url="{{ route('auth.petani.password.forgot') }}"
    data-pending-phone="{{ $pendingOtpPhone ?? '' }}"
    data-pending-verification="{{ $pendingVerification ? '1' : '0' }}"
  >
    <section class="hero">
      <div class="brand">
        <div class="brand__mark">S</div>
        <div>
          <div class="brand__name">SiPeron</div>
          <div class="brand__sub">Sistem Informasi Peron Sawit</div>
        </div>
      </div>

      <h1>Timbang sawit tanpa antre lama</h1>

      <div class="info-panel">
        <div class="price-banner">
          <span class="price-banner__label">Harga acuan TBS hari ini</span>
          <span class="price-banner__val">{{ $hargaHariIni }}</span>
        </div>
        <div class="schedule">Jam timbang {{ $jamTimbang }}</div>
        <span class="status-pill {{ $peronBuka ? 'status-pill--open' : 'status-pill--closed' }}">
          {{ $peronBuka ? 'Peron sedang buka' : 'Peron sedang tutup' }}
        </span>
      </div>
    </section>

    <section class="card-stage">
      <div class="auth-card" id="authCard">
        <div class="card-head">
          <h2>Selamat datang</h2>
          <p id="cardSubtitle">Masuk untuk memesan antrean timbang</p>
        </div>

        <div class="tabs" role="tablist">
          <button type="button" class="tab-btn is-active" data-tab="login" role="tab" aria-selected="true">Masuk</button>
          <button type="button" class="tab-btn" data-tab="register" role="tab" aria-selected="false">Daftar</button>
        </div>

        <div class="alert" id="authAlert" role="alert"></div>

        <form class="panel is-active" id="loginForm" novalidate>
          <div class="field" data-field="loginIdentity">
            <label for="loginIdentity">No. WhatsApp atau email</label>
            <input type="text" id="loginIdentity" name="identity" placeholder="0812xxxxxxxx atau petani@email.com" autocomplete="username">
            <span class="field__err" id="err-loginIdentity"></span>
          </div>

          <div class="field" data-field="loginPassword">
            <label for="loginPassword">Kata sandi</label>
            <div class="pass-box">
              <input type="password" id="loginPassword" name="password" placeholder="Minimal 6 karakter" autocomplete="current-password">
              <button type="button" class="pass-toggle" id="toggleLoginPass">Lihat</button>
            </div>
            <span class="field__err" id="err-loginPassword"></span>
          </div>

          <div class="row-meta">
            <label class="check-label">
              <input type="checkbox" id="rememberDevice">
              <span>Ingat perangkat ini</span>
            </label>
            <button type="button" class="link-btn" id="openResetModal">Lupa sandi</button>
          </div>

          <button type="submit" class="btn-primary">Masuk</button>
        </form>

        <form class="panel" id="registerForm" novalidate>
          <div class="grid-2">
            <div class="field" data-field="regName">
              <label for="regName">Nama lengkap</label>
              <input type="text" id="regName" placeholder="Sesuai KTP / peron">
              <span class="field__err" id="err-regName"></span>
            </div>
            <div class="field" data-field="regPhone">
              <label for="regPhone">No. WhatsApp</label>
              <input type="tel" id="regPhone" placeholder="081234567890">
              <span class="field__err" id="err-regPhone"></span>
            </div>
          </div>

          <div class="grid-2">
            <div class="field" data-field="regBlock">
              <label for="regBlock">Blok kebun</label>
              <select id="regBlock">
                <option value="">Pilih blok (A–D)</option>
                <option value="Blok A">Blok A</option>
                <option value="Blok B">Blok B</option>
                <option value="Blok C">Blok C</option>
                <option value="Blok D">Blok D</option>
              </select>
              <span class="field__err" id="err-regBlock"></span>
            </div>
            <div class="field" data-field="regArea">
              <label for="regArea">Luas (ha)</label>
              <input type="number" id="regArea" min="0.1" max="500" step="0.1" placeholder="Contoh: 2.5">
              <span class="field__err" id="err-regArea"></span>
            </div>
          </div>

          <div class="field" data-field="regPassword">
            <label for="regPassword">Kata sandi</label>
            <div class="pass-box">
              <input type="password" id="regPassword" placeholder="Minimal 6 karakter">
              <button type="button" class="pass-toggle" id="toggleRegPass">Lihat</button>
            </div>
            <span class="field__err" id="err-regPassword"></span>
          </div>

          <button type="submit" class="btn-primary" id="sendOtpBtn">Kirim kode OTP 6 angka</button>

          <div class="otp-box {{ $pendingOtpPhone && ! $pendingVerification ? 'is-open' : '' }}" id="otpBox">
            <div class="field" data-field="otpCode">
              <label for="otpCode">Kode OTP 6 angka</label>
              <input type="text" id="otpCode" class="otp-code" maxlength="6" inputmode="numeric" placeholder="000000">
              <span class="field__err" id="err-otpCode"></span>
            </div>
            <div class="otp-actions">
              <button type="button" class="btn-primary" id="verifyOtpBtn" style="flex:1">Verifikasi OTP</button>
              <button type="button" class="btn-ghost" id="resendOtpBtn">Kirim ulang</button>
            </div>
          </div>

          <div class="pending-badge {{ $pendingVerification ? 'is-open' : '' }}" id="pendingStatus">
            Status: menunggu verifikasi operator. Akun Anda sudah tercatat dan akan aktif setelah dicek operator peron.
          </div>
        </form>

        <div class="card-foot">
          <span>Butuh bantuan?</span>
          <a class="wa-link" href="https://wa.me/6281200000000?text=Halo%20operator%20SiPeron%2C%20saya%20butuh%20bantuan%20akun%20petani." target="_blank" rel="noopener noreferrer">
            Hubungi operator
          </a>
        </div>
      </div>
    </section>
  </main>

  <div class="modal-backdrop" id="resetModal" aria-hidden="true">
    <div class="modal" role="dialog" aria-modal="true" aria-labelledby="resetTitle">
      <div class="modal__head">
        <h3 id="resetTitle">Lupa kata sandi</h3>
        <button type="button" class="modal__close" id="closeResetModal" aria-label="Tutup">&times;</button>
      </div>
      <p>Masukkan No. WhatsApp atau email terdaftar untuk menerima tautan / kode reset sandi.</p>
      <form id="resetForm">
        <div class="field" data-field="resetIdentity">
          <label for="resetIdentity">No. WhatsApp atau email</label>
          <input type="text" id="resetIdentity" placeholder="0812xxxxxxxx atau petani@email.com">
          <span class="field__err" id="err-resetIdentity"></span>
        </div>
        <button type="submit" class="btn-primary">Kirim permintaan reset</button>
      </form>
    </div>
  </div>
</body>
</html>