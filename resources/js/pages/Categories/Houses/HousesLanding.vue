<template>
  <div class="max-w-6xl mx-auto px-4 py-12">
    <div class="grid md:grid-cols-2 gap-8 items-center">
      <div>
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-sm font-semibold mb-4">Houses • Homes • Property</div>
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Find the best houses — for rent, sale or furnishing</h1>
        <p class="text-lg text-slate-600 mb-6">Browse high-quality listings hand-picked for comfort and value. Use filters to narrow results by sale/rent, price and more.</p>

        <div class="flex flex-wrap gap-3">
          <router-link class="px-5 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold" :to="{ path: '/categories/houses', query: { type: 'rent' } }">Browse Rentals</router-link>
          <router-link class="px-5 py-3 rounded-xl bg-white border border-slate-200 text-slate-800 font-semibold" :to="{ path: '/categories/houses', query: { type: 'sale' } }">Browse for Sale</router-link>
          <router-link class="px-5 py-3 rounded-xl bg-white border border-slate-200 text-slate-800 font-semibold" :to="{ path: '/categories/houses', query: { type: 'furniture' } }">Furniture</router-link>
        </div>
      </div>

      <div class="hidden md:block">
        <div class="bg-white rounded-2xl shadow-lg p-6">
          <img src="/ui-assets/house-hero.jpg" alt="Houses" class="w-full h-64 object-cover rounded-xl"/>
          <div class="mt-4 text-sm text-slate-500">Quality listings selected by Toonga editors</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'HousesLanding',
};
</script>

<style scoped>
/* minimal scoped styles; rely on Tailwind for layout */
</style>
