<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Pay with Toonga</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#0b0b0b; --card:#111315; --muted:#9aa3ad; --text:#e9eef2;
            --accent:#f3b93a; --accent-strong:#fbbf24; --error:#ef4444;
            --radius:14px;
        }
        *{box-sizing:border-box;font-family:'Plus Jakarta Sans','Inter',system-ui,"Segoe UI",Roboto,Arial}
        html,body{height:100%}
        body{margin:0;background:radial-gradient(ellipse at top, rgba(243,185,58,.05), transparent 60%), #000;color:var(--text)}
        .wrap{max-width:960px;margin:0 auto;padding:28px 18px}
        .header{display:flex;align-items:center;gap:12px;margin-bottom:22px}
        .logo{width:34px;height:34px;border-radius:10px;background:#000;border:1px solid rgba(243,185,58,.35);display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(0,0,0,.6)}
        .logo img{width:20px;height:20px}
        .title{font-weight:800;font-size:18px;background:linear-gradient(135deg,#fef3c7,var(--accent-strong));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
        .card{background:linear-gradient(180deg,rgba(255,255,255,.02),rgba(255,255,255,.01));border:1px solid rgba(243,185,58,.18);border-radius:var(--radius);padding:20px;box-shadow:0 18px 60px rgba(0,0,0,.65)}
        .row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        @media(max-width:760px){.row{grid-template-columns:1fr}}
        label{display:block;font-size:13px;color:var(--muted);margin-bottom:6px}
        select,input,textarea{width:100%;padding:12px 12px;border-radius:12px;border:1px solid rgba(243,185,58,.18);background:#0c0e10;color:var(--text);outline:none}
        input:focus,select:focus,textarea:focus{border-color:rgba(243,185,58,.5);box-shadow:0 0 0 4px rgba(243,185,58,.12)}
        .actions{display:flex;gap:10px;align-items:center;margin-top:16px}
        .btn{display:inline-flex;align-items:center;gap:10px;border-radius:12px;padding:12px 16px;border:1px solid rgba(243,185,58,.25);background:linear-gradient(135deg, rgba(30,30,30,.8), rgba(24,20,16,.95));color:var(--text);cursor:pointer;text-decoration:none}
        .btn .dot{width:8px;height:8px;border-radius:999px;background:var(--accent)}
        .btn-primary{background:linear-gradient(135deg,#fbbf24,#f3b93a);color:#111;font-weight:800;border-color:#f3b93a}
        .helper{font-size:12px;color:var(--muted)}
        .notice{background:rgba(243,185,58,.08);border:1px dashed rgba(243,185,58,.35);padding:12px 14px;border-radius:12px;margin-bottom:14px;color:#f7ead1}
        .error{color:#fee2e2}
    </style>
    @vite(['resources/js/app.js'])
    @vite(['resources/css/app.css'])
    @php $isAuth = auth()->check(); @endphp
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('toonga-form');
            const msg = document.getElementById('result-msg');
            if (!form) return;
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                const fd = new FormData(form);
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]').value;
                try {
                    const res = await fetch(form.action, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept':'application/json' }, body: fd, credentials:'same-origin' });
                    if (res.status === 401) { window.location.href = '/login'; return; }
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.error || 'Payment failed');
                    msg.classList.remove('error');
                    if (res.status === 202 || data.reference_id) {
                        msg.textContent = `Payment initiated. Confirm on your phone. Ref: ${data.reference_id || 'pending'}`;
                    } else if (typeof data.vendor_amount !== 'undefined') {
                        msg.textContent = `Success: Commission ${data.commission_amount} at ${data.commission_rate}% · Vendor gets ${data.vendor_amount} · Miles earned ${data.miles_earned}`;
                    } else {
                        msg.textContent = data.message || 'Payment submitted';
                    }
                    // keep
                } catch (err) { msg.textContent = 'Error: ' + err.message; msg.classList.add('error') }
            });
        });
    </script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/image/logo.png">
    <meta name="theme-color" content="#f3b93a">
    <meta name="color-scheme" content="dark">
    <meta name="robots" content="noindex">
</head>
<body>
<div class="wrap">
    <div class="header">
        <div class="logo"><img src="/image/logo.png" alt="Toonga"></div>
        <div class="title">Pay with Toonga</div>
        <div style="margin-left:auto">
            <a href="/" class="btn">← Back</a>
        </div>
    </div>
    <div class="card">
        <div class="notice">
            Use Toonga to pay a vendor directly. Miles are awarded automatically. Currency: <strong>{{ $currency }}</strong>.
        </div>

        @guest
            <p class="helper" style="margin-bottom:10px">You are not signed in. You can fill the form; you’ll be asked to login on submit.</p>
        @endguest

        <form id="toonga-form" action="{{ route('pay.toonga.submit') }}" method="post">
            @csrf
            <input type="hidden" name="payment_method" value="mobile_money" />
            <div class="row">
                <div>
                    <label for="vendor_id">Vendor</label>
                    <select id="vendor_id" name="vendor_id" required>
                        <option value="" disabled selected>Select a vendor</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->id }}">{{ $v->business_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="amount">Amount ({{ $currency }})</label>
                    <input type="number" min="100" step="1" id="amount" name="amount" placeholder="e.g. 5000" required />
                </div>
            </div>
            <div class="row" style="margin-top:12px">
                <div>
                    <label for="msisdn">Mobile Number (MoMo)</label>
                    <input id="msisdn" name="msisdn" type="tel" placeholder="e.g. 2507XXXXXXXX" required />
                </div>
            </div>
            <div style="margin-top:12px">
                <label for="note">Note (optional)</label>
                <textarea id="note" name="note" rows="3" placeholder="Add a short description"></textarea>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    <img src="/image/logo.png" alt="" width="18" height="18" style="border-radius:4px"> Pay with Toonga
                </button>
                <span id="result-msg" class="helper"></span>
            </div>
        </form>
    </div>
</div>
</body>
</html>
