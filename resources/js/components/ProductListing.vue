<template>
  <div class="min-h-screen bg-black text-white flex">
    <!-- Fixed Left Sidebar -->
    <aside class="w-64 bg-gray-900 border-r border-gray-700 p-4 fixed left-0 top-0 h-full overflow-y-auto">
      <div class="mb-6">
        <h2 class="text-yellow-400 text-base font-medium">Refine Selection</h2>
      </div>
      
      <!-- Filters Form -->
      <div class="space-y-6">
        <!-- Collection Section -->
        <div>
          <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">COLLECTION</h3>
          <div class="grid grid-cols-2 gap-2">
            <button
              @click="clearSubcategoryFilter"
              :class="[
                'flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs font-medium min-h-[32px] transition',
                filters.sub.length === 0 ? 'bg-yellow-400 text-black' : 'bg-gray-800 hover:bg-gray-700 text-white'
              ]"
            >
              <span class="mr-1 text-xs">🏺</span>
              All
            </button>
            
            <button
              v-for="subcategory in subcategories"
              :key="subcategory.id"
              @click="toggleSubcategory(subcategory.id)"
              :class="[
                'flex items-center justify-center px-2 py-2 rounded-md cursor-pointer text-xs min-h-[32px] transition',
                filters.sub.includes(subcategory.id) ? 'bg-yellow-400 text-black' : 'bg-gray-800 hover:bg-gray-700 text-white'
              ]"
            >
              <span class="mr-1 text-xs">{{ getSubcategoryIcon(subcategory.name) }}</span>
              <span class="truncate">{{ subcategory.name }}</span>
            </button>
          </div>
        </div>

        <!-- Price Range -->
        <div>
          <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">PRICE RANGE (RWF)</h3>
          <div class="space-y-2">
            <div class="flex justify-between text-xs text-gray-400 mb-1">
              <span>Min</span>
              <span>Max</span>
            </div>
            <div class="flex space-x-2">
              <input
                type="number"
                v-model.number="filters.min_price"
                @input="debouncedFetch"
                placeholder="0"
                class="w-full px-2 py-1.5 bg-gray-800 border border-gray-600 rounded-md text-white text-xs placeholder-gray-400 focus:outline-none focus:border-yellow-400"
              >
              <input
                type="number"
                v-model.number="filters.max_price"
                @input="debouncedFetch"
                placeholder="500K"
                class="w-full px-2 py-1.5 bg-gray-800 border border-gray-600 rounded-md text-white text-xs placeholder-gray-400 focus:outline-none focus:border-yellow-400"
              >
            </div>
          </div>
        </div>

        <!-- Brands -->
        <div>
          <h3 class="text-white text-xs font-medium mb-3 uppercase tracking-wider">BRANDS</h3>
          <div class="space-y-2 max-h-64 overflow-y-auto custom-scrollbar">
            <label
              v-for="vendor in vendors"
              :key="vendor.id"
              class="flex items-center space-x-2 cursor-pointer hover:bg-gray-800/50 p-1 rounded transition"
            >
              <input
                type="checkbox"
                :value="vendor.id"
                v-model="filters.brand"
                @change="fetchProducts"
                class="w-3 h-3 bg-gray-800 border border-gray-600 rounded-sm"
              >
              <span class="text-white text-xs">{{ vendor.business_name }}</span>
            </label>
          </div>
        </div>

        <button
          @click="fetchProducts"
          :disabled="loading"
          class="w-full px-3 py-2 bg-yellow-400 text-black font-medium rounded-md hover:bg-yellow-300 transition-colors text-sm disabled:opacity-50"
        >
          {{ loading ? 'Loading...' : 'Apply Filters' }}
        </button>
      </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 ml-64 bg-black">
      <!-- Top Navigation Bar -->
      <nav class="bg-gray-900 border-b border-gray-700 px-4 py-3 sticky top-0 z-10">
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-3">
            <button @click="goBack" class="text-gray-400 hover:text-white">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
              </svg>
            </button>
            
            <div class="relative">
              <input
                type="text"
                v-model="filters.q"
                @input="debouncedFetch"
                placeholder="Search beverages, brands, and more..."
                class="w-80 px-3 py-2 bg-gray-800 border border-gray-600 rounded-md text-white text-sm placeholder-gray-400 focus:outline-none focus:border-yellow-400"
              >
              <button class="absolute right-2 top-2 text-gray-400 hover:text-white">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </button>
            </div>
          </div>

          <div class="flex items-center space-x-3">
            <select
              v-model="filters.sort"
              @change="fetchProducts"
              class="px-2 py-1.5 bg-gray-800 border border-gray-600 rounded-md text-white text-sm focus:outline-none focus:border-yellow-400"
            >
              <option value="newest">Newest</option>
              <option value="price_asc">Price ↑</option>
              <option value="price_desc">Price ↓</option>
            </select>
            
            <span class="text-gray-400 text-sm">View:</span>
            
            <div class="flex items-center space-x-1 bg-gray-800 rounded-md p-0.5">
              <button class="px-2 py-1 bg-yellow-400 text-black rounded text-xs font-medium">Grid</button>
              <button class="px-2 py-1 text-gray-400 hover:text-white rounded text-xs">Timeline</button>
              <button class="px-2 py-1 text-gray-400 hover:text-white rounded text-xs">Carousel</button>
            </div>
          </div>
        </div>
      </nav>

      <!-- Products Display -->
      <div class="p-4">
        <!-- Loading State -->
        <div v-if="loading" class="text-center py-20">
          <svg class="w-12 h-12 animate-spin mx-auto text-yellow-400" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          <p class="text-gray-400 mt-4">Loading products...</p>
        </div>

        <!-- Products Grid -->
        <div v-else-if="products.length > 0">
          <!-- Featured Product -->
          <div class="mb-8 flex justify-center">
            <div class="bg-white rounded-2xl p-8 max-w-2xl w-full relative overflow-hidden">
              <div class="absolute left-8 top-1/2 transform -translate-y-1/2 -rotate-90 text-gray-300 text-6xl font-bold opacity-30 select-none">
                {{ category.name }}
              </div>
              
              <div class="flex items-center justify-center relative z-10">
                <img
                  :src="products[0].featured_image_url"
                  :alt="products[0].name"
                  class="h-96 w-auto object-contain filter drop-shadow-2xl"
                  @error="handleImageError"
                >
              </div>
            </div>
          </div>

          <!-- Featured Product Info -->
          <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-white mb-2">{{ products[0].name }}</h2>
            <p class="text-3xl font-bold text-yellow-400 mb-4">RwF {{ formatPrice(products[0].price) }}</p>
            
            <p v-if="products[0].can_have_miles" class="text-gray-400 text-sm mb-6">
              Est. Reward: {{ formatPrice(products[0].miles_reward) }} miles
            </p>
            
            <div class="flex space-x-4 justify-center">
              <button
                @click="addToCart(products[0].id)"
                class="px-8 py-3 bg-gray-700 text-yellow-400 border border-yellow-400 rounded-lg font-medium hover:bg-yellow-400 hover:text-black transition-all duration-300"
              >
                Add to Cart
              </button>
              
              <button
                @click="buyNow(products[0].id)"
                class="px-8 py-3 bg-yellow-400 text-black rounded-lg font-medium hover:bg-yellow-300 transition-all duration-300"
              >
                Buy Now
              </button>
            </div>
          </div>

          <!-- More Products Grid -->
          <div v-if="products.length > 1" class="mt-8">
            <h3 class="text-lg font-bold text-white mb-4">More Products</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-3">
              <div
                v-for="product in products.slice(1)"
                :key="product.id"
                class="bg-gray-900 rounded-lg overflow-hidden hover:bg-gray-800 transition-all duration-200 group"
              >
                <div class="aspect-[3/4] bg-gray-800 relative overflow-hidden">
                  <img
                    :src="product.featured_image_url"
                    :alt="product.name"
                    class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300"
                    @error="handleImageError"
                  >
                </div>
                
                <div class="p-2 space-y-1">
                  <h3 class="text-white font-medium text-xs leading-tight line-clamp-2 h-6">
                    {{ product.name }}
                  </h3>
                  
                  <div class="space-y-1">
                    <p class="text-white font-bold text-xs">RwF {{ formatPrice(product.price) }}</p>
                    <p v-if="product.can_have_miles" class="text-gray-400 text-xs">
                      {{ formatPrice(product.miles_reward) }} miles
                    </p>
                  </div>
                  
                  <div class="flex space-x-1 pt-1">
                    <button
                      @click="addToCart(product.id)"
                      class="flex-1 px-1 py-1 bg-gray-800 text-yellow-400 border border-gray-700 rounded text-xs hover:bg-gray-700"
                    >
                      +
                    </button>
                    <button
                      @click="buyNow(product.id)"
                      class="flex-1 px-1 py-1 bg-yellow-400 text-black rounded text-xs hover:bg-yellow-300"
                    >
                      Buy
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Pagination -->
          <div v-if="pagination.last_page > 1" class="mt-8 flex justify-center gap-2">
            <button
              v-for="page in pagination.last_page"
              :key="page"
              @click="goToPage(page)"
              :class="[
                'px-4 py-2 rounded-lg transition',
                page === pagination.current_page
                  ? 'bg-yellow-400 text-black'
                  : 'bg-gray-800 text-gray-400 hover:bg-gray-700'
              ]"
            >
              {{ page }}
            </button>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else class="text-center text-gray-400 py-20">
          <h2 class="text-2xl font-bold mb-4">No products found</h2>
          <p>Try adjusting your filters or search terms.</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted, watch } from 'vue'
