<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sign in - Toonga</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="antialiased bg-black">
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-6xl grid grid-cols-1 md:grid-cols-2 rounded-2xl overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.6)] border border-neutral-800 bg-neutral-900">
      <!-- Left: Illustration + copy with brand accent (amber) -->
      <div class="hidden md:flex items-center justify-center bg-neutral-950 p-10 relative">
        <!-- subtle glow -->
        <div class="absolute -z-10 inset-0 opacity-40" style="background: radial-gradient(600px 280px at 30% 30%, rgba(245,197,24,0.25), transparent), radial-gradient(400px 200px at 80% 70%, rgba(245,197,24,0.15), transparent);"></div>
        <div class="max-w-md text-left">
          <!-- add login image here Form public/image/login.png -->
          <div class="mb-8 flex justify-center">
            <img src="{{ asset('image/login.png') }}" alt="Toonga Login" class="w-full max-w-sm h-auto rounded-lg">
          </div>
          <h3 class="tracking-widest text-xs text-neutral-400 mb-2">SAVE WHILE SPENDING</h3>
          <h2 class="text-3xl md:text-4xl font-bold text-white">Elevate your <span class="text-amber-400">moments</span></h2>
          <p class="mt-3 text-neutral-300">Toonga is your gateway to an elevated lifestyle filled with flavor, rhythm, and connection.</p>
          <div class="mt-6 flex items-center gap-1">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-amber-200/40"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-amber-200/40"></span>
          </div>
        </div>
      </div>

      <!-- Right: Form -->
      <div class="p-8 md:p-10 bg-neutral-900 relative">
        <div class="mb-6">
          <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
              <span class="text-2xl font-extrabold tracking-tight text-amber-400">TOONGA</span>
              <span class="text-xs text-neutral-400">Save While Spending</span>
            </div>
            <a href="{{ url('/') }}" class="inline-flex items-center text-xs text-neutral-300 hover:text-white border border-neutral-700/60 hover:border-amber-400/60 px-3 py-1.5 rounded-full transition-colors">Back to Home</a>
          </div>
          <p class="text-sm text-neutral-300 mt-1">Sign in to your account</p>
        </div>

        @if($errors->any())
          <div class="mb-4 p-3 rounded-md bg-red-500/10 text-red-400 text-sm border border-red-500/20">{{ $errors->first() }}</div>
        @endif

        <form id="loginForm" method="POST" action="{{ route('user.login.submit') }}" class="space-y-4">
          @csrf
          <div>
            <label class="block text-sm font-medium text-neutral-200">Username or email</label>
            <input name="email" value="{{ old('email') }}" autocomplete="email" required class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-400 rounded-md px-3 py-2 shadow-sm focus:outline-none focus:ring-amber-400 focus:border-amber-400" />
          </div>
          <div>
            <div class="flex items-center justify-between">
              <label class="block text-sm font-medium text-neutral-200">Password</label>
              <a href="/forgot-password" class="text-xs text-amber-400 hover:text-amber-300">Forgot password?</a>
            </div>
            <input name="password" type="password" autocomplete="current-password" required class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-400 rounded-md px-3 py-2 shadow-sm focus:outline-none focus:ring-amber-400 focus:border-amber-400" />
          </div>
          <div class="flex items-center justify-between">
            <label class="inline-flex items-center">
              <input name="remember" type="checkbox" class="h-4 w-4 text-amber-400 bg-neutral-800 border-neutral-700 rounded focus:ring-amber-400">
              <span class="ml-2 text-sm text-neutral-300">Remember me</span>
            </label>
          </div>
          <button id="loginBtn" type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-black py-2.5 rounded-md font-medium transition-colors flex items-center justify-center gap-2">
            <span>Sign in</span>
            <span id="loginSpinner" class="hidden h-5 w-5 rounded-full border-2 border-black/40 border-t-transparent animate-spin"></span>
          </button>
        </form>

        <!-- Divider -->
        <div class="my-6 flex items-center gap-4">
          <div class="h-px bg-neutral-800 w-full"></div>
          <span class="text-xs text-neutral-500">or</span>
          <div class="h-px bg-neutral-800 w-full"></div>
        </div>

        <!-- Google login -->
        <a href="/auth/google" class="w-full inline-flex items-center justify-center gap-3 bg-white hover:bg-gray-50 border border-neutral-800 text-gray-900 font-medium py-2.5 px-4 rounded-md transition-colors">
          <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
          </svg>
          <span>Sign in with Google</span>
        </a>

        <p class="text-center text-sm text-neutral-400 mt-6">
          Are you new? <a href="/register" class="text-amber-400 hover:text-amber-300 font-medium">Create an Account</a>
        </p>
      </div>
    </div>
  </div>
  <!-- Page loader overlay -->
  <div id="pageLoader" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm">
    <div class="w-full h-full flex items-center justify-center">
      <div class="flex flex-col items-center">
        <div class="h-10 w-10 rounded-full border-4 border-amber-400 border-t-transparent animate-spin"></div>
        <div id="pageLoaderText" class="mt-3 text-amber-300 text-sm">Signing you in…</div>
      </div>
    </div>
  </div>
  <script>
    (function(){
      const form = document.getElementById('loginForm');
      const btn = document.getElementById('loginBtn');
      const spin = document.getElementById('loginSpinner');
      const overlay = document.getElementById('pageLoader');
      const overlayText = document.getElementById('pageLoaderText');
      if(form){
        form.addEventListener('submit', function(){
          if(btn){ btn.disabled = true; }
          if(spin){ spin.classList.remove('hidden'); }
          if(overlay){ overlay.classList.remove('hidden'); }
          if(overlayText){ overlayText.textContent = 'Signing you in…'; }
        });
      }
    })();
  </script>
</body>
</html>
