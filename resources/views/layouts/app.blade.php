<!doctype html>
<html lang="en">
<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<title>@yield('title', 'Toonga - Marketplace')</title>
		<link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
		<link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
		<link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
		@vite(['resources/css/app.css','resources/js/app.js'])
		<style>
				@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
				@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
				* { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
				body { margin: 0; }
				.gradient-bg { background: linear-gradient(135deg, #fbbf24 0%, #f3b93a 100%); }
				.gradient-text { background: linear-gradient(135deg, #fef3c7, #f3b93a, #fde68a); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
				.card-hover { transition: all 0.3s; }
				.card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.12); }
				.app-confirm { position: fixed; inset: 0; display: none; align-items: center; justify-content: center; z-index: 9999; }
				.app-confirm.is-open { display: flex; }
				.app-confirm__backdrop { position: absolute; inset: 0; background: rgba(0,0,0,0.55); backdrop-filter: blur(2px); }
				.app-confirm__card { position: relative; z-index: 1; width: min(420px, calc(100% - 32px)); border-radius: 16px; background: #111827; color: #f9fafb; border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 30px 70px rgba(0,0,0,0.5); padding: 18px; }
				.app-confirm__title { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
				.app-confirm__message { font-size: 13px; color: #d1d5db; margin-bottom: 16px; }
				.app-confirm__actions { display: flex; justify-content: flex-end; gap: 10px; }
				.app-confirm__btn { border-radius: 10px; padding: 8px 14px; font-size: 12px; font-weight: 600; border: 1px solid transparent; }
				.app-confirm__btn--cancel { background: transparent; border-color: rgba(255,255,255,0.2); color: #e5e7eb; }
				.app-confirm__btn--ok { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #111827; }
				.app-toast-wrap { position: fixed; right: 16px; bottom: 16px; z-index: 10000; display: flex; flex-direction: column; gap: 10px; }
				.app-toast { min-width: 220px; max-width: 320px; padding: 10px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #111827; color: #f9fafb; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 16px 40px rgba(0,0,0,0.35); }
				.app-toast--success { border-color: rgba(34,197,94,0.4); }
				.app-toast--error { border-color: rgba(239,68,68,0.4); }
				.app-toast--info { border-color: rgba(59,130,246,0.4); }
		</style>
		@stack('styles')
</head>
@php
		$isDarkHeader = request()->is('categories*') || request()->is('subcategories*');
		$cart = session('cart');
		$cartItems = is_array($cart) && isset($cart['items']) ? $cart['items'] : [];
		$cartCount = 0;
		foreach ($cartItems as $it) { $cartCount += (int) ($it['quantity'] ?? 0); }
@endphp

<body class="@yield('body-class', 'bg-gradient-to-br from-slate-50 via-purple-50 to-blue-50')">
		@unless(View::hasSection('hide_header'))
		<!-- Header -->
		<header class="sticky top-0 z-50 backdrop-blur-lg shadow-sm {{ $isDarkHeader ? 'bg-black/95 border-b border-gray-800' : 'bg-white/95 border-b border-slate-200/50' }}">
				<div class="max-w-7xl mx-auto px-4 md:px-6 py-4 flex items-center gap-6 {{ $isDarkHeader ? 'text-white' : '' }}">
						<a href="/" class="flex items-center gap-3">
								<div class="w-12 h-12 rounded-2xl {{ $isDarkHeader ? 'bg-indigo-600' : 'gradient-bg' }} flex items-center justify-center shadow-lg">
										<svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
												<path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
										</svg>
								</div>
								<div class="hidden sm:block">
										<div class="text-xl font-black {{ $isDarkHeader ? 'text-white' : 'gradient-text' }}">Toonga</div>
								</div>
						</a>
            
						@unless(View::hasSection('hide_header_nav'))
						<!-- Navigation -->
						<nav class="flex-1">
								<ul class="flex items-center gap-6">
										@foreach(App\Models\Category::where('is_active', true)->orderBy('sort_order')->get() as $nav_category)
												<li>
														<a href="{{ url('/categories/' . $nav_category->slug) }}" 
															 class="text-sm font-medium {{ $isDarkHeader ? 'text-gray-300 hover:text-white' : 'text-gray-700 hover:text-gray-900' }}">
																{{ $nav_category->name }}
														</a>
												</li>
										@endforeach
								</ul>
						</nav>

						<!-- Cart link -->
						<a href="{{ route('cart.index') }}" class="ml-auto inline-flex items-center gap-2 rounded-full px-3 py-2 {{ $isDarkHeader ? 'bg-gray-800 text-white hover:bg-gray-700' : 'bg-gray-100 text-gray-800 hover:bg-gray-200' }}">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5" aria-hidden="true">
										<path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm10 0c-1.1 0-1.99.9-1.99 2S15.9 22 17 22s2-.9 2-2-.9-2-2-2zM7.17 14h9.66c.75 0 1.41-.41 1.75-1.03l3.58-6.49A1 1 0 00121 5H6.21l-.94-2H2v2h2l3.6 7.59-1.35 2.44A2 2 0 006 17h12v-2H7.42a.25.25 0 01-.25-.25c0-.04.01-.08.03-.11L7.17 14z"/>
								</svg>
								<span class="text-sm font-medium">Cart</span>
								<span class="ml-1 text-xs font-semibold {{ $isDarkHeader ? 'bg-yellow-400 text-black' : 'bg-indigo-600 text-white' }} rounded-full px-2 py-0.5">{{ $cartCount }}</span>
						</a>
						@endunless
				</div>
		</header>
		@endunless

		<!-- Main Content -->
		<main>
				@yield('content')
		</main>

		@stack('scripts')

		<!-- Pay with Toonga floating action + modal -->
		@auth
    

		<div id="toonga-pay-modal" role="dialog" aria-modal="true" aria-labelledby="toonga-pay-title"
			class="fixed inset-0 z-50 hidden">
			<div class="absolute inset-0 bg-black/50" data-close></div>
			<div class="absolute bottom-0 right-0 m-4 w-full max-w-sm bg-white rounded-xl shadow-2xl overflow-hidden">
				<div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
					<h3 id="toonga-pay-title" class="text-sm font-semibold text-gray-900">Pay with Toonga</h3>
					<button class="text-gray-500 hover:text-gray-700" data-close aria-label="Close">&times;</button>
				</div>
				<form id="toonga-pay-form" class="p-4 space-y-3">
					<div>
						<label class="block text-xs font-medium text-gray-700 mb-1">Vendor</label>
						<select id="toonga-pay-vendor" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm">
							<option value="">Select vendor</option>
						</select>
					</div>
					<div>
						<label class="block text-xs font-medium text-gray-700 mb-1">Amount (RWF)</label>
						<input id="toonga-pay-amount" type="number" min="100" step="1" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" placeholder="e.g. 5000" />
					</div>
					<div>
						<label class="block text-xs font-medium text-gray-700 mb-1">Note (optional)</label>
						<input id="toonga-pay-note" type="text" maxlength="200" class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm" placeholder="Add a note" />
					</div>
					<div id="toonga-pay-feedback" class="text-xs"></div>
					<div class="pt-2 flex items-center justify-end gap-2">
						<button type="button" class="px-3 py-2 text-sm border border-gray-300 rounded-md" data-close>Cancel</button>
						<button type="submit" class="px-3 py-2 text-sm rounded-md text-white bg-indigo-600 hover:bg-indigo-700">Pay</button>
					</div>
				</form>
			</div>
		</div>

		<script>
		(function(){
			const fab = document.getElementById('toonga-pay-fab');
			const modal = document.getElementById('toonga-pay-modal');
			if (!fab || !modal) return;
			const vendorSel = modal.querySelector('#toonga-pay-vendor');
			const amountEl = modal.querySelector('#toonga-pay-amount');
			const noteEl = modal.querySelector('#toonga-pay-note');
			const form = modal.querySelector('#toonga-pay-form');
			const feedback = modal.querySelector('#toonga-pay-feedback');

			const open = () => { modal.classList.remove('hidden'); loadVendors(); };
			const close = () => { modal.classList.add('hidden'); feedback.textContent=''; };
			fab.addEventListener('click', open);
			modal.querySelectorAll('[data-close]').forEach(b=> b.addEventListener('click', close));

			async function loadVendors(){
				try {
					if (vendorSel.options.length > 1) return; // already loaded
					const res = await fetch('/api/public/vendors-simple', { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
					const data = await res.json();
					const list = (data && data.vendors) ? data.vendors : [];
					list.forEach(v => {
						const opt = document.createElement('option');
						opt.value = v.id; opt.textContent = v.name; vendorSel.appendChild(opt);
					});
				} catch(e) { /* ignore */ }
			}

			form.addEventListener('submit', async (e) => {
				e.preventDefault();
				feedback.className='text-xs text-gray-600'; feedback.textContent = 'Processing...';
				const vid = vendorSel.value; const amt = parseFloat(amountEl.value || '0');
				if (!vid || !(amt>0)) { feedback.className='text-xs text-red-600'; feedback.textContent='Select vendor and enter amount'; return; }
				try {
					const res = await fetch('/pay/toonga', {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
							'Accept': 'application/json',
							'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') || ''
						},
						credentials: 'same-origin',
						body: JSON.stringify({ vendor_id: vid, amount: amt, note: noteEl.value || '' })
					});
					const data = await res.json();
					if (!res.ok) throw new Error(data.error || 'Failed to pay');
					feedback.className='text-xs text-green-600';
					feedback.textContent = `Paid. Vendor: RWF ${Number(data.vendor_amount).toLocaleString()} • Commission: ${data.commission_rate}% • Miles: ${data.miles_earned}`;
					setTimeout(close, 1500);
				} catch(err) {
					feedback.className='text-xs text-red-600'; feedback.textContent = err.message;
				}
			});
		})();
		</script>
		@endauth

		<div id="app-toast" class="app-toast-wrap" aria-live="polite" aria-atomic="true"></div>
		<div id="app-confirm" class="app-confirm" role="dialog" aria-modal="true" aria-labelledby="app-confirm-title">
			<div class="app-confirm__backdrop" data-confirm-cancel></div>
			<div class="app-confirm__card">
				<div id="app-confirm-title" class="app-confirm__title">Confirm action</div>
				<div id="app-confirm-message" class="app-confirm__message"></div>
				<div class="app-confirm__actions">
					<button type="button" class="app-confirm__btn app-confirm__btn--cancel" data-confirm-cancel>Cancel</button>
					<button type="button" class="app-confirm__btn app-confirm__btn--ok" data-confirm-ok>Confirm</button>
				</div>
			</div>
		</div>

		<script>
		(function(){
			const toastWrap = document.getElementById('app-toast');
			const confirmWrap = document.getElementById('app-confirm');
			const confirmMessage = document.getElementById('app-confirm-message');
			let confirmResolver = null;

			function showToast(type, message, timeout) {
				if (!toastWrap) return;
				const toast = document.createElement('div');
				toast.className = `app-toast app-toast--${type || 'info'}`;
				toast.textContent = message;
				toastWrap.appendChild(toast);
				setTimeout(() => {
					toast.style.opacity = '0';
					toast.style.transform = 'translateY(6px)';
					setTimeout(() => toast.remove(), 200);
				}, timeout || 2800);
			}

			window.Toast = {
				success: (msg) => showToast('success', msg),
				error: (msg) => showToast('error', msg),
				info: (msg) => showToast('info', msg),
			};

			window.AppConfirm = (message, options) => {
				if (!confirmWrap || !confirmMessage) {
					return Promise.resolve(true);
				}
				confirmMessage.textContent = message || 'Are you sure?';
				confirmWrap.classList.add('is-open');
				return new Promise((resolve) => {
					confirmResolver = resolve;
				});
			};

			function closeConfirm(result) {
				if (!confirmWrap) return;
				confirmWrap.classList.remove('is-open');
				if (confirmResolver) {
					confirmResolver(result);
					confirmResolver = null;
				}
			}

			confirmWrap?.querySelectorAll('[data-confirm-cancel]').forEach((btn) => {
				btn.addEventListener('click', () => closeConfirm(false));
			});
			confirmWrap?.querySelector('[data-confirm-ok]')?.addEventListener('click', () => closeConfirm(true));

			window.addEventListener('toast', (event) => {
				const detail = event.detail || {};
				showToast(detail.type || 'info', detail.message || '');
			});

			window.alert = (message) => showToast('info', message || '');

			document.addEventListener('submit', (event) => {
				const form = event.target;
				if (!form || form.getAttribute('data-confirm') === null) return;
				if (form.dataset.confirmed === '1') return;
				event.preventDefault();
				window.AppConfirm(form.getAttribute('data-confirm')).then((ok) => {
					if (!ok) return;
					form.dataset.confirmed = '1';
					form.submit();
				});
			});
		})();
		</script>
</body>
</html>
