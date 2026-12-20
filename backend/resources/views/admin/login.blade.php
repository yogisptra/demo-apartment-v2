<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login &mdash; Two Sudirman Private Residences</title>
  <link rel="icon" type="image/svg+xml" href="/assets/images/logo-bronze.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background: #06080d;
      color: #f0ece1;
      font-family: 'Plus Jakarta Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 16px;
      position: relative;
      overflow-x: hidden;
      overflow-y: auto;
    }
    .ambient-wrap {
      position: fixed;
      inset: 0;
      overflow: hidden;
      pointer-events: none;
      z-index: 0;
    }
    .ambient-glow {
      position: absolute;
      width: 450px;
      height: 450px;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(197, 168, 128, 0.15) 0%, rgba(6, 8, 13, 0) 70%);
      pointer-events: none;
    }
    .ambient-1 { top: -100px; right: -100px; }
    .ambient-2 { bottom: -100px; left: -100px; }

    .login-card {
      position: relative;
      z-index: 10;
      width: 100%;
      max-width: 420px;
      background: #0d111a;
      border: 1px solid rgba(197, 168, 128, 0.25);
      border-radius: 16px;
      padding: 40px 32px;
      box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8), 0 0 40px rgba(197, 168, 128, 0.08);
      backdrop-filter: blur(16px);
    }
    .login-brand {
      text-align: center;
      margin-bottom: 32px;
    }
    .login-brand img {
      height: 52px;
      margin-bottom: 14px;
    }
    .brand-title {
      font-family: 'Cinzel', serif;
      font-size: 18px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: #ffffff;
    }
    .brand-sub {
      font-size: 10px;
      letter-spacing: 0.3em;
      text-transform: uppercase;
      color: #c5a880;
      margin-top: 3px;
    }
    .form-group {
      margin-bottom: 20px;
    }
    .form-label {
      display: block;
      font-size: 11px;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: #c5a880;
      font-weight: 600;
      margin-bottom: 8px;
    }
    .form-input {
      width: 100%;
      background: #07090e;
      border: 1px solid rgba(197, 168, 128, 0.3);
      border-radius: 8px;
      padding: 13px 16px;
      color: #ffffff;
      font-size: 14px;
      transition: all 0.2s;
    }
    .form-input:focus {
      outline: none;
      border-color: #c5a880;
      box-shadow: 0 0 15px rgba(197, 168, 128, 0.2);
    }
    .error-msg {
      color: #ef4444;
      font-size: 12px;
      margin-top: 6px;
    }
    .btn-login {
      width: 100%;
      background: linear-gradient(135deg, #c5a880, #8a7250);
      color: #06080d;
      border: none;
      padding: 14px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      cursor: pointer;
      margin-top: 10px;
      transition: all 0.3s;
    }
    .btn-login:hover {
      filter: brightness(1.15);
      box-shadow: 0 6px 20px rgba(197, 168, 128, 0.3);
    }
    .login-footer {
      text-align: center;
      margin-top: 24px;
      font-size: 11px;
      color: #6b7280;
    }
    @media (max-width: 480px) {
      .login-card { padding: 28px 20px; border-radius: 14px; }
      .login-brand { margin-bottom: 24px; }
      .login-brand img { height: 42px; margin-bottom: 10px; }
      .brand-title { font-size: 16px; letter-spacing: 0.14em; }
      .form-input { font-size: 16px; padding: 12px 14px; }
    }
  </style>
</head>
<body>
  <div class="ambient-wrap">
    <div class="ambient-glow ambient-1"></div>
    <div class="ambient-glow ambient-2"></div>
  </div>

  <div class="login-card">
    <div class="login-brand">
      <img src="/assets/images/logo-bronze.svg" alt="Two Sudirman">
      <h1 class="brand-title">Two Sudirman</h1>
      <p class="brand-sub">Executive CMS Portal</p>
    </div>

    @if ($errors->any())
      <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5; padding: 12px; border-radius: 8px; font-size: 13px; margin-bottom: 20px;">
        {{ $errors->first() }}
      </div>
    @endif

    <form action="{{ route('admin.login.submit') }}" method="POST">
      @csrf
      <div class="form-group">
        <label class="form-label">Email Administrator</label>
        <input type="email" name="email" value="{{ old('email', 'superadmin@admin.com') }}" class="form-input" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-input" placeholder="••••••••" required>
      </div>

      <button type="submit" class="btn-login">Sign In to Dashboard</button>
    </form>

    <div class="login-footer">
      &copy; 2026 Two Sudirman Private Residences. All rights reserved.
    </div>
  </div>
</body>
</html>
