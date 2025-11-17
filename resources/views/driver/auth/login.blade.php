<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Driver Login</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-slate-900 text-white">
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-lg rounded-2xl overflow-hidden shadow-2xl border border-slate-800 bg-slate-950/80 backdrop-blur p-8">
      <div class="mb-6">
        <div class="flex items-center gap-2">
          <span class="text-2xl font-extrabold tracking-tight text-amber-400">TOONGA</span>
          <span class="text-xs text-slate-400 uppercase">Driver Portal</span>
        </div>
        <p class="text-sm text-slate-300 mt-2">Sign in to see the deliveries assigned to you.</p>
      </div>

      @if($errors->any())
        <div class="mb-4 p-3 rounded-md bg-rose-500/10 text-rose-400 text-sm border border-rose-500/20">{{ $errors->first() }}</div>
      @endif

      <form id="driverLoginForm" method="POST" action="{{ route('driver.login.submit') }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-sm font-medium text-slate-200">Email</label>
          <input name="email" value="{{ old('email') }}" autocomplete="email" required class="mt-1 block w-full border border-slate-700 bg-slate-800 text-white placeholder-slate-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />
        </div>
        <div>
          <label class="block text-sm font-medium text-slate-200">Password</label>
          <input name="password" type="password" autocomplete="current-password" required class="mt-1 block w-full border border-slate-700 bg-slate-800 text-white placeholder-slate-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />
        </div>
        <div class="flex items-center justify-between">
          <label class="inline-flex items-center">
            <input type="checkbox" name="remember" class="h-4 w-4 text-amber-400 bg-slate-800 border-slate-700 rounded focus:ring-amber-400">
            <span class="ml-2 text-sm text-slate-300">Remember me</span>
          </label>
          <span class="text-sm text-slate-500">&nbsp;</span>
        </div>
        <button id="driverLoginBtn" type="submit" class="w-full bg-amber-400 hover:bg-amber-300 text-black py-2.5 rounded-md font-medium transition-colors flex items-center justify-center gap-2">
          <span>Sign in</span>
          <span id="driverLoginSpin" class="hidden h-5 w-5 rounded-full border-2 border-black/40 border-t-transparent animate-spin"></span>
        </button>
      </form>
    </div>
  </div>

  <script>
    (function(){
      const form = document.getElementById('driverLoginForm');
      const btn = document.getElementById('driverLoginBtn');
      const spin = document.getElementById('driverLoginSpin');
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
