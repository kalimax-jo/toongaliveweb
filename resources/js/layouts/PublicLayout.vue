<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Top Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <!-- Logo -->
          <div class="flex items-center">
            <a href="/" class="flex items-center">
              <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">
                Toonga
              </span>
            </a>
          </div>

          <!-- Search Bar (Desktop) -->
          <div class="hidden md:flex flex-1 max-w-2xl mx-8">
            <div class="relative w-full">
              <input
                v-model="searchQuery"
                @keyup.enter="handleSearch"
                type="text"
                placeholder="Search products, reels, categories..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
              />
              <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
              </svg>
            </div>
          </div>

          <!-- Right Menu -->
          <div class="flex items-center gap-4">
            <!-- Reels Link -->
            <a href="/reels" class="hidden sm:flex items-center gap-2 px-3 py-2 text-gray-700 hover:text-purple-600 transition-colors">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
              </svg>
              <span class="font-medium">Reels</span>
            </a>

            <!-- Cart -->
            <button class="relative p-2 text-gray-700 hover:text-purple-600 transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
              </svg>
              <span v-if="cartCount > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full w-5 h-5 flex items-center justify-center">
                {{ cartCount }}
              </span>
            </button>

            <!-- User Menu -->
            <div class="relative">
              <button @click="showUserMenu = !showUserMenu" class="flex items-center gap-2 p-2 text-gray-700 hover:text-purple-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
              </button>
              
              <!-- Dropdown -->
              <div v-if="showUserMenu" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50">
                <a href="/login" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign In</a>
                <a href="/register" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Sign Up</a>
                <a href="/orders" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Orders</a>
                <a href="/saved" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Saved Items</a>
              </div>
            </div>
          </div>
        </div>

        <!-- Mobile Search -->
        <div class="md:hidden pb-3">
          <div class="relative">
            <input
              v-model="searchQuery"
              @keyup.enter="handleSearch"
              type="text"
              placeholder="Search..."
              class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-purple-500"
            />
            <svg class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
          </div>
        </div>
      </div>
    </nav>

    <!-- Categories Bar -->
    <div class="bg-white border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-6 py-3 overflow-x-auto scrollbar-hide">
          <a v-for="category in categories" :key="category.id" 
             :href="`/category/${category.slug}`" 
             class="flex items-center gap-2 px-3 py-2 rounded-full hover:bg-gray-100 transition-colors whitespace-nowrap text-sm font-medium text-gray-700 hover:text-purple-600">
            {{ category.name }}
          </a>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <main>
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
          <!-- Brand -->
          <div>
            <h3 class="text-2xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent mb-4">
              Toonga
            </h3>
            <p class="text-gray-400 text-sm">
              Your marketplace for everything. Shop, discover, and connect.
            </p>
          </div>

          <!-- Shop -->
          <div>
            <h4 class="font-semibold mb-4">Shop</h4>
            <ul class="space-y-2 text-sm text-gray-400">
              <li><a href="/category/electronics" class="hover:text-white">Electronics</a></li>
              <li><a href="/category/cars" class="hover:text-white">Cars</a></li>
              <li><a href="/category/houses" class="hover:text-white">Houses</a></li>
              <li><a href="/category/travel" class="hover:text-white">Travel</a></li>
              <li><a href="/reels" class="hover:text-white">Nightlife</a></li>
            </ul>
          </div>

          <!-- Support -->
          <div>
            <h4 class="font-semibold mb-4">Support</h4>
            <ul class="space-y-2 text-sm text-gray-400">
              <li><a href="/help" class="hover:text-white">Help Center</a></li>
              <li><a href="/contact" class="hover:text-white">Contact Us</a></li>
              <li><a href="/returns" class="hover:text-white">Returns</a></li>
              <li><a href="/shipping" class="hover:text-white">Shipping Info</a></li>
            </ul>
          </div>

          <!-- Company -->
          <div>
            <h4 class="font-semibold mb-4">Company</h4>
            <ul class="space-y-2 text-sm text-gray-400">
              <li><a href="/about" class="hover:text-white">About Us</a></li>
              <li><a href="/careers" class="hover:text-white">Careers</a></li>
              <li><a href="/terms" class="hover:text-white">Terms</a></li>
              <li><a href="/privacy" class="hover:text-white">Privacy</a></li>
            </ul>
          </div>
        </div>

        <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
          © 2025 Toonga. All rights reserved.
        </div>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const searchQuery = ref('');
const showUserMenu = ref(false);
const cartCount = ref(0);
const categories = ref([]);

onMounted(async () => {
  try {
    const response = await axios.get('/api/categories');
    categories.value = response.data.slice(0, 8); // Show top 8 categories
  } catch (error) {
    console.error('Failed to load categories:', error);
  }
});

const handleSearch = () => {
  if (searchQuery.value.trim()) {
    window.location.href = `/search?q=${encodeURIComponent(searchQuery.value)}`;
  }
};

// Close dropdown when clicking outside
if (typeof window !== 'undefined') {
  window.addEventListener('click', (e) => {
    if (!e.target.closest('.relative')) {
      showUserMenu.value = false;
    }
  });
}
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar {
  display: none;
}
.scrollbar-hide {
  -ms-overflow-style: none;
  scrollbar-width: none;
}
</style>
