(() => {
  const root = document.querySelector('[data-petani-auth]');
  if (!root) return;

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

  // Offscreen canvas matahari terbit, sawit berlapis, atap peron oranye, truk, tumpukan TBS
  const sceneCanvas = document.getElementById('sceneCanvas');
  const ctx = sceneCanvas?.getContext('2d');
  const offscreen = document.createElement('canvas');
  const octx = offscreen.getContext('2d');
  let width = 0;
  let height = 0;
  let dpr = 1;
  const sun = { x: 0, y: 0, r: 44 };

  const drawPalmRow = (c, baseY, count, scale, color, seedOffset) => {
    for (let i = 0; i < count; i++) {
      const t = count === 1 ? 0.5 : i / (count - 1);
      const x = t * width + Math.sin(i * 1.9 + seedOffset) * 26 * scale;
      const h = (115 + ((i * 37 + seedOffset * 17) % 58)) * scale;
      const topY = baseY - h;
      c.strokeStyle = color;
      c.lineWidth = Math.max(2, 6 * scale);
      c.beginPath();
      c.moveTo(x, baseY + 20);
      c.quadraticCurveTo(x + Math.sin(i + seedOffset) * 10 * scale, baseY - h * 0.5, x, topY);
      c.stroke();

      for (let f = 0; f < 7; f++) {
        const angle = -Math.PI * 0.92 + (f / 6) * Math.PI * 0.84;
        const len = (36 + (f % 2) * 10) * scale;
        c.beginPath();
        c.moveTo(x, topY);
        c.quadraticCurveTo(x + Math.cos(angle) * len * 0.55, topY - 12 * scale, x + Math.cos(angle) * len, topY + Math.sin(angle) * len * 0.52);
        c.stroke();
      }
    }
  };

  const buildOffscreen = () => {
    if (!sceneCanvas || !octx) return;
    offscreen.width = sceneCanvas.width;
    offscreen.height = sceneCanvas.height;
    octx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const sky = octx.createLinearGradient(0, 0, 0, height * 0.72);
    sky.addColorStop(0, '#0A0F14');
    sky.addColorStop(0.38, '#0F303E');
    sky.addColorStop(0.72, '#3D6F73');
    sky.addColorStop(1, '#EADCC8');
    octx.fillStyle = sky;
    octx.fillRect(0, 0, width, height);

    sun.x = width * 0.74;
    sun.y = height * 0.25;
    sun.r = Math.max(28, Math.min(width, height) * 0.055);

    const glow = octx.createRadialGradient(sun.x, sun.y, sun.r * 0.1, sun.x, sun.y, sun.r * 4.2);
    glow.addColorStop(0, 'rgba(255, 224, 178, 0.92)');
    glow.addColorStop(0.35, 'rgba(202, 91, 31, 0.34)');
    glow.addColorStop(1, 'rgba(15, 48, 62, 0)');
    octx.fillStyle = glow;
    octx.fillRect(0, 0, width, height);

    octx.fillStyle = '#F7DFC0';
    octx.beginPath();
    octx.arc(sun.x, sun.y, sun.r, 0, Math.PI * 2);
    octx.fill();

    const horizon = height * 0.66;
    drawPalmRow(octx, horizon, 14, 0.68, '#1B3A42', 1);
    drawPalmRow(octx, horizon + 34, 11, 0.92, '#10242B', 3);
    drawPalmRow(octx, horizon + 74, 8, 1.25, '#091318', 6);

    octx.fillStyle = '#0A0F14';
    octx.fillRect(0, horizon + 45, width, height - horizon);

    const shedW = Math.min(280, width * 0.28);
    const shedX = width * 0.56;
    const shedY = horizon + 12;
    octx.fillStyle = '#141D24';
    octx.fillRect(shedX, shedY, shedW, 64);
    octx.fillStyle = '#CA5B1F';
    octx.beginPath();
    octx.moveTo(shedX - 18, shedY + 6);
    octx.lineTo(shedX + shedW * 0.5, shedY - 26);
    octx.lineTo(shedX + shedW + 18, shedY + 6);
    octx.closePath();
    octx.fill();

    const truckX = width * 0.14;
    const truckY = horizon + 44;
    octx.fillStyle = '#19262E';
    octx.fillRect(truckX, truckY, 108, 30);
    octx.fillStyle = '#CA5B1F';
    octx.fillRect(truckX + 86, truckY - 12, 34, 42);
    octx.fillStyle = '#0A0F14';
    octx.beginPath();
    octx.arc(truckX + 24, truckY + 32, 11, 0, Math.PI * 2);
    octx.arc(truckX + 98, truckY + 32, 11, 0, Math.PI * 2);
    octx.fill();

    const pileX = width * 0.44;
    const pileY = horizon + 74;
    for (let row = 0; row < 3; row++) {
      for (let col = 0; col < 6 - row; col++) {
        octx.fillStyle = (row + col) % 2 === 0 ? '#CA5B1F' : '#8D3D13';
        octx.beginPath();
        octx.arc(pileX + row * 12 + col * 20, pileY - row * 11, 10, 0, Math.PI * 2);
        octx.fill();
      }
    }
  };

  const resize = () => {
    if (!sceneCanvas || !ctx) return;
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    width = window.innerWidth;
    height = window.innerHeight;
    sceneCanvas.width = Math.floor(width * dpr);
    sceneCanvas.height = Math.floor(height * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    buildOffscreen();
  };

  const particles = Array.from({ length: 70 }, () => ({
    x: Math.random() * 1400,
    y: Math.random() * 900,
    r: 1.1 + Math.random() * 2.2,
    vy: 0.25 + Math.random() * 0.65,
    phase: Math.random() * Math.PI * 2,
    swayAmp: 6 + Math.random() * 14,
    swaySpeed: 0.008 + Math.random() * 0.014,
    alphaBase: 0.25 + Math.random() * 0.55,
  }));

  let rayAngle = 0;
  let tick = 0;

  const render = () => {
    if (!ctx) return;
    tick += 1;
    ctx.clearRect(0, 0, width, height);
    ctx.drawImage(offscreen, 0, 0, width, height);

    ctx.save();
    ctx.globalCompositeOperation = 'screen';
    ctx.translate(sun.x, sun.y);
    rayAngle += 0.0008;
    ctx.rotate(rayAngle);
    const rayLen = Math.max(width, height) * 1.15;
    for (let i = 0; i < 9; i++) {
      const pulse = 0.08 + 0.06 * Math.sin(tick * 0.018 + i * 1.15);
      ctx.save();
      ctx.rotate((i / 9) * Math.PI * 2);
      const grad = ctx.createLinearGradient(0, 0, rayLen, 0);
      grad.addColorStop(0, `rgba(246, 189, 120, ${pulse * 1.8})`);
      grad.addColorStop(0.55, `rgba(202, 91, 31, ${pulse})`);
      grad.addColorStop(1, 'rgba(202, 91, 31, 0)');
      ctx.fillStyle = grad;
      ctx.beginPath();
      ctx.moveTo(0, -4);
      ctx.lineTo(rayLen, -72);
      ctx.lineTo(rayLen, 72);
      ctx.lineTo(0, 4);
      ctx.closePath();
      ctx.fill();
      ctx.restore();
    }
    ctx.restore();

    ctx.save();
    ctx.shadowColor = '#F3BE7A';
    ctx.shadowBlur = 9;
    for (const p of particles) {
      p.y -= p.vy;
      p.phase += p.swaySpeed;
      if (p.y < -20) { p.y = height + 20; p.x = Math.random() * width; }
      const x = (p.x % Math.max(width, 1)) + Math.sin(p.phase) * p.swayAmp;
      const flicker = 0.45 + 0.55 * Math.sin(tick * 0.05 + p.phase * 2.3);
      ctx.fillStyle = `rgba(247, 206, 138, ${p.alphaBase * flicker})`;
      ctx.beginPath();
      ctx.arc(x, p.y, p.r, 0, Math.PI * 2);
      ctx.fill();
    }
    ctx.restore();

    if (!reducedMotion) requestAnimationFrame(render);
  };

  resize();
  window.addEventListener('resize', resize);
  render();

  // Tilt 3D maks 1.5 deg + cahaya radial
  const authCard = document.getElementById('authCard');
  if (authCard && !reducedMotion) {
    authCard.addEventListener('mousemove', (e) => {
      const rect = authCard.getBoundingClientRect();
      const px = (e.clientX - rect.left) / rect.width;
      const py = (e.clientY - rect.top) / rect.height;
      authCard.style.setProperty('--x', `${(px * 100).toFixed(1)}%`);
      authCard.style.setProperty('--y', `${(py * 100).toFixed(1)}%`);
      authCard.style.setProperty('--rx', `${((0.5 - py) * 3).toFixed(2)}deg`);
      authCard.style.setProperty('--ry', `${((px - 0.5) * 3).toFixed(2)}deg`);
    });
    authCard.addEventListener('mouseleave', () => {
      authCard.style.setProperty('--x', '50%');
      authCard.style.setProperty('--y', '35%');
      authCard.style.setProperty('--rx', '0deg');
      authCard.style.setProperty('--ry', '0deg');
    });
  }

  // Tabs + Web Animations API 350ms
  const tabs = Array.from(document.querySelectorAll('.tab-btn'));
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const cardSubtitle = document.getElementById('cardSubtitle');
  const alertBox = document.getElementById('authAlert');

  const showAlert = (type, msg) => {
    if (!alertBox) return;
    alertBox.className = `alert alert--${type} is-visible`;
    alertBox.textContent = msg;
  };
  const clearAlert = () => {
    if (!alertBox) return;
    alertBox.className = 'alert';
    alertBox.textContent = '';
  };

  const setError = (key, msg) => {
    document.querySelector(`[data-field="${key}"]`)?.classList.toggle('is-invalid', Boolean(msg));
    const el = document.getElementById(`err-${key}`);
    if (el) el.textContent = msg || '';
  };

  const shakeCard = () => {
    if (!authCard) return;
    authCard.classList.remove('is-shaking');
    void authCard.offsetWidth;
    authCard.classList.add('is-shaking');
  };

  tabs.forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.tab;
      clearAlert();
      tabs.forEach((t) => {
        const active = t === btn;
        t.classList.toggle('is-active', active);
        t.setAttribute('aria-selected', String(active));
      });
      const next = target === 'login' ? loginForm : registerForm;
      const prev = target === 'login' ? registerForm : loginForm;
      if (cardSubtitle) {
        cardSubtitle.textContent = target === 'login' ? 'Masuk untuk memesan antrean timbang' : 'Daftarkan kebun Anda lalu verifikasi OTP 6 angka';
      }
      prev?.classList.remove('is-active');
      next?.classList.add('is-active');
      if (!reducedMotion && next?.animate) {
        next.animate([{ opacity: 0, transform: 'translateX(24px)' }, { opacity: 1, transform: 'translateX(0)' }], {
          duration: 350,
          easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
        });
      }
    });
  });

  const bindToggle = (btnId, inputId) => {
    const btn = document.getElementById(btnId);
    const input = document.getElementById(inputId);
    btn?.addEventListener('click', () => {
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'Sembunyi' : 'Lihat';
    });
  };
  bindToggle('toggleLoginPass', 'loginPassword');
  bindToggle('toggleRegPass', 'regPassword');

  const postJson = async (url, payload) => {
    const res = await fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, Accept: 'application/json' },
      body: JSON.stringify(payload),
    });
    const data = await res.json().catch(() => ({}));
    return { ok: res.ok, data };
  };

  const validIdentity = (val) => /^(\+62|62|0)8[1-9][0-9]{7,11}$/.test(val.replace(/[\s-]/g, '')) || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
  const validPhone = (val) => /^(\+62|62|0)8[1-9][0-9]{7,11}$/.test(val.replace(/[\s-]/g, ''));

  const loginInput = document.getElementById('loginIdentity');
  const rememberChk = document.getElementById('rememberDevice');
  const savedId = localStorage.getItem('siperon_petani_remember');
  if (savedId && loginInput && rememberChk) {
    loginInput.value = savedId;
    rememberChk.checked = true;
  }

  loginForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearAlert();
    const identity = loginInput?.value.trim() || '';
    const password = document.getElementById('loginPassword')?.value || '';
    let ok = true;
    setError('loginIdentity', '');
    setError('loginPassword', '');
    if (!validIdentity(identity)) { setError('loginIdentity', 'Masukkan No. WhatsApp atau email valid.'); ok = false; }
    if (password.length < 6) { setError('loginPassword', 'Kata sandi minimal 6 karakter.'); ok = false; }
    if (!ok) { shakeCard(); showAlert('err', 'Periksa kembali data masuk Anda.'); return; }

    const { ok: reqOk, data } = await postJson(root.dataset.loginUrl, { identity, password, remember: Boolean(rememberChk?.checked) });
    if (!reqOk) { shakeCard(); showAlert('err', data.message || 'Gagal masuk.'); return; }

    if (rememberChk?.checked) localStorage.setItem('siperon_petani_remember', identity);
    else localStorage.removeItem('siperon_petani_remember');

    showAlert('ok', data.message || 'Berhasil masuk.');

    if (data.redirect_url) {
    window.location.assign(data.redirect_url);
    return;
    }


  });

  let activePhone = (root.dataset.pendingPhone || '').replace(/\D+/g, '');
