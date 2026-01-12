<!doctype html> 
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sign In - Toonga</title>

  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">

  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    :root{
      --bg: #000000;
      --bg-elevated: #070911;
      --bg-deep: #030307;
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --accent-glow: rgba(243,185,58,0.38);
      --muted: #8b93a0;
      --error: #f87171;
      --ease: cubic-bezier(.21,.96,.35,1);
      --trans: 220ms var(--ease);
    }

    *{
      box-sizing:border-box;
      margin:0;
      padding:0;
      font-family:'Plus Jakarta Sans', system-ui, sans-serif;
    }

    html,body{
      height:100%;
      width:100%;
      background:#000000;
      color:#e8eef1;
      overflow-x:hidden;
      -webkit-font-smoothing:antialiased;
    }

    .login-container{
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:20px;
    }

    .login-card{
      width:100%;
      max-width:420px;
      background:#020617;
      border:1px solid rgba(148,163,184,0.3);
      border-radius:18px;
      padding:32px 24px;
      box-shadow:0 20px 60px rgba(0,0,0,0.9);
    }

    .logo-section{
      text-align:center;
      margin-bottom:32px;
    }

    .logo-section img{
      width:60px;
      height:60px;
      border-radius:14px;
      margin-bottom:12px;
    }

    .logo-title{
      font-size:24px;
      font-weight:800;
      background:linear-gradient(135deg, #fef3c7, var(--accent-strong));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      margin-bottom:4px;
    }

    .logo-subtitle{
      font-size:13px;
      color:var(--muted);
    }

    .form-group{
      margin-bottom:18px;
    }

    .form-label{
      display:block;
      font-size:13px;
      font-weight:600;
      color:#e5e7eb;
      margin-bottom:6px;
    }

    .form-input{
      width:100%;
      padding:12px 14px;
      border-radius:12px;
      border:1px solid rgba(148,163,184,0.4);
      background:rgba(255,255,255,0.03);
      color:#fff;
      font-size:14px;
      outline:none;
      transition:all var(--trans);
    }

    .form-input:focus{
      border-color:var(--accent);
      box-shadow:0 0 0 3px rgba(243,185,58,0.1);
    }

    .form-input::placeholder{
      color:#6b7280;
    }

    .form-row{
      display:flex;
      align-items:center;
      justify-content:space-between;
      margin-bottom:20px;
      font-size:13px;
    }

    .checkbox-label{
      display:inline-flex;
      align-items:center;
      gap:6px;
      color:#9ca3af;
      cursor:pointer;
    }

    .checkbox-label input{
      width:16px;
      height:16px;
      border-radius:4px;
      cursor:pointer;
    }

    .forgot-link{
      color:var(--accent);
      text-decoration:none;
      font-weight:500;
    }

    .forgot-link:hover{
      text-decoration:underline;
    }

    .submit-btn{
      width:100%;
      padding:13px;
      border-radius:12px;
      border:1px solid rgba(15,23,42,0.8);
      background:linear-gradient(135deg, var(--accent), var(--accent-strong));
      color:#111;
      font-size:14px;
      font-weight:700;
      cursor:pointer;
      display:flex;
      align-items:center;
      justify-content:center;
      gap:8px;
      transition:all var(--trans);
      box-shadow:0 10px 30px rgba(243,185,58,0.3);
    }

    .submit-btn:hover{
      transform:translateY(-2px);
      box-shadow:0 14px 40px rgba(243,185,58,0.4);
    }

    .submit-btn:disabled{
      opacity:0.6;
      cursor:not-allowed;
    }

    .spinner{
      display:none;
      width:18px;
      height:18px;
      border:2px solid rgba(0,0,0,0.3);
      border-top-color:#111;
      border-radius:50%;
      animation:spin 0.8s linear infinite;
    }

    .spinner.active{
      display:block;
    }

    @keyframes spin{
      to{ transform:rotate(360deg); }
    }

    .divider{
      display:flex;
      align-items:center;
      gap:12px;
      margin:24px 0;
    }

    .divider-line{
      flex:1;
      height:1px;
      background:rgba(148,163,184,0.2);
    }

    .divider-text{
      font-size:12px;
      color:#6b7280;
    }

    .google-btn{
      width:100%;
      padding:12px;
      border-radius:12px;
      border:1px solid rgba(148,163,184,0.4);
      background:#fff;
      color:#1f2937;
      font-size:14px;
      font-weight:600;
      cursor:pointer;
      display:flex;
      align-items:center;
      justify-content:center;
      gap:10px;
      transition:all var(--trans);
      text-decoration:none;
    }

    .google-btn:hover{
      background:#f9fafb;
      border-color:rgba(148,163,184,0.6);
    }

    .google-icon{
      width:20px;
      height:20px;
    }

    .register-link{
      text-align:center;
      margin-top:24px;
      font-size:13px;
      color:#9ca3af;
    }

    .register-link a{
      color:var(--accent);
      text-decoration:none;
      font-weight:600;
    }

    .register-link a:hover{
      text-decoration:underline;
    }

    .error-message{
      padding:12px;
      margin-bottom:20px;
      border-radius:10px;
      background:rgba(239,68,68,0.1);
      border:1px solid rgba(239,68,68,0.3);
      color:#fca5a5;
      font-size:13px;
      display:flex;
      align-items:center;
      gap:8px;
    }

    @media (max-width:480px){
      .login-card{
        padding:28px 20px;
      }
    }
  </style>
</head>

<body>
  <div class="login-container">
    <div class="login-card">
      <div class="logo-section">
        <img src="{{ asset('image/logo.png') }}" alt="Toonga">
        <div class="logo-title">TOONGA</div>
        <div class="logo-subtitle">Sign in to your account</div>
      </div>

      @if($errors->any())
        <div class="error-message">
          <i class="fas fa-exclamation-circle"></i>
          <span>{{ $errors->first() }}</span>
        </div>
      @endif

      <form id="loginForm" method="POST" action="{{ route('login.submit') }}">
        @csrf
        
        <div class="form-group">
          <label class="form-label" for="email">Email or Username</label>
          <input 
            id="email"
            name="email" 
            type="text"
            value="{{ old('email') }}" 
            autocomplete="email" 
            required 
            class="form-input"
            placeholder="Enter your email"
          />
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Password</label>
          <input 
            id="password"
            name="password" 
            type="password" 
            autocomplete="current-password" 
            required 
            class="form-input"
            placeholder="Enter your password"
          />
        </div>

        <div class="form-row">
          <label class="checkbox-label">
            <input name="remember" type="checkbox">
            <span>Remember me</span>
          </label>
          <a href="/forgot-password" class="forgot-link">Forgot password?</a>
        </div>

        <button id="loginBtn" type="submit" class="submit-btn">
          <span id="btnText">Sign in</span>
          <span id="loginSpinner" class="spinner"></span>
        </button>
      </form>

      <div class="divider">
        <div class="divider-line"></div>
        <span class="divider-text">or</span>
        <div class="divider-line"></div>
      </div>

      <a href="/auth/google" class="google-btn">
        <svg class="google-icon" viewBox="0 0 24 24" aria-hidden="true">
          <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
          <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
          <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
          <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
        </svg>
        <span>Sign in with Google</span>
      </a>

      <div class="register-link">
        Don't have an account? <a href="/register">Sign up</a>
      </div>
    </div>
  </div>

  <script>
    (function(){
      const form = document.getElementById('loginForm');
      const btn = document.getElementById('loginBtn');
      const btnText = document.getElementById('btnText');
      const spinner = document.getElementById('loginSpinner');
      
      if(form){
        form.addEventListener('submit', function(){
          if(btn){ 
            btn.disabled = true; 
            btnText.textContent = 'Signing in...';
          }
          if(spinner){ 
            spinner.classList.add('active'); 
          }
        });
      }
    })();
  </script>
</body>
</html>
