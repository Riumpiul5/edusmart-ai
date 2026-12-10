<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — EduSmart AI</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root { --primary: #2563EB; --secondary: #172554; --bg: #F3F4F6; }
    * { box-sizing: border-box; }
    body { margin: 0; min-height: 100vh; background: var(--bg);
           font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
    .auth-split { display: flex; min-height: 100vh; }
    .auth-left {
      flex: 1;
      background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
      color: #fff; padding: 3rem;
      display: flex; flex-direction: column; justify-content: space-between;
      position: relative; overflow: hidden;
    }
    .auth-left::before {
      content: ''; position: absolute; width: 420px; height: 420px;
      border-radius: 50%; background: rgba(255,255,255,.08);
      top: -120px; right: -120px;
    }
    .auth-left::after {
      content: ''; position: absolute; width: 320px; height: 320px;
      border-radius: 50%; background: rgba(255,255,255,.05);
      bottom: -120px; left: -80px;
    }
    .brand-logo { font-size: 1.75rem; font-weight: 800; letter-spacing: -.5px;
                  position: relative; z-index: 1; }
    .brand-logo i { color: #93c5fd; }
    .tagline { font-size: 1.5rem; font-weight: 600; line-height: 1.4;
               position: relative; z-index: 1; }
    .features { list-style: none; padding: 0; position: relative; z-index: 1; }
    .features li { padding: .5rem 0; display: flex; align-items: center; gap: .75rem; }
    .features li i { color: #93c5fd; font-size: 1.1rem; }
    .auth-right { flex: 1; display: flex; align-items: center;
                  justify-content: center; padding: 2rem; }
    .login-card { width: 100%; max-width: 420px; background: #fff;
                  border-radius: 1rem; padding: 2.5rem 2rem;
                  box-shadow: 0 10px 40px rgba(23, 37, 84, .08); }
    .login-card h2 { font-weight: 700; color: var(--secondary); }
    .form-control { border-radius: .5rem; padding: .75rem 1rem;
                    border: 1px solid #e5e7eb; }
    .form-control:focus { border-color: var(--primary);
                          box-shadow: 0 0 0 .2rem rgba(37,99,235,.15); }
    .btn-primary { background: var(--primary); border-color: var(--primary);
                   border-radius: .5rem; padding: .75rem; font-weight: 600; }
    .btn-primary:hover { background: #1d4ed8; border-color: #1d4ed8; }
    .input-group-text { background: #fff; border-right: 0;
                        border-radius: .5rem 0 0 .5rem; color: #9ca3af; }
    .input-group .form-control { border-left: 0; }
    .icon-box { width: 56px; height: 56px; background: #eff6ff;
                border-radius: 1rem; color: var(--primary); font-size: 1.5rem; }
    @media (max-width: 991px) {
      .auth-split { flex-direction: column; }
      .auth-left { padding: 2rem; }
      .tagline { font-size: 1.25rem; }
    }
  </style>
</head>
<body>
  <div class="auth-split">
    <div class="auth-left">
      <div>
        <div class="brand-logo mb-5">
          <i class="bi bi-mortarboard-fill"></i> EduSmart AI
        </div>
        <p class="tagline mb-4">Belajar Lebih Mudah,<br>Cerdas Bersama AI.</p>
        <ul class="features">
          <li><i class="bi bi-check-circle-fill"></i> Materi pembelajaran terstruktur</li>
          <li><i class="bi bi-check-circle-fill"></i> Quiz interaktif dengan timer</li>
          <li><i class="bi bi-check-circle-fill"></i> Leaderboard nilai siswa</li>
          <li><i class="bi bi-check-circle-fill"></i> Asisten belajar EduBot AI</li>
        </ul>
      </div>
      <small style="opacity:.7; position:relative; z-index:1;">
        &copy; {{ date('Y') }} EduSmart AI — UKK SMK
      </small>
    </div>

    <div class="auth-right">
      <div class="login-card">
        <div class="text-center mb-4">
          <div class="icon-box d-inline-flex align-items-center justify-content-center mb-3">
            <i class="bi bi-shield-lock-fill"></i>
          </div>
          <h2 class="h4 mb-1">Selamat Datang</h2>
          <p class="text-muted small mb-0">Masuk untuk melanjutkan ke EduSmart AI</p>
        </div>

        @if (session('status'))
          <div class="alert alert-success small py-2">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger small py-2">
            @foreach ($errors->all() as $e)
              <div><i class="bi bi-exclamation-circle me-1"></i>{{ $e }}</div>
            @endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" autocomplete="on">
          @csrf

          <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" name="email" id="email"
                     class="form-control @error('email') is-invalid @enderror"
                     value="{{ old('email') }}"
                     placeholder="nama@edusmart.test"
                     required autofocus autocomplete="username">
            </div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" name="password" id="password"
                     class="form-control @error('password') is-invalid @enderror"
                     placeholder="Masukkan password"
                     required autocomplete="current-password">
              <button type="button" class="btn btn-outline-secondary"
                      id="togglePassword"
                      style="border-radius:0 .5rem .5rem 0;border-color:#e5e7eb;color:#9ca3af;">
                <i class="bi bi-eye" id="toggleIcon"></i>
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember"
                     {{ old('remember') ? 'checked' : '' }}>
              <label class="form-check-label small" for="remember">Ingat saya</label>
            </div>
          </div>

          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
          </button>
        </form>

        <div class="mt-4 p-3 rounded" style="background:#f9fafb; font-size:.8rem;">
          <div class="fw-semibold mb-1 text-secondary">
            <i class="bi bi-info-circle me-1"></i>Akun demo:
          </div>
          <div>Admin: <code>admin@edusmart.test</code></div>
          <div>Guru: <code>guru1@edusmart.test</code></div>
          <div>Siswa: <code>siswa1@edusmart.test</code></div>
          <div class="text-muted mt-1">Password: <code>password</code></div>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('togglePassword').addEventListener('click', function () {
      const pwd = document.getElementById('password');
      const icon = document.getElementById('toggleIcon');
      if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
      } else {
        pwd.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
      }
    });
  </script>
</body>
</html>