const otpBox = document.getElementById('otpBox');
const pendingStatus = document.getElementById('pendingStatus');
const verifyOtpBtn = document.getElementById('verifyOtpBtn');
let verifyingOtp = false;

  registerForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearAlert();
    const nama = document.getElementById('regName')?.value.trim() || '';
    const phone = (document.getElementById('regPhone')?.value || '').replace(/[\s-]/g, '').trim();
    const kebun = document.getElementById('regBlock')?.value || '';
    const luas = Number(document.getElementById('regArea')?.value || 0);
    const password = document.getElementById('regPassword')?.value || '';

    ['regName', 'regPhone', 'regBlock', 'regArea', 'regPassword'].forEach((k) => setError(k, ''));
    let ok = true;
    if (nama.length < 3) { setError('regName', 'Nama lengkap minimal 3 huruf.'); ok = false; }
    if (!validPhone(phone)) { setError('regPhone', 'Format No. WhatsApp tidak valid.'); ok = false; }
    if (!kebun) { setError('regBlock', 'Pilih blok kebun A–D.'); ok = false; }
    if (!luas || luas <= 0) { setError('regArea', 'Luas harus lebih dari 0 ha.'); ok = false; }
    if (password.length < 6) { setError('regPassword', 'Kata sandi minimal 6 karakter.'); ok = false; }
    if (!ok) { shakeCard(); showAlert('err', 'Lengkapi semua kolom pendaftaran.'); return; }

    const { ok: reqOk, data } = await postJson(root.dataset.registerUrl, { nama, phone, kebun, luas_ha: luas, password });
    if (!reqOk) { shakeCard(); showAlert('err', data.message || 'Gagal mengirim OTP.'); return; }

    activePhone = phone.replace(/\D+/g, '');
    otpBox?.classList.add('is-open');
    showAlert('ok', `${data.message}${data.otp_preview ? ` (OTP: ${data.otp_preview})` : ''}`);
  });

  document.getElementById('resendOtpBtn')?.addEventListener('click', async () => {
    const { ok: reqOk, data } = await postJson(root.dataset.resendOtpUrl, { phone: activePhone });
    showAlert(reqOk ? 'ok' : 'err', `${data.message || 'Gagal kirim ulang OTP.'}${data.otp_preview ? ` (OTP: ${data.otp_preview})` : ''}`);
  });

 verifyOtpBtn?.addEventListener('click', async () => {
  if (verifyingOtp) return;
  const otp = (document.getElementById('otpCode')?.value || '').replace(/\D+/g, '');
  setError('otpCode', '');
  if (!/^\d{6}$/.test(otp)) {
    setError('otpCode', 'Masukkan 6 angka OTP.');
    shakeCard();
    return;
  }

  verifyingOtp = true;
  verifyOtpBtn.disabled = true;
  try {
    const { ok: reqOk, data } = await postJson(root.dataset.verifyOtpUrl, {
      phone: activePhone,
      otp,
    });
    if (!reqOk) {
      setError('otpCode', data.errors?.otpCode || data.message || 'OTP tidak sesuai.');
      shakeCard();
      return;
    }

    pendingStatus?.classList.add('is-open');
    showAlert('ok', data.message || 'Status: menunggu verifikasi operator.');
  } finally {
    verifyingOtp = false;
    verifyOtpBtn.disabled = false;
  }
});

  const resetModal = document.getElementById('resetModal');
  document.getElementById('openResetModal')?.addEventListener('click', () => { setError('resetIdentity', ''); resetModal?.classList.add('is-open'); });
  document.getElementById('closeResetModal')?.addEventListener('click', () => resetModal?.classList.remove('is-open'));
  resetModal?.addEventListener('click', (e) => { if (e.target === resetModal) resetModal.classList.remove('is-open'); });

  document.getElementById('resetForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const identity = document.getElementById('resetIdentity')?.value.trim() || '';
    if (!validIdentity(identity)) { setError('resetIdentity', 'Masukkan No. WhatsApp atau email valid.'); return; }
    const { ok: reqOk, data } = await postJson(root.dataset.forgotUrl, { identity });
    resetModal?.classList.remove('is-open');
    showAlert(reqOk ? 'ok' : 'err', data.message || 'Permintaan reset diproses.');
  });
})();