import { debounce } from 'lodash-es'
import axios from 'axios'

const props = defineProps({
  categorySlug: String,
  initialCategory: Object,
  initialProducts: Array,
  initialSubcategories: Array,
  initialVendors: Array,
  initialFilters: Object
})

const loading = ref(false)
const products = ref(props.initialProducts || [])
const category = ref(props.initialCategory || {})
const subcategories = ref(props.initialSubcategories || [])
const vendors = ref(props.initialVendors || [])

const filters = reactive({
  q: props.initialFilters?.q || '',
  sub: props.initialFilters?.sub || [],
  brand: props.initialFilters?.brand || [],
  min_price: props.initialFilters?.min_price || null,
  max_price: props.initialFilters?.max_price || null,
  sort: props.initialFilters?.sort || 'newest'
})

const pagination = reactive({
  current_page: 1,
  last_page: 1,
  total: 0,
  per_page: 12
})

const fetchProducts = async (page = 1) => {
  loading.value = true
  try {
    const params = new URLSearchParams({
      q: filters.q || '',
      min_price: filters.min_price || '',
      max_price: filters.max_price || '',
      sort: filters.sort,
      page
    })
    
    filters.sub.forEach(id => params.append('sub[]', id))
    filters.brand.forEach(id => params.append('brand[]', id))

    const response = await axios.get(`/api/categories/${props.categorySlug}/products?${params}`)
    
    products.value = response.data.data
    Object.assign(pagination, response.data.meta)
  } catch (error) {
    console.error('Failed to fetch products:', error)
  } finally {
    loading.value = false
  }
}

