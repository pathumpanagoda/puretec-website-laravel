<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Puretec</title>

  <link rel="icon" href="{{ asset('assets/logo.png') }}" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/globals.css') }}">
  <link rel="stylesheet" href="{{ asset('css/components.css') }}">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<div class="admin-login-page">
  <div class="admin-login-card">
    <div class="admin-login-header">
      <img src="{{ asset('assets/logo.png') }}" alt="Puretec Logo" class="admin-login-logo">
      <h1 class="admin-login-title">PURETEC</h1>
      <p class="admin-login-subtitle">Admin Portal Login</p>
    </div>

    @if($errors->any())
      <div style="background: rgba(255,68,68,0.1); color: #ff6666; padding: 12px; border: 1px solid rgba(255,68,68,0.2); border-radius: 8px; margin-bottom: 24px; text-align: center; font-size: 0.85rem;">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}" class="admin-login-form">
      @csrf
      <div class="admin-login-field">
        <label class="input-label">Username</label>
        <input type="text" name="username" class="input-field" placeholder="Enter username" value="{{ old('username') }}" required autofocus>
      </div>

      <div class="admin-login-field">
        <label class="input-label">Password</label>
        <input type="password" name="password" class="input-field" placeholder="Enter password" required>
      </div>

      <button type="submit" class="btn btn-gold admin-login-submit">Sign In to Dashboard</button>
    </form>

    <div class="admin-login-footer">
      Secure access for authorized personnel only.
    </div>
  </div>
</div>

</body>
</html>
