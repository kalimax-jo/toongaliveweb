<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Create Account - Toonga</title>
  @vite(['resources/css/app.css'])
</head>
<body class="bg-black text-neutral-100">
  <div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-6xl grid grid-cols-1 md:grid-cols-2 rounded-2xl overflow-hidden shadow-[0_10px_40px_rgba(0,0,0,0.6)] border border-neutral-800 bg-neutral-900">
      <!-- Left brand panel -->
      <div class="hidden md:flex items-center justify-center bg-neutral-950 p-10 relative">
        <div class="absolute -z-10 inset-0 opacity-40" style="background: radial-gradient(600px 280px at 30% 30%, rgba(245,197,24,0.25), transparent), radial-gradient(400px 200px at 80% 70%, rgba(245,197,24,0.15), transparent);"></div>
        <div class="max-w-md text-left">
          <h3 class="tracking-widest text-xs text-neutral-400 mb-2">SAVE WHILE SPENDING</h3>
          <h2 class="text-3xl md:text-4xl font-bold text-white">Join the <span class="text-amber-400">Toonga</span> experience</h2>
          <p class="mt-3 text-neutral-300">Create your account to discover offers, track orders, and earn rewards while you spend.</p>
        </div>
      </div>

      <!-- Right registration flow -->
      <div class="p-8 md:p-10 relative">
        <div class="mb-6">
          <div class="flex items-center gap-2">
            <span class="text-2xl font-extrabold tracking-tight text-amber-400">TOONGA</span>
            <span class="text-xs text-neutral-400">Create Account</span>
          </div>
        </div>

        <!-- Step 1: name + email -->
        <div id="step-initial">
          <label class="block text-sm font-medium text-neutral-200">Full name</label>
          <input id="name" type="text" placeholder="John Doe" class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />

          <label class="block text-sm font-medium text-neutral-200 mt-4">Email</label>
          <input id="email" type="email" placeholder="you@example.com" class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />

          <button id="sendBtn" class="mt-5 w-full bg-amber-400 hover:bg-amber-300 text-black py-2.5 rounded-md font-medium flex items-center justify-center gap-2">
            <span>Send verification code</span>
            <span id="sendSpin" class="hidden h-5 w-5 rounded-full border-2 border-black/40 border-t-transparent animate-spin"></span>
          </button>
          <div id="msg" class="text-xs text-neutral-400 mt-2"></div>
          <div id="err1" class="hidden mt-3 p-3 rounded-md bg-red-500/10 text-red-400 text-sm border border-red-500/20"></div>

          <div class="my-6 flex items-center gap-4">
            <div class="h-px bg-neutral-800 w-full"></div>
            <span class="text-xs text-neutral-500">or</span>
            <div class="h-px bg-neutral-800 w-full"></div>
          </div>
          <a href="/auth/google" class="w-full inline-flex items-center justify-center gap-3 bg-white hover:bg-gray-50 border border-neutral-800 text-gray-900 font-medium py-2.5 px-4 rounded-md transition-colors">
            <svg class="w-5 h-5" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
            </svg>
            <span>Continue with Google</span>
          </a>
        </div>

        <!-- Step 2: code (+ optional password) -->
        <div id="step-code" class="hidden">
          <a href="#" class="inline-block text-amber-400 hover:text-amber-300 text-sm mb-3" id="backBtn">&larr; Back</a>
          <label class="block text-sm font-medium text-neutral-200">Enter 6-digit code sent to <span id="emailDisplay" class="text-neutral-300"></span></label>
          <input id="code" type="text" maxlength="6" placeholder="000000" class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />

          <label class="block text-sm font-medium text-neutral-200 mt-4">Create password <span class="text-neutral-500">(optional)</span></label>
          <input id="password" type="password" placeholder="••••••••" class="mt-1 block w-full border border-neutral-700 bg-neutral-800 text-neutral-100 placeholder-neutral-500 rounded-md px-3 py-2 focus:outline-none focus:ring-amber-400 focus:border-amber-400" />

          <button id="verifyBtn" class="mt-5 w-full bg-amber-400 hover:bg-amber-300 text-black py-2.5 rounded-md font-medium flex items-center justify-center gap-2">
            <span>Create account</span>
            <span id="verifySpin" class="hidden h-5 w-5 rounded-full border-2 border-black/40 border-t-transparent animate-spin"></span>
          </button>
          <div id="err2" class="hidden mt-3 p-3 rounded-md bg-red-500/10 text-red-400 text-sm border border-red-500/20"></div>
          <div id="ok" class="hidden mt-3 p-3 rounded-md bg-green-500/10 text-green-400 text-sm border border-green-500/20"></div>
        </div>

        <p class="text-sm text-neutral-400 mt-6">Already have an account? <a class="text-amber-400 hover:text-amber-300" href="/login">Sign in</a></p>
      </div>
    </div>
  </div>

  <!-- Page loader overlay -->
  <div id="pageLoader" class="hidden fixed inset-0 z-50 bg-black/40 backdrop-blur-sm">
    <div class="w-full h-full flex items-center justify-center">
      <div class="flex flex-col items-center">
        <div class="h-10 w-10 rounded-full border-4 border-amber-400 border-t-transparent animate-spin"></div>
        <div id="pageLoaderText" class="mt-3 text-amber-300 text-sm">Please wait…</div>
      </div>
    </div>
  </div>

  <script>
    const $ = (id) => document.getElementById(id);
    const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const stepInitial = $('step-initial');
    const stepCode = $('step-code');
    const nameEl = $('name');
    const emailEl = $('email');
    const emailDisplay = $('emailDisplay');
    const codeEl = $('code');
    const pwdEl = $('password');
    const err1 = $('err1');
    const err2 = $('err2');
    const ok = $('ok');
    const msg = $('msg');

    async function postJSON(url, data){
      const res = await fetch(url, { method:'POST', headers:{ 'Content-Type':'application/json' }, body: JSON.stringify(data) });
      const json = await res.json().catch(()=>({}));
      if(!res.ok){ const e = new Error(json.message || 'Request failed'); e.data=json; throw e; }
      return json;
    }

    const sendBtn = $('sendBtn');
    if(sendBtn){
      sendBtn.onclick = async () => {
        if(err1){ err1.classList.add('hidden'); err1.textContent=''; }
        if(msg){ msg.textContent=''; }
        const name = nameEl.value.trim();
        const email = emailEl.value.trim();
        if(!name || !email){ if(err1){ err1.textContent='Name and email are required'; err1.classList.remove('hidden'); } return; }
        try{
          // loading state
          sendBtn.disabled = true; document.getElementById('sendSpin').classList.remove('hidden');
          document.getElementById('pageLoader').classList.remove('hidden');
          document.getElementById('pageLoaderText').textContent = 'Sending verification code…';
          const r = await postJSON('/api/auth/send-code', { email });
          if(msg){ msg.textContent = 'Code sent. Check your email.' + (r.dev_code ? ` (Dev: ${r.dev_code})` : ''); }
          emailDisplay.textContent = email;
          stepInitial.classList.add('hidden');
          stepCode.classList.remove('hidden');
        }catch(e){ if(err1){ err1.textContent = e.message; err1.classList.remove('hidden'); } }
        finally{
          sendBtn.disabled = false; document.getElementById('sendSpin').classList.add('hidden');
          document.getElementById('pageLoader').classList.add('hidden');
        }
      };
    }

    const backBtn = $('backBtn');
    if(backBtn){
      backBtn.onclick = (e) => { e.preventDefault(); stepCode.classList.add('hidden'); stepInitial.classList.remove('hidden'); };
    }

    const verifyBtn = $('verifyBtn');
    if(verifyBtn){
      verifyBtn.onclick = async () => {
        if(err2){ err2.classList.add('hidden'); err2.textContent=''; }
        ok.classList.add('hidden'); ok.textContent='';
        const name = nameEl.value.trim();
        const email = emailEl.value.trim();
        const code = codeEl.value.trim();
        const password = pwdEl.value.trim();
        if(code.length !== 6){ err2.textContent='Enter the 6-digit code'; err2.classList.remove('hidden'); return; }
        try{
          // loading state
          verifyBtn.disabled = true; document.getElementById('verifySpin').classList.remove('hidden');
          document.getElementById('pageLoader').classList.remove('hidden');
          document.getElementById('pageLoaderText').textContent = 'Creating your account…';
          const r = await postJSON('/api/auth/verify-code', { email, code, name, password: password || undefined });
          ok.textContent = 'Account created. Signing you in...'; ok.classList.remove('hidden');
          if(r && r.token){ localStorage.setItem('auth_token', r.token); localStorage.setItem('user', JSON.stringify(r.user||{})); }
          // Also create a session via classic login if password provided
          if(password){
            const formBody = new URLSearchParams({ email, password, _token: csrf }).toString();
            await fetch('/login', { method:'POST', headers:{ 'Content-Type':'application/x-www-form-urlencoded' }, body: formBody });
          }
          window.location.href = '/account';
        }catch(e){ err2.textContent = e.message; err2.classList.remove('hidden'); }
        finally{
          verifyBtn.disabled = false; document.getElementById('verifySpin').classList.add('hidden');
          document.getElementById('pageLoader').classList.add('hidden');
        }
      };
    }
  </script>
</body>
</html>