const debouncedFetch = debounce(() => fetchProducts(), 300)

const toggleSubcategory = (id) => {
  const index = filters.sub.indexOf(id)
  if (index > -1) {
    filters.sub.splice(index, 1)
  } else {
    filters.sub.push(id)
  }
  fetchProducts()
}

const clearSubcategoryFilter = () => {
  filters.sub = []
  fetchProducts()
}

const addToCart = async (productId) => {
  try {
    const response = await axios.post('/api/cart/add', {
      product_id: productId,
      quantity: 1
    })
    alert(response.data.message || 'Added to cart!')
  } catch (error) {
    console.error('Failed to add to cart:', error)
  }
}

const buyNow = async (productId) => {
  try {
    await axios.post('/api/cart/buy', {
      product_id: productId,
      quantity: 1
    })
    window.location.href = '/checkout'
  } catch (error) {
    console.error('Failed to buy:', error)
  }
}

const goToPage = (page) => {
  fetchProducts(page)
  window.scrollTo({ top: 0, behavior: 'smooth' })
}

const goBack = () => {
  window.history.back()
}

const formatPrice = (price) => {
  return new Intl.NumberFormat('en-RW').format(price)
}

const handleImageError = (e) => {
  e.target.src = 'data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" width="180" height="240"><rect fill="%23374151"/><text x="90" y="120" font-size="12" fill="%239CA3AF" text-anchor="middle">No Image</text></svg>'
}

const getSubcategoryIcon = (name) => {
  const icons = {
    wine: '🍷',
    whiskey: '🥃',
    vodka: '🍸',
    champagne: '🍾',
    rum: '🍹',
    gin: '🍸',
    beer: '🍺'
  }
  return icons[name.toLowerCase()] || '🏺'
}

onMounted(() => {
  // Use initial server-rendered data, no need to fetch again
})
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: #374151;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #6B7280;
  border-radius: 2px;
}
</style>
