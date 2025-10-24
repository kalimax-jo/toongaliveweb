<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Toonga</title>
    <style>
      body{font-family:Inter,ui-sans-serif,system-ui,-apple-system,Segoe UI,Roboto,Arial;margin:0;background:#f8fafc;color:#0f172a}
      .wrap{max-width:420px;margin:40px auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:20px}
      label{display:block;font-size:14px;margin:10px 0 6px;color:#334155}
      input{width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:8px;font-size:14px}
      button{width:100%;padding:10px 12px;border:0;border-radius:8px;background:#2563eb;color:#fff;font-weight:600;margin-top:12px;cursor:pointer}
      .muted{font-size:12px;color:#64748b}
      .error{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;padding:8px 10px;border-radius:8px;font-size:13px;margin-top:10px}
      .success{background:#ecfeff;color:#0369a1;border:1px solid #bae6fd;padding:8px 10px;border-radius:8px;font-size:13px;margin-top:10px}
      .back{display:inline-block;margin:14px 0;color:#2563eb;text-decoration:none}
      .hidden{display:none}
    </style>
</head>
<body>
  <div class="wrap">
    <h2 style="margin:0 0 12px">Create your account</h2>
    <p class="muted">Sign up with your email. We will send a 6‑digit verification code.</p>

    <div id="step-initial">
      <label>Full name</label>
      <input id="name" type="text" placeholder="John Doe" />
      <label style="margin-top:12px">Email</label>
      <input id="email" type="email" placeholder="you@example.com" />
      <button id="sendBtn">Send verification code</button>
      <div id="msg" class="muted"></div>
      <div id="err1" class="error hidden"></div>
    </div>

    <div id="step-code" class="hidden">
      <a href="#" class="back" id="backBtn">&larr; Back</a>
      <label>Enter 6‑digit code sent to <span id="emailDisplay"></span></label>
      <input id="code" type="text" maxlength="6" placeholder="000000" />
      <button id="verifyBtn">Create account</button>
      <div id="err2" class="error hidden"></div>
      <div id="ok" class="success hidden"></div>
    </div>
  </div>

  <script>
    const $ = (id) => document.getElementById(id)
    const stepInitial = $('step-initial')
    const stepCode = $('step-code')
    const nameEl = $('name')
    const emailEl = $('email')
    const emailDisplay = $('emailDisplay')
    const codeEl = $('code')
    const err1 = $('err1'), err2 = $('err2'), ok = $('ok'), msg = $('msg')

    const post = async (url, data) => {
      const res = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) })
      const json = await res.json().catch(() => ({}))
      if (!res.ok) { const e = new Error(json.message || 'Request failed'); e.data=json; throw e }
      return json
    }

    $('sendBtn').onclick = async () => {
      err1.classList.add('hidden'); msg.textContent = ''
      const name = nameEl.value.trim(); const email = emailEl.value.trim()
      if (!name || !email) { err1.textContent = 'Name and email are required'; err1.classList.remove('hidden'); return }
      try {
        const r = await post('/api/auth/send-code', { email })
        msg.textContent = 'Code sent. Check your email.' + (r.dev_code ? ` (Dev: ${r.dev_code})` : '')
        emailDisplay.textContent = email
        stepInitial.classList.add('hidden'); stepCode.classList.remove('hidden')
      } catch (e) {
        err1.textContent = e.message; err1.classList.remove('hidden')
      }
    }

    $('backBtn').onclick = (e) => { e.preventDefault(); stepCode.classList.add('hidden'); stepInitial.classList.remove('hidden') }

    $('verifyBtn').onclick = async () => {
      err2.classList.add('hidden'); ok.classList.add('hidden')
      const name = nameEl.value.trim(); const email = emailEl.value.trim(); const code = codeEl.value.trim()
      if (code.length !== 6) { err2.textContent = 'Enter the 6-digit code'; err2.classList.remove('hidden'); return }
      try {
        const r = await post('/api/auth/verify-code', { email, code, name })
        ok.textContent = 'Account created. Redirecting...'; ok.classList.remove('hidden')
        if (r && r.token) { localStorage.setItem('auth_token', r.token); localStorage.setItem('user', JSON.stringify(r.user||{})) }
        setTimeout(() => { window.location.href = '/' }, 700)
      } catch (e) {
        err2.textContent = e.message; err2.classList.remove('hidden')
      }
    }
  </script>
</body>
</html>

