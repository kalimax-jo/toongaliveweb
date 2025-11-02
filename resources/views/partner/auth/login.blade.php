<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Partner Login</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-black text-neutral-100">
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-lg rounded-2xl overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.6)] border border-neutral-800 bg-neutral-900 p-8 relative">
      <div class="mb-6">
        <div class="flex items-center gap-2">
          <span class="text-2xl font-extrabold tracking-tight text-amber-400">TOONGA</span>
          <span class="text-xs text-neutral-400">Partner Portal</span>
        </div>
        <p class="text-sm text-neutral-300 mt-2">Sign in with your partner credentials.</p>
      </div>

      @if($errors->any())
        <div class="mb-4 p-3 rounded-md bg-red-500/10 text-red-400 text-sm border border-red-500/20">{{ $errors->first() }}</div>
      @endif

      <form id="partnerLoginForm" method="POST" action="{{ route('partner.login.submit') }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-medium text-neutral-200">Email</label>
          <input name="email" value="{{ old('email') }}" autocomplete="email" required class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />
        </div>
        <div>
          <label class="block text-sm font-medium text-neutral-200">Password</label>
          <input name="password" type="password" autocomplete="current-password" required class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />
        </div>
        <div class="flex items-center justify-between">
          <label class="inline-flex items-center">
            <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-amber-400 bg-neutral-800 border-neutral-700 rounded focus:ring-amber-400">
            <span class="ml-2 text-sm text-neutral-300">Remember me</span>
          </label>
          <span class="text-sm text-neutral-500">&nbsp;</span>
        </div>
        <button id="partnerLoginBtn" type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-black py-2.5 rounded-md font-medium transition-colors flex items-center justify-center gap-2">
          <span>Sign in</span>
          <span id="partnerLoginSpin" class="hidden h-5 w-5 rounded-full border-2 border-black/40 border-t-transparent animate-spin"></span>
        </button>
      </form>
    </div>
  </div>

  <script>
    (function(){
      const form = document.getElementById('partnerLoginForm');
      const btn = document.getElementById('partnerLoginBtn');
      const spin = document.getElementById('partnerLoginSpin');
      if(form){
        form.addEventListener('submit', function(){
          if(btn) btn.disabled = true;
          if(spin) spin.classList.remove('hidden');
        });
      }
    })();
  </script>
</body>
</html>
