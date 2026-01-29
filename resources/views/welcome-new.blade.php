<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Toonga Marketplace</title>
  <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="shortcut icon" type="image/png" href="{{ asset('image/logo.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('image/logo.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @php
    $landingHeroBgSetting = \App\Models\Setting::get('landing_hero_bg');
    $landingHeroBgUrl = $landingHeroBgSetting ? asset('storage/' . $landingHeroBgSetting) : asset('image/bgimage.jpg');
    $landingHeroOrbitEnabled = \App\Models\Setting::get('landing_hero_orbit_enabled');
    $landingHeroOrbitColor = \App\Models\Setting::get('landing_hero_orbit_color') ?: '#2cff5c';
    $landingCategories = \App\Models\Category::where('is_active', true)->orderBy('name')->get();
    $landingCategoryItems = $landingCategories->map(function ($category) {
        $slug = $category->slug;
        $title = \App\Models\Setting::get("landing_category_{$slug}_title") ?: $category->name;
        $description = \App\Models\Setting::get("landing_category_{$slug}_description") ?: '';
        $imageSetting = \App\Models\Setting::get("landing_category_{$slug}_image");
        $imageUrl = $imageSetting ? asset('storage/' . $imageSetting) : null;
        return [
            'id' => $category->id,
            'slug' => $slug,
            'name' => $category->name,
            'title' => $title,
            'description' => $description,
            'image' => $imageUrl
        ];
    });

    $landingLayerDefaults = [
      'beverage' => asset('image/layerBeverage.png'),
      'travel' => asset('image/layerTravel.png'),
      'cars' => asset('image/layerCars.png'),
      'housing' => asset('image/layerHousing.png'),
      'nightlife' => asset('image/layerNightlife.png'),
      'electronics' => asset('image/layerElectronics.png'),
    ];
    $landingLayerSettings = [
      'beverage' => \App\Models\Setting::get('landing_flame_beverage'),
      'travel' => \App\Models\Setting::get('landing_flame_travel'),
      'cars' => \App\Models\Setting::get('landing_flame_cars'),
      'housing' => \App\Models\Setting::get('landing_flame_housing'),
      'nightlife' => \App\Models\Setting::get('landing_flame_nightlife'),
      'electronics' => \App\Models\Setting::get('landing_flame_electronics'),
    ];
    $landingLayerImages = [];
    foreach ($landingLayerDefaults as $key => $fallback) {
      $settingValue = $landingLayerSettings[$key] ?? null;
      $landingLayerImages[$key] = $settingValue ? asset('storage/' . $settingValue) : $fallback;
    }

    $cartCount = $cartCount
        ?? ($cartItemsCount ?? null)
        ?? ($cart_item_count ?? null)
        ?? ($cart_items_count ?? null)
        ?? ($cart_count ?? null)
        ?? (session('cart_count') ?? null);

    if ($cartCount === null) {
        $cartCount = 0;
        $cartSession = session('cart');
        if (is_array($cartSession)) {
            if (isset($cartSession['items']) && is_array($cartSession['items'])) {
                foreach ($cartSession['items'] as $item) {
                    $cartCount += (int) ($item['quantity'] ?? 0);
                }
            } else {
                foreach ($cartSession as $item) {
                    if (is_array($item)) {
                        $cartCount += (int) ($item['quantity'] ?? 0);
                    }
                }
            }
        }
    }
    $cartCount = max(0, (int) $cartCount);
  @endphp
</head>
<body>
  <div id="app">
    <welcome-new
      hero-bg-url="{{ $landingHeroBgUrl }}"
      :layer-images='@json($landingLayerImages)'
      :categories='@json($landingCategoryItems)'
      :cart-count="{{ $cartCount }}"
      :is-guest='@json(auth()->guest())'
      user-name="{{ auth()->user()->name ?? '' }}"
      user-email="{{ auth()->user()->email ?? '' }}"
      cart-url="{{ route('cart.index') }}"
      support-url="{{ route('support') }}"
      team-access-url="{{ route('team.access') }}"
      momo-currency="{{ config('services.momo.currency', 'RWF') }}"
    ></welcome-new>
  </div>
</body>
</html>
