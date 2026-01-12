<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Page Not Found - Toonga</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root{
      --accent: #f3b93a;
      --accent-strong: #fbbf24;
      --bg: #000000;
      --ease: cubic-bezier(.21,.96,.35,1);
    }
    *{
      box-sizing:border-box;
      margin:0;
      padding:0;
      font-family:'Plus Jakarta Sans', system-ui, sans-serif;
    }
    body{
      background:#000000;
      color:#e8eef1;
      min-height:100vh;
      display:flex;
      align-items:center;
      justify-content:center;
      padding:20px;
    }
    .error-container{
      max-width:600px;
      width:100%;
      text-align:center;
      padding:40px 20px;
    }
    .error-icon{
      width:120px;
      height:120px;
      margin:0 auto 30px;
      border-radius:50%;
      background:radial-gradient(circle at 30% 30%, rgba(243,185,58,0.2), transparent 70%);
      border:2px solid rgba(243,185,58,0.3);
      display:flex;
      align-items:center;
      justify-content:center;
      font-size:48px;
      color:var(--accent);
      animation:pulse 2s infinite;
    }
    @keyframes pulse{
      0%,100%{ transform:scale(1); opacity:1; }
      50%{ transform:scale(1.05); opacity:0.8; }
    }
    .error-code{
      font-size:72px;
      font-weight:800;
      background:linear-gradient(135deg, #fef3c7, var(--accent-strong));
      -webkit-background-clip:text;
      -webkit-text-fill-color:transparent;
      background-clip:text;
      margin-bottom:10px;
      line-height:1;
    }
    .error-title{
      font-size:24px;
      font-weight:700;
      color:#f9fafb;
      margin-bottom:12px;
    }
    .error-message{
      font-size:15px;
      color:#9ca3af;
      margin-bottom:30px;
      line-height:1.6;
    }
    .error-actions{
      display:flex;
      gap:12px;
      justify-content:center;
      flex-wrap:wrap;
    }
    .btn{
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:12px 24px;
      border-radius:12px;
      font-size:14px;
      font-weight:600;
      text-decoration:none;
      transition:all 0.22s var(--ease);
      border:1px solid transparent;
    }
    .btn-primary{
      background:linear-gradient(135deg, var(--accent), var(--accent-strong));
      color:#111;
      box-shadow:0 10px 30px rgba(243,185,58,0.3);
    }
    .btn-primary:hover{
      transform:translateY(-2px);
      box-shadow:0 14px 40px rgba(243,185,58,0.4);
    }
    .btn-secondary{
      background:#020617;
      color:#e5e7eb;
      border-color:rgba(148,163,184,0.4);
    }
    .btn-secondary:hover{
      background:#0f1419;
      border-color:rgba(243,185,58,0.6);
      color:var(--accent);
    }
    @media (max-width:480px){
      .error-code{ font-size:56px; }
      .error-title{ font-size:20px; }
      .error-actions{ flex-direction:column; }
      .btn{ width:100%; justify-content:center; }
    }
  </style>
</head>
<body>
  <div class="error-container">
    <div class="error-icon">
      <i class="fas fa-search"></i>
    </div>
    <div class="error-code">404</div>
    <h1 class="error-title">Page Not Found</h1>
    <p class="error-message">
      The page you're looking for doesn't exist or has been moved. 
      Let's get you back on track.
    </p>
    <div class="error-actions">
      <a href="/" class="btn btn-primary">
        <i class="fas fa-home"></i>
        Go Home
      </a>
      <a href="javascript:history.back()" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i>
        Go Back
      </a>
    </div>
  </div>
</body>
</html>
