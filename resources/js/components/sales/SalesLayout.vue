<template>
  <div class="min-h-screen bg-gray-50" data-admin-shell>
    <!-- Mobile sidebar overlay -->
    <div
      v-show="sidebarOpen"
      class="fixed inset-0 bg-black/40 z-40 lg:hidden"
      @click="sidebarOpen = false"
    ></div>

    <!-- Sidebar -->
    <aside
      class="fixed inset-y-0 left-0 w-64 bg-admin-black text-gray-100 shadow-lg z-50 transform transition-transform duration-200 ease-in-out lg:translate-x-0"
      :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    >
      <div class="flex flex-col h-full">
        <!-- Brand -->
        <div class="flex items-center justify-between h-14 border-b border-admin-forest px-4">
          <a href="/sales/dashboard" class="flex items-center gap-3 min-w-0">
            <img
              src="/image/logo.png"
              alt="Toonga"
              class="h-8 w-auto object-contain"
            />
            <span class="text-xs font-semibold text-gray-100 truncate">Toonga Sales</span>
          </a>
          <button
            type="button"
            class="lg:hidden p-2 rounded-md text-gray-300 hover:bg-admin-forest"
            @click="sidebarOpen = false"
            aria-label="Close sidebar"
          >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Navigation -->
        <nav class="admin-scrollbar flex-1 px-3 py-3 space-y-1 overflow-y-auto">
          <a
            v-for="item in (nav || [])"
            :key="item.href"
            :href="item.href"
            class="group flex items-center px-3 py-1.5 text-xs font-semibold rounded-md transition-colors duration-200"
            :class="isActive(item.href)
              ? 'bg-admin-forest text-white'
              : 'text-gray-200 hover:bg-admin-forest hover:text-white'"
          >
            <component
              :is="item.icon || 'span'"
              class="mr-2.5 h-4 w-4 transition-colors duration-200"
              :class="isActive(item.href) ? 'text-gray-200' : 'text-gray-400 group-hover:text-gray-200'"
            />
            <span class="truncate">{{ item.label }}</span>
          </a>
        </nav>
      </div>
    </aside>

    <!-- Main content -->
    <main class="lg:ml-64">
      <!-- Top navigation -->
      <div class="admin-topbar sticky top-0 z-40 border-b border-admin-forest bg-gradient-to-r from-admin-black via-admin-forest to-admin-black">
        <div class="flex items-center justify-between h-12 px-3 sm:px-5">
          <div class="min-w-0">
            <h1 class="text-sm sm:text-base font-semibold text-white leading-tight truncate">{{ pageTitle }}</h1>
            <p v-if="pageDescription" class="text-[10px] sm:text-[11px] text-gray-200 mt-0.5 leading-snug truncate">{{ pageDescription }}</p>
          </div>

          <div class="flex items-center gap-2 sm:gap-3">
            <!-- Mobile menu button -->
            <button
              type="button"
              class="lg:hidden p-1.5 rounded-md text-gray-200 hover:bg-admin-forest"
              @click="sidebarOpen = true"
              aria-label="Open sidebar"
            >
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>

            <!-- Header actions -->
            <div
              v-if="$slots.headerActions"
              class="admin-topbar-actions hidden sm:flex items-center gap-2 text-xs
                [&>a]:inline-flex [&>a]:items-center [&>a]:gap-1.5 [&>a]:!px-3 [&>a]:!py-1.5 [&>a]:rounded-md [&>a]:font-semibold
                [&>button]:inline-flex [&>button]:items-center [&>button]:gap-1.5 [&>button]:!px-3 [&>button]:!py-1.5 [&>button]:rounded-md [&>button]:font-semibold
                [&>a]:!text-xs [&>button]:!text-xs"
            >
              <slot name="headerActions"></slot>
            </div>

            <!-- User summary + logout -->
            <div class="hidden sm:flex items-center gap-2">
              <div class="text-right">
                <div class="text-xs font-semibold text-white leading-none">{{ user.name || 'Sales User' }}</div>
                <div class="text-[10px] text-gray-300 leading-none mt-0.5">{{ user.email || '' }}</div>
              </div>
              <div class="h-6 w-6 rounded-full bg-admin-forest flex items-center justify-center text-gray-100 font-semibold text-[11px] overflow-hidden">
                {{ userInitials }}
              </div>
            </div>

            <form method="POST" action="/sales/logout" class="hidden sm:block">
              <input type="hidden" name="_token" :value="csrf" />
              <button
                type="submit"
                class="inline-flex items-center rounded-md bg-white/10 px-3 py-1.5 text-xs font-semibold text-white hover:bg-white/15"
              >
                Logout
              </button>
            </form>
          </div>
        </div>
      </div>

      <div class="p-3 sm:p-4">
        <slot />
      </div>
    </main>
  </div>
  
</template>

<script>
import { HomeIcon, BuildingStorefrontIcon, ShoppingBagIcon, ShoppingCartIcon, CreditCardIcon, DocumentTextIcon, UserPlusIcon, PlayCircleIcon, Cog6ToothIcon, TruckIcon, UsersIcon } from '@heroicons/vue/24/outline'

export default {
  name: 'SalesLayout',
  props: {
    pageTitle: { type: String, default: 'Dashboard' },
    pageDescription: { type: String, default: '' }
  },
  data() {
    return {
      sidebarOpen: false,
      nav: [
        { label: 'Dashboard', href: '/sales/dashboard', icon: HomeIcon },
        { label: 'Vendors', href: '/sales/vendors', icon: BuildingStorefrontIcon },
        { label: 'Vendor Onboarding', href: '/sales/vendors/create', icon: DocumentTextIcon },
        { label: 'Partner Onboarding', href: '/sales/partners/create', icon: UserPlusIcon },
        { label: 'User Accounts', href: '/sales/users', icon: UsersIcon },
        { label: 'Products', href: '/sales/products', icon: ShoppingBagIcon },
        { label: 'Toonga Stock', href: '/sales/toonga-stock', icon: ShoppingBagIcon },
        { label: 'Partner Offers', href: '/sales/offers', icon: DocumentTextIcon },
        { label: 'Orders', href: '/sales/orders', icon: ShoppingCartIcon },
        { label: 'Deliveries', href: '/sales/deliveries', icon: TruckIcon },
        { label: 'Driver Portal', href: '/driver/login', icon: TruckIcon },
        { label: 'Payments', href: '/sales/payments', icon: CreditCardIcon },
        { label: 'Reels & Offers', href: '/sales/reels', icon: PlayCircleIcon },
        { label: 'Contracts', href: '/sales/contracts', icon: DocumentTextIcon },
        { label: 'Media Library', href: '/sales/media', icon: DocumentTextIcon },
        { label: 'Profile Settings', href: '/sales/settings', icon: Cog6ToothIcon },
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
