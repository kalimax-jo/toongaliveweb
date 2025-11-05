from pathlib import Path
content = """<!doctype html>
<html lang=\"en\">
<head>
  <meta charset=\"utf-8\" />
  <meta name=\"viewport\" content=\"width=device-width,initial-scale=1\" />
  <title>Toonga Marketplace</title>
  <link rel=\"icon\" type=\"image/png\" href=\"{{ asset('image/logo.png') }}\">
  <link rel=\"shortcut icon\" type=\"image/png\" href=\"{{ asset('image/logo.png') }}\">
  <link rel=\"apple-touch-icon\" href=\"{{ asset('image/logo.png') }}\">
  <link href=\"https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap\" rel=\"stylesheet\">
  <link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css\">
  <style>
    :root{--bg:#010101;--accent:#f3b93a;--accent-strong:#fbbf24;--muted:#8b93a0;--muted-2:#aeb6bd;--header-h:52px;--bottom-nav-h:64px;--container:1100px;--ease:cubic-bezier(.2,.9,.25,1);}
    *{box-sizing:border-box;margin:0;padding:0;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;}
    body{background:radial-gradient(circle at top,rgba(243,185,58,0.14),transparent 55%),#020202;color:#f6f7f8;min-height:100vh;padding-top:var(--header-h);overflow-x:hidden;}
    a{color:inherit;text-decoration:none}
    .container{max-width:var(--container);margin:0 auto;padding:0 20px}
    header.site-header{position:fixed;top:0;left:0;right:0;height:var(--header-h);z-index:70;background:linear-gradient(135deg,rgba(10,10,10,0.9),rgba(20,15,10,0.92));border-bottom:1px solid rgba(243,185,58,0.22);backdrop-filter:blur(18px);} 
    .logo-wrap{display:flex;align-items:center;gap:10px;padding:6px;border-radius:12px;transition:transform .35s var(--ease);} .logo-wrap:hover{transform:translateY(-2px)}
    .logo-badge{padding:8px;border-radius:12px;background:linear-gradient(135deg,rgba(243,185,58,0.12),rgba(251,191,36,0.05));border:1px solid rgba(243,185,58,0.3);} .logo-badge img{width:20px;height:20px;border-radius:6px}
    .logo-title{font-size:15px;font-weight:800;background:linear-gradient(135deg,#fef3c7,var(--accent-strong));-webkit-background-clip:text;-webkit-text-fill-color:transparent}
    .logo-sub{font-size:11px;color:var(--muted-2)}
    .hbtn{display:inline-flex;align-items:center;gap:6px;padding:0 12px;height:34px;border-radius:10px;border:1px solid rgba(243,185,58,0.2);background:linear-gradient(135deg,rgba(25,25,25,0.9),rgba(15,15,15,0.9));color:#f6f7f8;font-size:13px;cursor:pointer;transition:all .25s var(--ease);} .hbtn:hover{transform:translateY(-2px);border-color:rgba(243,185,58,0.4)}
    .dropdown-panel{position:absolute;top:calc(100% + 10px);right:0;min-width:220px;border-radius:16px;background:rgba(8,8,8,0.96);border:1px solid rgba(243,185,58,0.2);padding:10px 0;display:none;box-shadow:0 24px 40px rgba(0,0,0,0.6);} .dropdown.open .dropdown-panel{display:block}
    .dropdown-item{display:block;padding:10px 16px;font-size:13px;color:#f6f7f8;} .dropdown-item:hover{background:rgba(243,185,58,0.12)}
    .mobile-topbar,.app-bottom-nav{display:none}
    .page{padding-top:34px;padding-bottom:calc(var(--bottom-nav-h) + 60px)}
    .hero{background:linear-gradient(135deg,rgba(243,185,58,0.1),rgba(18,18,18,0.92));border:1px solid rgba(243,185,58,0.2);border-radius:22px;padding:26px;margin-bottom:26px;box-shadow:0 20px 50px -30px rgba(243,185,58,0.45);}
    .hero h1{font-size:32px;font-weight:700;color:#fff7e6;margin-bottom:6px}
    .hero p{color:#d5dce5;font-size:15px;line-height:1.6;max-width:640px}
    .hero-stats{display:flex;flex-wrap:wrap;gap:18px;margin-top:18px}
    .hero-stats div{min-width:140px} .hero-stats span{display:block} .hero-stats span:first-child{font-size:12px;color:rgba(255,255,255,0.65);text-transform:uppercase;letter-spacing:0.08em} .hero-stats span:last-child{font-size:20px;font-weight:700;color:var(--accent-strong)}
    .layout{display:grid;grid-template-columns:320px 1fr;gap:24px}
    .filters{background:rgba(6,6,6,0.85);border:1px solid rgba(243,185,58,0.2);border-radius:20px;padding:22px;position:sticky;top:calc(var(--header-h) + 20px);height:max-content;box-shadow:0 20px 40px -28px rgba(243,185,58,0.4)}
    .filters-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;font-size:14px;font-weight:650;letter-spacing:0.08em;color:#fff3d9;text-transform:uppercase}
    .filters-header a{font-size:12px;color:var(--muted-2)}
    .filter-block{margin-bottom:20px}
    .filter-title{font-size:12px;font-weight:700;color:#f8f2de;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.06em}
    .chip-row{display:flex;flex-wrap:wrap;gap:8px}
    .chip{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:999px;border:1px solid rgba(243,185,58,0.25);background:rgba(255,255,255,0.04);color:#f3ede0;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s var(--ease)}
    .chip:hover{border-color:rgba(243,185,58,0.45);background:rgba(243,185,58,0.16);color:#111}
    .chip.is-active{background:linear-gradient(135deg,#fde68a,#fbbf24);color:#111;border-color:rgba(243,185,58,0.45)}
    .price-pair{display:flex;gap:10px}
    .price-pair input,.sort-select{flex:1;padding:10px;border-radius:10px;border:1px solid rgba(243,185,58,0.22);background:rgba(255,255,255,0.05);color:#f6f7f8}
    .brand-list{display:flex;flex-direction:column;gap:10px;font-size:13px;color:#f8f6ef}
    .brand-list label{display:flex;align-items:center;gap:10px}
    .filters button{width:100%;padding:12px;border-radius:12px;border:none;font-weight:700;margin-top:8px;background:linear-gradient(135deg,#fbbf24,#f59e0b);color:#0b0b0b;cursor:pointer}
    .products{min-height:320px}
    .toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px}
    .toolbar-info{display:flex;align-items:center;gap:10px;font-size:14px;color:#f1f1f5}
    .discount-pill{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:999px;background:rgba(243,185,58,0.18);color:#fbbf24;font-size:12px;text-transform:uppercase;letter-spacing:0.08em}
    .products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:18px}
    .product-card{background:rgba(10,10,10,0.9);border:1px solid rgba(243,185,58,0.22);border-radius:18px;padding:16px;display:flex;flex-direction:column;gap:12px;cursor:pointer;transition:transform .25s var(--ease),box-shadow .25s var(--ease);box-shadow:0 18px 30px -28px rgba(243,185,58,0.45)}
    .product-card:hover{transform:translateY(-6px);box-shadow:0 28px 38px -30px rgba(243,185,58,0.6)}
    .product-media{position:relative;height:160px;background:linear-gradient(150deg,rgba(243,185,58,0.12),rgba(0,0,0,0.9));border-radius:14px;display:flex;align-items:center;justify-content:center;overflow:hidden}
    .product-media img{width:100%;height:100%;object-fit:contain;padding:16px}
    .product-badge{position:absolute;top:12px;right:12px;padding:6px 10px;border-radius:999px;background:linear-gradient(135deg,#fde68a,#fbbf24);color:#111;font-weight:700;font-size:11px}
    .product-badge.out{left:12px;right:12px;background:rgba(0,0,0,0.65);color:#fce7f3;text-align:center}
    .product-name{font-size:14px;font-weight:700;color:#fff7ec}
    .product-meta{font-size:12px;color:#cbd2dc}
    .product-price{display:flex;align-items:flex-end;gap:8px}
    .product-price .current{font-size:16px;font-weight:800;color:#fbbf24}
    .product-price .was{font-size:12px;color:#6b7280;text-decoration:line-through}
    .product-actions{display:flex;gap:10px;margin-top:auto}
    .product-actions form{flex:1}
    .product-actions button{width:100%;height:36px;border-radius:10px;border:1px solid rgba(243,185,58,0.3);background:rgba(255,255,255,0.05);color:#f7f7f7;font-size:12px;font-weight:600;cursor:pointer;transition:all .2s var(--ease)}
    .product-actions button.primary{background:linear-gradient(135deg,#fbbf24,#f59e0b);color:#0b0b0b;border:none}
    .product-actions button:hover{transform:translateY(-2px)}
    .empty{padding:32px;border-radius:18px;background:rgba(8,8,8,0.88);border:1px solid rgba(243,185,58,0.22);text-align:center;color:#e5e7eb}
    .toast{position:fixed;top:18px;right:20px;z-index:90;padding:12px 16px;border-radius:12px;display:flex;align-items:center;gap:8px;background:rgba(12,12,12,0.92);border:1px solid rgba(243,185,58,0.28)}
    .toast.success{border-color:rgba(34,197,94,0.5);color:#bff7d2}
    .toast.error{border-color:rgba(239,68,68,0.55);color:#fecaca}
    #productModal{background:rgba(0,0,0,0.94);backdrop-filter:blur(8px);}
    @media(max-width:1024px){body{padding-top:0;padding-bottom:calc(var(--bottom-nav-h) + 20px)}header.site-header{display:none}.mobile-topbar{display:block;position:sticky;top:0;z-index:65;height:56px;background:linear-gradient(135deg,rgba(10,10,10,0.92),rgba(20,15,10,0.95));border-bottom:1px solid rgba(243,185,58,0.22);backdrop-filter:blur(10px);} .layout{grid-template-columns:1fr}.filters{position:static}.app-bottom-nav{display:flex;position:fixed;left:0;right:0;bottom:0;height:var(--bottom-nav-h);background:rgba(10,10,10,0.96);backdrop-filter:blur(10px);border-top:1px solid rgba(243,185,58,0.22);z-index:70;padding-bottom:env(safe-area-inset-bottom,0px)}.app-bottom-nav .bn-item{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#f5f5f7;font-size:11px;gap:4px}.app-bottom-nav .bn-item.active{color:#fbbf24}}
  </style>
</head>
@php
    $activeDiscount = (int)($activeDiscount ?? 0);
    $productTotal = method_exists($products, 'total') ? $products->total() : $products->count();
    $visibleCount = $products->count();
    $categoryDescription = trim($category->description ?? '');
    $selectedSubs = $filters['sub'] ?? [];
    $selectedBrands = $filters['brand'] ?? [];
    $subcategoryIcons = [
        'beer' => '??','wine' => '??','whiskey' => '??','vodka' => '??','rum' => '??','gin' => '??','tequila' => '??','champagne' => '??','cognac' => '??','brandy' => '??','spirits' => '??','rtd' => '??','non-alco' => '??'
    ];
@endphp
<body>
  <div class=\"mobile-topbar\" role=\"banner\">
    <div class=\"container\" style=\"display:flex;align-items:center;gap:10px;height:56px;\">
      <a class=\"logo-wrap\" href=\"/\" title=\"Toonga - Save While Spending\">
        <div class=\"logo-badge\"><img src=\"/image/logo.png\" alt=\"Toonga logo\"></div>
        <div class=\"logo-text\"><div class=\"logo-title\">Toonga</div><div class=\"logo-sub\">Save While Spending</div></div>
      </a>
      <div style=\"flex:1\"></div>
      @guest
        <a href=\"/login\" class=\"hbtn\" style=\"height:36px;width:36px;border-radius:10px;justify-content:center;\"><i class=\"fas fa-user\"></i></a>
      @else
        <a href=\"/profile\" class=\"hbtn\" style=\"height:36px;width:36px;border-radius:10px;justify-content:center;\">
          <span style=\"color:#111;background:linear-gradient(135deg,#fde68a,#fbbf24);border-radius:8px;padding:8px 10px;font-weight:900;\">{{ strtoupper(substr(auth()->user()->name ?? 'U',0,1)) }}</span>
        </a>
      @endguest
    </div>
  </div>

  @include('partials.site-header')

  <nav class=\"app-bottom-nav\" role=\"navigation\" aria-label=\"App Navigation\">
    <a href=\"/\" class=\"bn-item\" data-nav=\"home\" aria-label=\"Home\"><svg class=\"ico\" viewBox=\"0 0 24 24\" fill=\"currentColor\"><path d=\"M12 3l9 8h-3v9h-5v-6H11v6H6v-9H3l9-8z\"/></svg><span>Home</span></a>
```
