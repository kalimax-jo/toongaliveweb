<template>
  <div class="min-h-screen bg-gray-50">
    <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200">
      <div class="h-16 flex items-center px-4 border-b border-gray-200">
        <div class="flex items-center gap-2">
          <div class="bg-indigo-600 text-white rounded-md p-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h7v7H3V3zm0 11h7v7H3v-7zm11-11h7v7h-7V3zm0 11h7v7h-7v-7z"/>
            </svg>
          </div>
          <h1 class="text-lg font-semibold">Sales Portal</h1>
        </div>
      </div>
      <nav class="p-4 space-y-1">
        <a v-for="item in (nav || [])" :key="item.href" :href="item.href"
           class="flex items-center gap-3 px-3 py-2 rounded-md text-sm hover:bg-gray-100"
           :class="{ 'bg-gray-100 font-medium text-gray-900': isActive(item.href), 'text-gray-700': !isActive(item.href) }">
          <component :is="item.icon || 'span'" class="w-5 h-5" />
          <span>{{ item.label }}</span>
        </a>
      </nav>
    </aside>
    <main class="ml-64">
      <div class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6">
        <div>
          <h2 class="text-xl font-semibold">{{ pageTitle }}</h2>
          <p v-if="pageDescription" class="text-sm text-gray-500">{{ pageDescription }}</p>
        </div>
        <div class="flex items-center gap-4">
          <div class="text-right">
            <div class="text-sm font-medium text-gray-900">{{ user.name || 'Sales User' }}</div>
            <div class="text-xs text-gray-500">{{ user.email || '' }}</div>
          </div>
          <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center text-xs font-semibold text-gray-700">
            {{ userInitials }}
          </div>
          <form method="POST" action="/sales/logout">
            <input type="hidden" name="_token" :value="csrf"/>
            <button class="text-sm px-3 py-2 rounded-md bg-gray-900 text-white">Logout</button>
          </form>
        </div>
      </div>
      <div class="p-6">
        <slot />
      </div>
    </main>
  </div>
  
</template>

<script>
import { HomeIcon, BuildingStorefrontIcon, ShoppingBagIcon, ShoppingCartIcon, CreditCardIcon, DocumentTextIcon } from '@heroicons/vue/24/outline'

export default {
  name: 'SalesLayout',
  props: {
    pageTitle: { type: String, default: 'Dashboard' },
    pageDescription: { type: String, default: '' }
  },
  data() {
    return {
      nav: [
        { label: 'Dashboard', href: '/sales/dashboard', icon: HomeIcon },
        { label: 'Vendors', href: '/sales/vendors', icon: BuildingStorefrontIcon },
        { label: 'Products', href: '/sales/products', icon: ShoppingBagIcon },
        { label: 'Orders', href: '/sales/orders', icon: ShoppingCartIcon },
        { label: 'Payments', href: '/sales/payments', icon: CreditCardIcon },
        { label: 'Contracts', href: '/sales/contracts', icon: DocumentTextIcon },
      ],
      user: { name: '', email: '' }
    }
  },
  
  methods: {
    isActive(href) { return window.location.pathname === href }
  },
  mounted() {
    // Load current sales user info
    fetch('/api/sales/me', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
      .then(r => r.ok ? r.json() : null)
      .then(data => { if (data) this.user = { name: data.name, email: data.email } })
      .catch(() => {})
  },
  computed: {
    csrf() { return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' },
    userInitials() {
      const n = (this.user.name || '').trim();
      if (!n) return 'S';
      const parts = n.split(/\s+/);
      return (parts[0][0] || 'S').toUpperCase() + (parts[1]?.[0] || '').toUpperCase();
    }
  }
}
</script>
