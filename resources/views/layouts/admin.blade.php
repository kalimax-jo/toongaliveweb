<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Toonga Admin</title>
    
    <!-- Favicon -->
    
    @include('partials.favicon', ['siteSettings' => $siteSettings ?? []])
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    
    <!-- Bootstrap and Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    
    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .app-confirm { position: fixed; inset: 0; display: none; align-items: center; justify-content: center; z-index: 9999; }
        .app-confirm.is-open { display: flex; }
        .app-confirm__backdrop { position: absolute; inset: 0; background: rgba(0,0,0,0.55); backdrop-filter: blur(2px); }
        .app-confirm__card { position: relative; z-index: 1; width: min(420px, calc(100% - 32px)); border-radius: 16px; background: #0f172a; color: #f8fafc; border: 1px solid rgba(148,163,184,0.35); box-shadow: 0 30px 70px rgba(0,0,0,0.5); padding: 18px; }
        .app-confirm__title { font-size: 16px; font-weight: 700; margin-bottom: 6px; }
        .app-confirm__message { font-size: 13px; color: #cbd5f1; margin-bottom: 16px; }
        .app-confirm__actions { display: flex; justify-content: flex-end; gap: 10px; }
        .app-confirm__btn { border-radius: 10px; padding: 8px 14px; font-size: 12px; font-weight: 600; border: 1px solid transparent; }
        .app-confirm__btn--cancel { background: transparent; border-color: rgba(148,163,184,0.5); color: #e2e8f0; }
        .app-confirm__btn--ok { background: linear-gradient(135deg, #22c55e, #16a34a); color: #0b1120; }
        .app-toast-wrap { position: fixed; right: 16px; bottom: 16px; z-index: 10000; display: flex; flex-direction: column; gap: 10px; }
        .app-toast { min-width: 220px; max-width: 320px; padding: 10px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; background: #0f172a; color: #f8fafc; border: 1px solid rgba(148,163,184,0.35); box-shadow: 0 16px 40px rgba(0,0,0,0.35); }
        .app-toast--success { border-color: rgba(34,197,94,0.6); }
        .app-toast--error { border-color: rgba(239,68,68,0.6); }
        .app-toast--info { border-color: rgba(59,130,246,0.6); }
    </style>
    
    @yield('styles')
</head>
<body>
    <div id="app">
        <admin-layout 
            page-title="@yield('title', 'Admin')"
            page-description="@yield('description', 'Admin Panel')"
            active-page="@yield('active-page', 'Dashboard')"
        >
            <!-- Page Content -->
            @yield('content')
        </admin-layout>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')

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

        window.AppConfirm = (message) => {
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

