<x-guest-layout>
  <div class="cosmic-card">
    <div class="login-header">
      <div class="planet-icon">
        <div class="planet-circle"></div>
        <div class="planet-ring"></div>
        <div class="mini-moon"></div>
      </div>
      <h1 class="login-title">Sitarasa</h1>
      <p class="login-subtitle">Sistem Informasi • Sukoharjo Utara 1</p>
      <span class="version-tag">versi 2.1</span>
    </div>

    <!-- Session Status -->
    @if (session('status'))
    <div class="status-message">
      {{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="form-group">
        <input id="id_user" type="text" class="form-input {{ $errors->has('id_user') ? 'error' : '' }}" name="id_user"
          value="{{ old('id_user') }}" required autofocus>
        <label for="id_user" class="form-label">Email atau Username</label>
        <div class="input-hologram"></div>
        @error('id_user')
        <div class="error-message">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-group">
        <input id="password" type="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}"
          name="password" required>
        <label for="password" class="form-label">Kata Sandi</label>
        <div class="input-hologram"></div>
        @error('password')
        <div class="error-message">{{ $message }}</div>
        @enderror
      </div>

      <div class="form-options">
        <div class="remember-me">
          <input type="checkbox" id="remember_me" name="remember">
          <label for="remember_me">Ingat saya</label>
        </div>

        @if (Route::has('password.request'))
        <a href="{{ route('password.request') }}" class="forgot-password">
          Lupa Kata Sandi?
        </a>
        @endif
      </div>

      <button type="submit" class="cosmic-btn" id="loginBtn">
        Masuk
        <div class="btn-particles" id="btnParticles"></div>
      </button>
    </form>

    <div class="register-link">
      Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
    </div>
  </div>

  <style>
    .login-header {
      text-align: center;
      margin-bottom: 30px;
      position: relative;
    }

    .login-title {
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 10px;
      color: var(--text-color);
      text-shadow: 0 0 10px rgba(100, 255, 218, 0.5);
      transition: color 0.5s ease, text-shadow 0.5s ease;
    }

    .day-mode .login-title {
      text-shadow: 0 0 10px rgba(2, 132, 199, 0.5);
    }

    .login-subtitle {
      font-size: 14px;
      color: var(--text-secondary);
      margin-bottom: 5px;
      transition: color 0.5s ease;
    }

    /* Animated planet icon */
    .planet-icon {
      position: relative;
      width: 60px;
      height: 60px;
      margin: 0 auto 15px;
    }

    .planet-circle {
      position: absolute;
      width: 40px;
      height: 40px;
      background: radial-gradient(circle at 30% 30%, var(--accent-color), #0d9488);
      border-radius: 50%;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      box-shadow: 0 0 15px rgba(100, 255, 218, 0.7);
      transition: background 0.5s ease, box-shadow 0.5s ease;
    }

    .day-mode .planet-circle {
      background: radial-gradient(circle at 30% 30%, var(--accent-color), #0369a1);
      box-shadow: 0 0 15px rgba(2, 132, 199, 0.7);
    }

    .planet-ring {
      position: absolute;
      width: 60px;
      height: 20px;
      border: 2px solid rgba(100, 255, 218, 0.5);
      border-radius: 50%;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotateX(75deg);
      box-shadow: 0 0 10px rgba(100, 255, 218, 0.3);
      animation: rotate-ring 10s linear infinite;
      transition: border-color 0.5s ease, box-shadow 0.5s ease;
    }

    .day-mode .planet-ring {
      border-color: rgba(2, 132, 199, 0.5);
      box-shadow: 0 0 10px rgba(2, 132, 199, 0.3);
    }

    .reduced-animations .planet-ring {
      animation-duration: 30s;
    }

    @keyframes rotate-ring {
      0% {
        transform: translate(-50%, -50%) rotateX(75deg) rotateZ(0deg);
      }

      100% {
        transform: translate(-50%, -50%) rotateX(75deg) rotateZ(360deg);
      }
    }

    .mini-moon {
      position: absolute;
      width: 8px;
      height: 8px;
      background-color: rgba(255, 255, 255, 0.7);
      border-radius: 50%;
      top: 0;
      left: 50%;
      transform: translateX(-50%);
      box-shadow: 0 0 5px rgba(255, 255, 255, 0.5);
      animation: orbit-moon 5s linear infinite;
    }

    .day-mode .mini-moon {
      background-color: #f59e0b;
      box-shadow: 0 0 5px rgba(245, 158, 11, 0.5);
    }

    .reduced-animations .mini-moon {
      animation-duration: 10s;
    }

    @keyframes orbit-moon {
      0% {
        transform: translateX(-50%) rotate(0deg) translateY(-30px) rotate(0deg);
      }

      100% {
        transform: translateX(-50%) rotate(360deg) translateY(-30px) rotate(-360deg);
      }
    }

    /* Form elements */
    .form-group {
      position: relative;
      margin-bottom: 24px;
    }

    .form-input {
      width: 100%;
      padding: 12px 15px;
      background: rgba(0, 0, 0, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 8px;
      color: var(--text-color);
      font-size: 16px;
      transition: all 0.3s ease;
    }

    .day-mode .form-input {
      background: rgba(255, 255, 255, 0.2);
      border: 1px solid rgba(15, 23, 42, 0.1);
    }

    .form-input:focus {
      outline: none;
      border-color: var(--accent-color);
      box-shadow: 0 0 15px rgba(var(--accent-color), 0.3);
    }

    .form-input.error {
      border-color: #ef4444;
      box-shadow: 0 0 15px rgba(239, 68, 68, 0.3);
    }

    .form-label {
      position: absolute;
      top: -10px;
      left: 10px;
      background: var(--card-bg);
      padding: 0 8px;
      font-size: 12px;
      color: var(--text-secondary);
      border-radius: 4px;
      transition: all 0.3s ease;
    }

    .form-input:focus+.form-label {
      color: var(--accent-color);
    }

    .error-message {
      font-size: 12px;
      color: #ef4444;
      margin-top: 6px;
    }

    .status-message {
      background-color: rgba(var(--accent-color), 0.1);
      color: var(--accent-color);
      padding: 10px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-size: 14px;
      text-align: center;
    }

    /* Holographic effect on input focus */
    .input-hologram {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      opacity: 0;
      background: linear-gradient(90deg,
          rgba(100, 255, 218, 0) 0%,
          rgba(100, 255, 218, 0.1) 25%,
          rgba(100, 255, 218, 0.1) 75%,
          rgba(100, 255, 218, 0) 100%);
      animation: hologram-move 1.5s ease-in-out infinite;
      transition: opacity 0.3s ease, background 0.5s ease;
    }

    .reduced-animations .input-hologram {
      display: none;
    }

    .day-mode .input-hologram {
      background: linear-gradient(90deg,
          rgba(2, 132, 199, 0) 0%,
          rgba(2, 132, 199, 0.1) 25%,
          rgba(2, 132, 199, 0.1) 75%,
          rgba(2, 132, 199, 0) 100%);
    }

    .form-input:focus~.input-hologram {
      opacity: 1;
    }

    @keyframes hologram-move {
      0% {
        transform: translateX(-100%);
      }

      100% {
        transform: translateX(100%);
      }
    }

    /* Submit button */
    .cosmic-btn {
      position: relative;
      width: 100%;
      padding: 12px 20px;
      background: var(--accent-gradient);
      color: var(--night-bg-from);
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      overflow: hidden;
      transition: all 0.3s ease;
      box-shadow: 0 0 15px rgba(var(--accent-color), 0.5);
    }

    .day-mode .cosmic-btn {
      color: white;
    }

    .cosmic-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 20px rgba(var(--accent-color), 0.7);
    }

    .cosmic-btn:active {
      transform: translateY(1px);
    }

    .btn-particles {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      pointer-events: none;
    }

    .btn-particle {
      position: absolute;
      display: block;
      width: 4px;
      height: 4px;
      background-color: rgba(255, 255, 255, 0.8);
      border-radius: 50%;
      animation: particle-fly 0.6s linear forwards;
      opacity: 0;
    }

    @keyframes particle-fly {
      0% {
        transform: translateY(20px);
        opacity: 0;
      }

      50% {
        opacity: 1;
      }

      100% {
        transform: translateY(-40px) scale(0);
        opacity: 0;
      }
    }

    /* Remember me & Forgot password */
    .form-options {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      font-size: 14px;
    }

    .remember-me {
      display: flex;
      align-items: center;
    }

    .remember-me input {
      margin-right: 8px;
      appearance: none;
      width: 16px;
      height: 16px;
      border: 1px solid rgba(255, 255, 255, 0.3);
      border-radius: 4px;
      background-color: transparent;
      position: relative;
      cursor: pointer;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .day-mode .remember-me input {
      border-color: rgba(15, 23, 42, 0.3);
    }

    .remember-me input:checked {
      background-color: var(--accent-color);
      border-color: var(--accent-color);
    }

    .remember-me input:checked::before {
      content: '✓';
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      font-size: 10px;
      color: var(--night-bg-from);
    }

    .day-mode .remember-me input:checked::before {
      color: white;
    }

    .remember-me label {
      color: var(--text-secondary);
      transition: color 0.3s ease;
    }

    .forgot-password {
      color: var(--text-secondary);
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .forgot-password:hover {
      color: var(--accent-color);
    }

    /* Register link */
    .register-link {
      display: block;
      text-align: center;
      margin-top: 25px;
      color: var(--text-secondary);
      font-size: 14px;
      transition: color 0.3s ease;
    }

    .register-link a {
      color: var(--accent-color);
      text-decoration: none;
      font-weight: 600;
      position: relative;
      transition: all 0.3s ease;
    }

    .register-link a::after {
      content: '';
      position: absolute;
      width: 100%;
      height: 1px;
      bottom: -2px;
      left: 0;
      background-color: var(--accent-color);
      transform: scaleX(0);
      transform-origin: right;
      transition: transform 0.3s ease, background-color 0.5s ease;
    }

    .register-link a:hover::after {
      transform: scaleX(1);
      transform-origin: left;
    }
  </style>
</x-guest-layout>