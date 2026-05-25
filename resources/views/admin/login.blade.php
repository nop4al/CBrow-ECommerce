<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — ChipsBrow</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pages.css') }}">
  <style>
    .admin-login-gate {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .admin-login-card {
      background: var(--bg-card);
      border: 1px solid var(--border);
      border-radius: var(--radius-lg);
      padding: 48px 40px;
      max-width: 420px;
      width: 100%;
      text-align: center;
    }
    .admin-login-card .nav-logo {
      font-size: 1.8rem;
      margin-bottom: 8px;
      display: inline-block;
    }
    .admin-login-subtitle {
      color: var(--text-muted);
      font-size: 0.85rem;
      margin-bottom: 32px;
    }
    .admin-login-card .form-field {
      text-align: left;
      margin-bottom: 20px;
    }
    .admin-login-card .form-field label {
      display: block;
      font-size: 0.8rem;
      color: var(--text-secondary);
      margin-bottom: 6px;
      font-weight: 500;
    }
    .admin-login-card .form-field input {
      width: 100%;
      padding: 12px 16px;
      background: var(--bg-secondary);
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      color: var(--text-primary);
      font-family: var(--font-body);
      font-size: 0.95rem;
      transition: border-color var(--transition-fast);
      box-sizing: border-box;
    }
    .admin-login-card .form-field input:focus {
      outline: none;
      border-color: var(--accent);
    }
    .admin-login-error {
      color: #e05555;
      font-size: 0.82rem;
      margin-bottom: 16px;
      background: rgba(224, 85, 85, 0.1);
      border: 1px solid rgba(224, 85, 85, 0.25);
      padding: 10px 14px;
      border-radius: var(--radius-sm);
    }
    .admin-login-btn {
      width: 100%;
      padding: 14px;
      background: var(--accent);
      color: var(--bg-primary);
      border: none;
      border-radius: var(--radius-sm);
      font-family: var(--font-body);
      font-size: 0.95rem;
      font-weight: 600;
      cursor: pointer;
      transition: background var(--transition-fast), transform var(--transition-fast);
    }
    .admin-login-btn:hover {
      background: var(--accent-light);
      transform: translateY(-1px);
    }
  </style>
</head>
<body>
  <div class="admin-login-gate">
    <div class="admin-login-card">
      <a href="{{ route('home') }}" class="nav-logo">Chips<span>Brow</span></a>
      <p class="admin-login-subtitle">Admin Dashboard</p>

      @if($errors->has('login'))
      <div class="admin-login-error">{{ $errors->first('login') }}</div>
      @endif

      <form action="{{ route('admin.authenticate') }}" method="POST" autocomplete="off">
        @csrf
        <div class="form-field">
          <label for="adminUser">Username</label>
          <input type="text" id="adminUser" name="username" placeholder="Masukkan username admin" required autofocus>
        </div>
        <div class="form-field">
          <label for="adminPass">Password</label>
          <input type="password" id="adminPass" name="password" placeholder="Masukkan password admin" required>
        </div>
        <button type="submit" class="admin-login-btn">Masuk ke Dashboard</button>
      </form>
    </div>
  </div>
</body>
</html>
