<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('partials.favicon')
  <title>Sales Portal Sign in - Toonga</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="antialiased bg-black">
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-6xl grid grid-cols-1 md:grid-cols-2 rounded-2xl overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.6)] border border-neutral-800 bg-neutral-900">
      <!-- Left column -->
      <div class="hidden md:flex items-center justify-center bg-neutral-950 p-10 relative">
        <div class="absolute -z-10 inset-0 opacity-40" style="background: radial-gradient(600px 280px at 30% 30%, rgba(245,197,24,0.25), transparent), radial-gradient(400px 200px at 80% 70%, rgba(245,197,24,0.15), transparent);"></div>
        <div class="max-w-md text-left">
          <div class="mb-2 flex justify-center">
            <img src="{{ asset('image/login2.png') }}" alt="Toonga Login" class="w-full max-w-sm h-auto rounded-lg">
          </div>
          <h3 class="tracking-widest text-xs text-neutral-400 mb-2">SAVE WHILE SPENDING</h3>
          <h2 class="text-3xl md:text-4xl font-bold text-white">Empower your <span class="text-amber-400">sales flow</span></h2>
          <p class="mt-3 text-neutral-300">Manage vendors, activate offers, and keep momentum with a focused workspace built for Toonga sales teams.</p>
          <div class="mt-6 flex items-center gap-1">
            <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-amber-200/40"></span>
            <span class="h-1.5 w-1.5 rounded-full bg-amber-200/40"></span>
          </div>
        </div>
      </div>

      <!-- Right column: form -->
      <div class="p-8 md:p-10 bg-neutral-900 relative">
        <div class="mb-6">
          <div class="flex items-center justify-between gap-4">
            <div class="flex items-center gap-2">
              <span class="text-2xl font-extrabold tracking-tight text-amber-400">TOONGA</span>
              <span class="text-xs text-neutral-400">Sales Portal</span>
            </div>
            <a href="{{ url('/') }}" class="inline-flex items-center text-xs text-neutral-300 hover:text-white border border-neutral-700/60 hover:border-amber-400/60 px-3 py-1.5 rounded-full transition-colors">Back to Home</a>
          </div>
          <p class="text-sm text-neutral-300 mt-1">Sign in with your sales credentials</p>
        </div>

        @if($errors->any())
          <div class="mb-4 p-3 rounded-md bg-red-500/10 text-red-400 text-sm border border-red-500/20">{{ $errors->first() }}</div>
        @endif

        <form id="salesLoginForm" method="POST" action="{{ route('sales.login.submit') }}" class="space-y-4">
          @csrf
          <div>
            <label class="block text-sm font-medium text-neutral-200">Email</label>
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
          <button id="salesLoginBtn" type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-black py-2.5 rounded-md font-medium transition-colors flex items-center justify-center gap-2">
            <span>Sign in</span>
            <span id="salesLoginSpin" class="hidden h-5 w-5 rounded-full border-2 border-black/40 border-t-transparent animate-spin"></span>
          </button>
        </form>

        <div class="my-6 flex items-center gap-4">
          <div class="h-px bg-neutral-800 w-full"></div>
          <span class="text-xs text-neutral-500">Need help?</span>
          <div class="h-px bg-neutral-800 w-full"></div>
        </div>

        <p class="text-center text-sm text-neutral-400">
          Reach out to <a href="mailto:info@toonga.com" class="text-amber-400 hover:text-amber-300 font-medium">info@toonga.com</a> if you need new credentials.
        </p>
      </div>
    </div>
  </div>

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
      const form = document.getElementById('salesLoginForm');
      const btn = document.getElementById('salesLoginBtn');
      const spin = document.getElementById('salesLoginSpin');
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

