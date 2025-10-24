<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-2xl font-bold">Houses</h2>
      <div class="flex items-center gap-3">
        <button @click="toggleFilter" class="px-3 py-2 rounded-lg bg-white border">Filters</button>
        <select v-model="type" @change="applyFilters" class="px-3 py-2 rounded-lg border bg-white">
          <option value="">All</option>
          <option value="rent">Rent</option>
          <option value="sale">Sale</option>
          <option value="furniture">Furniture</option>
        </select>
      </div>
    </div>

    <div v-if="showFilter" class="mb-6 p-4 bg-white rounded-lg shadow-sm">
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <label class="flex flex-col"><span class="text-sm text-slate-600">Min price</span><input v-model.number="filters.min" type="number" class="mt-1 p-2 border rounded"/></label>
        <label class="flex flex-col"><span class="text-sm text-slate-600">Max price</span><input v-model.number="filters.max" type="number" class="mt-1 p-2 border rounded"/></label>
        <label class="flex items-center gap-2"><input type="checkbox" v-model="filters.saleOnly"/> <span class="text-sm">Sale only</span></label>
      </div>
      <div class="mt-3 flex gap-2">
        <button @click="applyFilters" class="px-4 py-2 bg-indigo-600 text-white rounded">Apply</button>
        <button @click="resetFilters" class="px-4 py-2 border rounded">Reset</button>
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="p in filtered" :key="p.id" class="bg-white rounded-lg p-4 shadow hover:shadow-lg cursor-pointer" @click="openProduct(p)">
        <div class="h-40 bg-slate-100 rounded mb-3 flex items-center justify-center text-slate-400">Image</div>
        <h3 class="font-semibold">{{ p.title }}</h3>
        <div class="text-sm text-slate-600">{{ p.short }}</div>
        <div class="mt-2 font-bold">${{ p.price }}</div>
        <div class="text-xs text-slate-500 mt-1">{{ p.type }}</div>
      </div>
    </div>

    <!-- Product modal -->
    <div v-if="active" class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl p-6 w-full max-w-2xl">
        <div class="flex justify-between items-start">
          <h4 class="text-xl font-bold">{{ active.title }}</h4>
          <button @click="active=null" class="text-slate-500">Close</button>
        </div>
        <div class="mt-4">
          <p class="text-slate-600">{{ active.details }}</p>
          <div class="mt-4 font-bold">Price: ${{ active.price }}</div>
          <div class="mt-2 text-sm text-slate-500">Type: {{ active.type }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';

export default {
  name: 'HouseMain',
  setup() {
    const route = useRoute();
    const router = useRouter();
    const type = ref(route.query.type || '');
    const showFilter = ref(false);
    const filters = ref({ min: 0, max: 0, saleOnly: false });
    const active = ref(null);

    // Mock product data — replace with API call later
    const products = ref([
      { id:1, title:'Modern 2BR Apartment', short:'Central location', price:1200, type:'rent', details:'A comfortable 2-bedroom apartment.'},
      { id:2, title:'Family House - 4BR', short:'Spacious yard', price:250000, type:'sale', details:'4-bedroom house perfect for families.'},
      { id:3, title:'Stylish Sofa Set', short:'3-seat, good condition', price:450, type:'furniture', details:'Comfortable sofa set for living room.'},
      { id:4, title:'Cozy Studio', short:'Great for singles', price:800, type:'rent', details:'Studio apartment with modern finishes.'}
    ]);

    const filtered = computed(()=>{
      let out = products.value.slice();
      if (type.value) out = out.filter(p => p.type === type.value);
      if (filters.value.saleOnly) out = out.filter(p => p.type === 'sale');
      if (filters.value.min) out = out.filter(p => p.price >= filters.value.min);
      if (filters.value.max) out = out.filter(p => p.price <= filters.value.max);
      return out;
    });

    function toggleFilter(){ showFilter.value = !showFilter.value; }
    function applyFilters(){
      // update query param for type
      router.replace({ query: { ...route.query, type: type.value || undefined } });
    }
    function resetFilters(){ filters.value = { min:0, max:0, saleOnly:false }; }
    function openProduct(p){ active.value = p; }

    onMounted(()=>{
      // sync type with route query
      type.value = route.query.type || '';
    });

    return { type, showFilter, filters, products, filtered, active, toggleFilter, applyFilters, resetFilters, openProduct };
  }
}
</script>

<style scoped>
/* minimal */
</style>
