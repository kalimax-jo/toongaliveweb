<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Forgot Password - Toonga</title>
  @vite(['resources/css/app.css'])
</head>
<body class="bg-black text-neutral-100">
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.6)] border border-neutral-800 bg-neutral-900 p-8">
      <div class="mb-6">
        <div class="flex items-center gap-2">
          <span class="text-2xl font-extrabold tracking-tight text-amber-400">TOONGA</span>
          <span class="text-xs text-neutral-400">Reset Password</span>
        </div>
        <p class="text-sm text-neutral-300 mt-2">Enter your email and we'll send you a password reset link.</p>
      </div>

      @if (session('status'))
        <div class="mb-4 p-3 rounded-md bg-emerald-500/10 text-emerald-400 text-sm border border-emerald-500/20">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="mb-4 p-3 rounded-md bg-red-500/10 text-red-400 text-sm border border-red-500/20">{{ $errors->first() }}</div>
      @endif

      <form id="forgotForm" method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-medium text-neutral-200">Email</label>
          <input name="email" type="email" value="{{ old('email') }}" required class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />
        </div>
        <button id="forgotBtn" type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-black py-2.5 rounded-md font-medium flex items-center justify-center gap-2">
          <span>Send reset link</span>
          <span id="forgotSpin" class="hidden h-5 w-5 rounded-full border-2 border-black/40 border-t-transparent animate-spin"></span>
        </button>
      </form>

      <p class="text-sm text-neutral-400 mt-6">Remembered your password? <a class="text-amber-400 hover:text-amber-300" href="/login">Sign in</a></p>
    </div>
  </div>

  <div id="pageLoader" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm">
    <div class="w-full h-full flex items-center justify-center">
      <div class="flex flex-col items-center">
        <div class="h-10 w-10 rounded-full border-4 border-amber-400 border-t-transparent animate-spin"></div>
        <div id="pageLoaderText" class="mt-3 text-amber-300 text-sm">Sending link…</div>
      </div>
    </div>
  </div>

  <script>
    (function(){
      const form = document.getElementById('forgotForm');
      const btn = document.getElementById('forgotBtn');
      const spin = document.getElementById('forgotSpin');
      const overlay = document.getElementById('pageLoader');
      const overlayText = document.getElementById('pageLoaderText');
      if(form){
        form.addEventListener('submit', function(){
          if(btn) btn.disabled = true;
          if(spin) spin.classList.remove('hidden');
          if(overlay) overlay.classList.remove('hidden');
          if(overlayText) overlayText.textContent = 'Sending reset link…';
        });
      }
    })();
  </script>
</body>
</html>

