<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="{{ asset('ruangadmin/img/logo/logo.png') }}" rel="icon">
  <title>Login — Cinépolis Admin Portal</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    /* Cinépolis Dark & Light Theme Tokens (Adapted from Smoke Login) */
    #smokeRoot[data-theme="dark"] {
      --bg: #050B1E;
      --paper: #0A1536;
      --sheet: #112252;
      --ink: #EEF2FF;
      --muted: #8FA3C8;
      --line: #1E3369;
      --field: #0D1B42;
      --accent: #F5B700;
      --btn: #F5B700;
      --btn-ink: #071338;
      --grain-blend: soft-light;
      --card-inset: rgba(255, 255, 255, 0.14);
    }
    #smokeRoot[data-theme="light"] {
      --bg: #ECEFF6;
      --paper: #F7F9FC;
      --sheet: #DCE3F1;
      --ink: #0A1A4A;
      --muted: #5C6B8A;
      --line: #D2DAE9;
      --field: #FFFFFF;
      --accent: #122B70;
      --btn: #0A1A4A;
      --btn-ink: #F7F9FC;
      --grain-blend: multiply;
      --card-inset: rgba(255, 255, 255, 0.7);
    }

    html, body {
      height: 100%;
      font-family: 'Inter', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      -webkit-font-smoothing: antialiased;
    }

    #smokeRoot {
      position: relative;
      display: grid;
      min-height: 100dvh;
      width: 100%;
      grid-template-columns: minmax(0, 1fr);
      gap: 12px;
      overflow-x: clip;
      background-color: var(--bg);
      padding: 12px;
      color: var(--ink);
      transition: background-color 0.7s ease, color 0.7s ease;
    }
    @media (min-width: 1024px) {
      #smokeRoot {
        grid-template-columns: 1.08fr 1fr;
      }
    }

    /* Paper grain texture across the whole page */
    .grain-layer {
      pointer-events: none;
      position: absolute;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.8' numOctaves='3' stitchTiles='stitch'/%3E%3CfeColorMatrix values='0 0 0 0 .5 0 0 0 0 .5 0 0 0 0 .5 0 0 0 .6 0'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
      mix-blend-mode: var(--grain-blend);
    }

    /* Left: Live WebGL Smoke on stacked paper sheets */
    .smoke-panel {
      position: relative;
      z-index: 1;
      min-height: 40vh;
    }
    @media (min-width: 1024px) {
      .smoke-panel { min-height: 0; }
    }
    .sheet-back-1 {
      position: absolute; inset: 0; border-radius: 28px;
      background-color: var(--sheet);
      transform: rotate(-1.4deg);
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
      transition: background-color 0.7s ease;
    }
    .sheet-back-2 {
      position: absolute; inset: 0; border-radius: 28px;
      background-color: var(--paper);
      transform: rotate(0.9deg);
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08), 0 8px 24px -12px rgba(0, 0, 0, 0.22);
      transition: background-color 0.7s ease;
    }
    .smoke-card {
      position: relative;
      height: 100%;
      overflow: hidden;
      border-radius: 28px;
      background-color: var(--paper);
      box-shadow: 0 1px 0 var(--card-inset) inset, 0 1px 2px rgba(0, 0, 0, 0.1), 0 24px 48px -24px rgba(0, 0, 0, 0.4);
      transition: background-color 0.7s ease;
    }
    #smokeCanvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      display: block;
    }
    .brand-overlay {
      position: absolute;
      left: 26px;
      top: 24px;
      z-index: 3;
    }
    .tagline-overlay {
      position: absolute;
      left: 26px;
      right: 26px;
      bottom: 26px;
      max-width: 24rem;
      z-index: 3;
      display: none;
    }
    @media (min-width: 640px) {
      .tagline-overlay { display: block; }
    }
    .tagline-title {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 30px;
      font-weight: 700;
      line-height: 1.1;
      letter-spacing: -0.035em;
      color: var(--ink);
      transition: color 0.7s ease;
    }
    .tagline-sub {
      margin-top: 8px;
      font-size: 13px;
      line-height: 1.5;
      color: var(--muted);
      transition: color 0.7s ease;
    }

    /* Right: Form Panel */
    .form-panel {
      position: relative;
      z-index: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 64px 20px;
    }
    @media (min-width: 640px) {
      .form-panel { padding: 64px 40px; }
    }
    .form-container {
      width: 100%;
      max-width: 370px;
    }

    /* Theme Toggle Pill */
    .theme-switch {
      position: absolute;
      right: 12px;
      top: 12px;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      height: 36px;
      padding: 0 14px 0 11px;
      border-radius: 9999px;
      border: 1px solid var(--line);
      background-color: var(--field);
      color: var(--ink);
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.06);
      transition: transform 0.25s ease, background-color 0.4s ease, border-color 0.4s ease, color 0.4s ease;
    }
    .theme-switch:active { transform: scale(0.95); }
    @media (min-width: 640px) {
      .theme-switch { right: 24px; top: 24px; }
    }

    /* Headings & Form Controls */
    .login-heading {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
      font-size: 32px;
      font-weight: 700;
      line-height: 1.08;
      letter-spacing: -0.04em;
    }
    .login-sub {
      margin-top: 10px;
      font-size: 14.5px;
      color: var(--muted);
      line-height: 1.5;
    }
    .login-form { margin-top: 32px; display: flex; flex-direction: column; gap: 16px; }
    .field-label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      color: var(--ink);
    }
    .field-input {
      margin-top: 8px;
      height: 48px;
      width: 100%;
      border-radius: 14px;
      border: 1px solid var(--line);
      background-color: var(--field);
      padding: 0 16px;
      font-size: 14.5px;
      color: var(--ink);
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05) inset;
      outline: none;
      transition: border-color 0.25s ease, box-shadow 0.25s ease, background-color 0.4s ease, color 0.4s ease;
    }
    .field-input::placeholder { color: var(--muted); opacity: 0.65; }
    .field-input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 4px color-mix(in srgb, var(--accent) 20%, transparent);
    }
    .pw-wrap { position: relative; }
    .pw-wrap .field-input { padding-right: 48px; }
    .pw-toggle {
      position: absolute;
      right: 6px;
      top: calc(50% + 4px);
      transform: translateY(-50%);
      width: 36px;
      height: 36px;
      border: none;
      border-radius: 10px;
      background: transparent;
      color: var(--muted);
      display: grid;
      place-items: center;
      cursor: pointer;
      transition: color 0.2s ease;
    }
    .pw-toggle:hover { color: var(--ink); }

    .remember-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 12.5px;
      color: var(--muted);
    }
    .remember-row label {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }
    .remember-row input[type="checkbox"] {
      width: 15px;
      height: 15px;
      accent-color: var(--accent);
      cursor: pointer;
    }

    .submit-btn {
      margin-top: 4px;
      height: 48px;
      width: 100%;
      border: none;
      border-radius: 14px;
      background-color: var(--btn);
      color: var(--btn-ink);
      font-size: 15px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      box-shadow: 0 1px 0 rgba(255, 255, 255, 0.2) inset, 0 1px 2px rgba(0, 0, 0, 0.22), 0 10px 24px -12px rgba(0, 0, 0, 0.5);
      transition: transform 0.25s cubic-bezier(.22, 1, .36, 1), box-shadow 0.3s ease, opacity 0.2s ease;
    }
    .submit-btn:hover {
      box-shadow: 0 1px 0 rgba(255, 255, 255, 0.2) inset, 0 1px 2px rgba(0, 0, 0, 0.22), 0 14px 30px -10px var(--accent);
    }
    .submit-btn:active { transform: scale(0.985); }
    .submit-btn:hover .arrow-ico { transform: translateX(3px); }
    .arrow-ico { transition: transform 0.25s ease; }

    .divider-row {
      margin: 26px 0;
      display: flex;
      align-items: center;
      gap: 12px;
      font-size: 12px;
      color: var(--muted);
    }
    .divider-row span { height: 1px; flex: 1; background-color: var(--line); }

    .demo-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
    }
    .demo-btn {
      height: 44px;
      border-radius: 14px;
      border: 1px solid var(--line);
      background-color: var(--field);
      color: var(--ink);
      font-size: 13.5px;
      font-weight: 500;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
      transition: transform 0.2s ease, border-color 0.25s ease, background-color 0.35s ease;
    }
    .demo-btn:hover { border-color: var(--accent); }
    .demo-btn:active { transform: scale(0.98); }

    .alert-box {
      margin-top: 16px;
      padding: 11px 14px;
      border-radius: 12px;
      font-size: 13px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .alert-error {
      background: rgba(239, 68, 68, 0.12);
      border: 1px solid rgba(239, 68, 68, 0.35);
      color: #f87171;
    }
    #smokeRoot[data-theme="light"] .alert-error { color: #b91c1c; }
    .alert-success {
      background: rgba(34, 197, 94, 0.12);
      border: 1px solid rgba(34, 197, 94, 0.35);
      color: #4ade80;
    }
    #smokeRoot[data-theme="light"] .alert-success { color: #15803d; }

    .login-footer {
      margin-top: 32px;
      text-align: center;
      font-size: 12px;
      color: var(--muted);
    }

    /* Staggered Blur-Rise Entrance Animation */
    @keyframes smokeRise {
      from { opacity: 0; transform: translateY(10px); filter: blur(10px); }
      to { opacity: 1; transform: translateY(0); filter: blur(0); }
    }
    @media (prefers-reduced-motion: reduce) {
      @keyframes smokeRise { from { opacity: 0; } to { opacity: 1; } }
    }
    .rise {
      opacity: 0;
      animation: smokeRise 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .d0 { animation-delay: 0.10s; }
    .d1 { animation-delay: 0.18s; }
    .d2 { animation-delay: 0.24s; }
    .d3 { animation-delay: 0.31s; }
    .d4 { animation-delay: 0.38s; }
    .d5 { animation-delay: 0.45s; }
    .d6 { animation-delay: 0.52s; }
    .d7 { animation-delay: 0.59s; }
    .d8 { animation-delay: 0.66s; }
    .d9 { animation-delay: 0.73s; }
  </style>
</head>

<body>
  <div id="smokeRoot" data-theme="dark">
    <!-- Full-page paper tooth grain -->
    <div aria-hidden="true" class="grain-layer" style="z-index:0; opacity:0.38;"></div>

    <!-- LEFT: Stacked Paper Sheets + Live Interactive Cinépolis WebGL Smoke -->
    <section class="smoke-panel">
      <div aria-hidden="true" class="sheet-back-1"></div>
      <div aria-hidden="true" class="sheet-back-2"></div>
      <div class="smoke-card">
        <canvas id="smokeCanvas" aria-hidden="true"></canvas>
        <div aria-hidden="true" class="grain-layer" style="opacity:0.55; z-index:2;"></div>

        <div class="brand-overlay rise d0">
          <div id="brandLogoDark"><x-cinepolis-logo size="md" /></div>
          <div id="brandLogoLight" style="display:none;"><x-cinepolis-logo :dark="true" size="md" /></div>
        </div>

        <div class="tagline-overlay rise d1">
          <p class="tagline-title">Cinema. More. Together.</p>
          <p class="tagline-sub">Panel manajemen tiket bioskop Cin&eacute;polis &mdash; Reguler, Multi-Studio, VIP Premiere Lounge, Promo, dan Laporan Real-Time.</p>
        </div>
      </div>
    </section>

    <!-- RIGHT: Sign-In Form -->
    <section class="form-panel">
      <button type="button" id="themeToggleBtn" class="theme-switch" aria-label="Ganti tema terang / gelap">
        <i id="themeIcon" data-lucide="moon" style="width:15px;height:15px;"></i>
        <span id="themeLabel">Dark</span>
      </button>

      <div class="form-container">
        <h1 class="login-heading rise d2">Masuk ke Panel Cin&eacute;polis</h1>
        <p class="login-sub rise d3">Silakan login menggunakan akun Admin atau Operator Anda.</p>

        @if(session('success'))
          <div class="alert-box alert-success rise d3">
            <i data-lucide="check-circle-2" style="width:16px;height:16px;flex-shrink:0;"></i>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if($errors->any())
          <div class="alert-box alert-error rise d3">
            <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;"></i>
            <span>{{ $errors->first() }}</span>
          </div>
        @endif

        <form method="POST" action="{{ route('login.submit') }}" id="loginForm" class="login-form">
          @csrf

          <div class="rise d4">
            <label for="inputUsername" class="field-label">Username</label>
            <input id="inputUsername" name="username" type="text" value="{{ old('username') }}"
              required autofocus autocomplete="username" placeholder="Masukkan username (contoh: admin)"
              class="field-input">
          </div>

          <div class="rise d5">
            <label for="inputPassword" class="field-label">Password</label>
            <div class="pw-wrap">
              <input id="inputPassword" name="password" type="password"
                required autocomplete="current-password" placeholder="••••••••"
                class="field-input">
              <button type="button" id="pwToggleBtn" class="pw-toggle" aria-label="Tampilkan password">
                <i id="pwEyeIcon" data-lucide="eye" style="width:18px;height:18px;"></i>
              </button>
            </div>
          </div>

          <div class="remember-row rise d5">
            <label>
              <input type="checkbox" name="remember">
              <span>Ingat sesi saya</span>
            </label>
            <span>Cin&eacute;polis Indonesia</span>
          </div>

          <div class="rise d6">
            <button type="submit" id="submitBtn" class="submit-btn">
              <span id="submitLabel">Masuk Sekarang</span>
              <i id="submitArrow" data-lucide="arrow-right" class="arrow-ico" style="width:16px;height:16px;"></i>
            </button>
          </div>
        </form>

        <div class="divider-row rise d7">
          <span></span>
          Isi cepat akun demo
          <span></span>
        </div>

        <div class="demo-grid rise d8">
          <button type="button" class="demo-btn" onclick="fillLogin('admin','admin123')">
            <i data-lucide="shield" style="width:15px;height:15px;color:var(--accent);"></i>
            <span>Admin</span>
          </button>
          <button type="button" class="demo-btn" onclick="fillLogin('operator','operator123')">
            <i data-lucide="user-check" style="width:15px;height:15px;color:var(--accent);"></i>
            <span>Operator</span>
          </button>
        </div>

        <p class="login-footer rise d9">
          &copy; {{ date('Y') }} Cin&eacute;polis Admin Console &bull; Gerakkan kursor pada panel kiri untuk interaksi asap.
        </p>
      </div>
    </section>
  </div>

  <script src="{{ asset('ruangadmin/vendor/lucide/lucide.min.js') }}"></script>
  <script>
    const root = document.getElementById('smokeRoot');
    let isDark = true;
    let darkTarget = 1;
    let redrawOnce = () => {};

    function refreshIcons() {
      if (typeof lucide !== 'undefined') lucide.createIcons({ attrs: { 'stroke-width': 1.75 } });
    }
    refreshIcons();

    function fillLogin(u, p) {
      document.getElementById('inputUsername').value = u;
      document.getElementById('inputPassword').value = p;
      document.getElementById('inputUsername').focus();
    }

    // Show / Hide Password Toggle
    const pwInput = document.getElementById('inputPassword');
    document.getElementById('pwToggleBtn').addEventListener('click', () => {
      const show = pwInput.type === 'password';
      pwInput.type = show ? 'text' : 'password';
      document.getElementById('pwToggleBtn').innerHTML = show
        ? '<i data-lucide="eye-off" style="width:18px;height:18px;"></i>'
        : '<i data-lucide="eye" style="width:18px;height:18px;"></i>';
      refreshIcons();
    });

    // Loading state on submit
    document.getElementById('loginForm').addEventListener('submit', () => {
      const btn = document.getElementById('submitBtn');
      btn.style.opacity = '0.85';
      document.getElementById('submitLabel').textContent = 'Memproses...';
    });

    // Light / Dark Theme Toggle (smoothly eases WebGL smoke too!)
    document.getElementById('themeToggleBtn').addEventListener('click', () => {
      isDark = !isDark;
      darkTarget = isDark ? 1 : 0;
      root.setAttribute('data-theme', isDark ? 'dark' : 'light');
      document.getElementById('brandLogoDark').style.display = isDark ? 'block' : 'none';
      document.getElementById('brandLogoLight').style.display = isDark ? 'none' : 'block';
      document.getElementById('themeToggleBtn').innerHTML = isDark
        ? '<i data-lucide="moon" style="width:15px;height:15px;"></i><span>Dark</span>'
        : '<i data-lucide="sun" style="width:15px;height:15px;"></i><span>Light</span>';
      refreshIcons();
      redrawOnce();
    });

    /* -----------------------------------------------------------------------
     * Live Interactive WebGL Domain-Warped Smoke Shader (Cinépolis Navy + Gold)
     * --------------------------------------------------------------------- */
    (function initSmokeShader() {
      const canvas = document.getElementById('smokeCanvas');
      const gl = canvas && canvas.getContext('webgl', { antialias: false, alpha: false, depth: false });
      if (!canvas || !gl) return;

      const RENDER_SCALE = 0.4;
      const VERT = 'attribute vec2 a;void main(){gl_Position=vec4(a,0.,1.);}';
      const FRAG = `
        precision highp float;
        uniform vec2 uRes;
        uniform float uTime;
        uniform vec2 uMouse;
        uniform float uDark;

        float hash(vec2 p){ p = fract(p * vec2(234.34, 435.345)); p += dot(p, p + 34.23); return fract(p.x * p.y); }
        float noise(vec2 p){
          vec2 i = floor(p), f = fract(p), u = f * f * (3. - 2. * f);
          return mix(mix(hash(i), hash(i + vec2(1., 0.)), u.x), mix(hash(i + vec2(0., 1.)), hash(i + vec2(1., 1.)), u.x), u.y);
        }
        float fbm(vec2 p){
          float v = 0., a = .5;
          mat2 r = mat2(.8, .6, -.6, .8);
          for (int i = 0; i < 5; i++) { v += a * noise(p); p = r * p * 2.02 + vec2(1.7, 9.2); a *= .5; }
          return v;
        }

        void main(){
          vec2 uv = gl_FragCoord.xy / uRes;
          float ar = uRes.x / uRes.y;
          vec2 p = vec2(uv.x * ar, uv.y) * 1.25;
          float t = uTime * .07;

          // Pointer swirls a gentle eddy into the cinema smoke
          vec2 d = p - vec2(uMouse.x * ar, uMouse.y) * 1.25;
          float k = exp(-dot(d, d) * 1.6);
          p += vec2(-d.y, d.x) * k * .55;

          // Two rounds of domain warping for curling cinema smoke plumes
          vec2 q = vec2(fbm(p + vec2(0., t)), fbm(p + vec2(5.2, 1.3) - t * .8));
          vec2 r = vec2(fbm(p + 3. * q + vec2(1.7, 9.2) + t * 1.2), fbm(p + 3. * q + vec2(8.3, 2.8) - t));
          float f = fbm(p + 2.6 * r + vec2(t * .4, -t * .3));

          float smoke = smoothstep(.3, .85, f);
          smoke *= smoke;
          float wisp = smoothstep(.55, .75, f) * (1. - smoothstep(.75, .95, f));
          float vein = (1. - smoothstep(.0, .045, abs(f - .58))) * smoothstep(.40, .62, r.y);

          // Cinépolis Signature Gold Vein (#F5B700) & Deep Royal Navy Smoke
          vec3 gold = vec3(0.96, 0.72, 0.04);

          // Light Mode: Cinépolis Royal Navy ink-smoke on warm white paper + Gold highlight
          vec3 paper = vec3(0.968, 0.976, 0.988);
          vec3 lit = mix(paper, vec3(0.04, 0.10, 0.29), smoke * .90);
          lit = mix(lit, vec3(0.85, 0.61, 0.02), vein * .78);
          lit += (1. - smoke) * wisp * .04;

          // Dark Mode: Deep Cinépolis Midnight Navy + Luminous Sapphire-Silver Smoke + Glowing Gold Vein
          vec3 night = mix(vec3(0.025, 0.055, 0.145), vec3(0.015, 0.032, 0.095), uv.y);
          vec3 drk = night + vec3(0.32, 0.48, 0.85) * smoke * .68 + vec3(0.75, 0.84, 1.0) * wisp * .12;
          drk += gold * vein * .92;

          vec3 col = mix(lit, drk, uDark);
          col += (hash(gl_FragCoord.xy + fract(t)) - .5) / 255.;
          gl_FragColor = vec4(col, 1.);
        }
      `;

      const compile = (type, src) => {
        const s = gl.createShader(type);
        gl.shaderSource(s, src);
        gl.compileShader(s);
        return s;
      };
      const prog = gl.createProgram();
      gl.attachShader(prog, compile(gl.VERTEX_SHADER, VERT));
      gl.attachShader(prog, compile(gl.FRAGMENT_SHADER, FRAG));
      gl.linkProgram(prog);
      if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) return;
      gl.useProgram(prog);

      gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer());
      gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
      gl.enableVertexAttribArray(0);
      gl.vertexAttribPointer(0, 2, gl.FLOAT, false, 0, 0);

      const uRes = gl.getUniformLocation(prog, 'uRes');
      const uTime = gl.getUniformLocation(prog, 'uTime');
      const uMouse = gl.getUniformLocation(prog, 'uMouse');
      const uDark = gl.getUniformLocation(prog, 'uDark');

      const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
      const start = performance.now();
      const mouse = { x: 0.65, y: 0.45, tx: 0.65, ty: 0.45 };
      let shade = darkTarget;
      let time = 40;
      let raf = 0;
      let last = 0;

      const draw = () => {
        gl.uniform2f(uRes, canvas.width, canvas.height);
        gl.uniform1f(uTime, time);
        gl.uniform2f(uMouse, mouse.x, mouse.y);
        gl.uniform1f(uDark, shade);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
      };

      const loop = (now) => {
        raf = requestAnimationFrame(loop);
        if (now - last < 31) return; // smooth 30fps
        const dt = Math.min((now - last) / 1000, 0.1);
        last = now;
        time = 40 + (now - start) / 1000;
        mouse.x += (mouse.tx - mouse.x) * Math.min(1, dt * 2.2);
        mouse.y += (mouse.ty - mouse.y) * Math.min(1, dt * 2.2);
        shade += (darkTarget - shade) * Math.min(1, dt * 3.5);
        draw();
      };

      const play = () => {
        cancelAnimationFrame(raf);
        if (reduce.matches) draw();
        else raf = requestAnimationFrame(loop);
      };

      redrawOnce = () => {
        if (!reduce.matches) return;
        shade = darkTarget;
        draw();
      };

      canvas.addEventListener('pointermove', (e) => {
        const b = canvas.getBoundingClientRect();
        mouse.tx = (e.clientX - b.left) / b.width;
        mouse.ty = 1 - (e.clientY - b.top) / b.height;
      });

      const ro = new ResizeObserver(() => {
        const s = Math.min(window.devicePixelRatio || 1, 2) * RENDER_SCALE;
        canvas.width = Math.max(1, Math.round(canvas.clientWidth * s));
        canvas.height = Math.max(1, Math.round(canvas.clientHeight * s));
        gl.viewport(0, 0, canvas.width, canvas.height);
        draw();
      });
      ro.observe(canvas);
      reduce.addEventListener('change', play);
      play();
    })();
  </script>
</body>

</html>