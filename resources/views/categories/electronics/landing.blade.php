<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>{{ $category->name }} - Toonga</title>
  @vite(['resources/css/app.css'])
</head>
<body class="bg-black text-neutral-100">
  <div class="max-w-6xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold"><span class="text-amber-400">{{ $category->name }}</span> Landing</h1>
    @if($category->description)
      <p class="mt-2 text-neutral-300">{{ $category->description }}</p>
    @endif

    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-6">
        <h2 class="text-lg font-semibold text-amber-400">Latest Gadgets</h2>
        <p class="text-sm text-neutral-400 mt-1">Phones, laptops, audio and more.</p>
      </div>
      <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-6">
        <h2 class="text-lg font-semibold text-amber-400">Top Brands</h2>
        <p class="text-sm text-neutral-400 mt-1">Shop by trusted manufacturers.</p>
      </div>
      <div class="rounded-xl border border-neutral-800 bg-neutral-900 p-6">
        <h2 class="text-lg font-semibold text-amber-400">Deals & Bundles</h2>
        <p class="text-sm text-neutral-400 mt-1">Save with specials and bundles.</p>
      </div>
    </div>

    <div class="mt-10">
      <a href="{{ url('/categories/'.$category->slug.'/products') }}" class="inline-flex items-center gap-2 bg-amber-400 hover:bg-amber-300 text-black px-4 py-2 rounded-md font-medium">Browse all {{ strtolower($category->name) }}</a>
    </div>
  </div>
</body>
</html>

