<template>
  <div class="min-h-screen bg-gray-50 font-sans" data-admin-shell>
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
          <a href="/vendor/dashboard" class="flex items-center gap-3 min-w-0">
            <img src="/image/logo.png" alt="Toonga" class="h-8 w-auto object-contain" />
            <span class="text-xs font-semibold text-gray-100 truncate">Toonga Vendor</span>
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
          <template v-for="item in (navigation || [])" :key="item.name">
            <div v-if="!item.children">
              <a
                :href="item.href"
                class="group flex items-center px-3 py-1.5 text-xs font-semibold rounded-md transition-colors duration-200"
                :class="isActive(item.href)
                  ? 'bg-admin-forest text-white'
                  : 'text-gray-200 hover:bg-admin-forest hover:text-white'"
              >
                <component
                  :is="item.iconCmp || 'span'"
                  class="mr-2.5 h-4 w-4 transition-colors duration-200"
                  :class="isActive(item.href) ? 'text-gray-200' : 'text-gray-400 group-hover:text-gray-200'"
                />
                <span class="truncate">{{ item.name }}</span>
              </a>
            </div>

            <div v-else>
              <button
                type="button"
                class="w-full text-left group flex items-center px-3 py-1.5 text-xs font-semibold rounded-md transition-colors duration-200"
                :class="isGroupOpen(item.name) || hasActiveChild(item)
                  ? 'bg-admin-forest text-white'
                  : 'text-gray-200 hover:bg-admin-forest hover:text-white'"
                @click.prevent="toggleGroup(item.name)"
              >
                <component
                  :is="item.iconCmp || 'span'"
                  class="mr-2.5 h-4 w-4 transition-colors duration-200"
                  :class="isGroupOpen(item.name) || hasActiveChild(item) ? 'text-gray-200' : 'text-gray-400 group-hover:text-gray-200'"
                />
                <span class="flex-1 truncate">{{ item.name }}</span>
                <svg class="w-4 h-4 transform transition-transform" :class="{ 'rotate-180': isGroupOpen(item.name) }" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.584l3.71-4.354a.75.75 0 111.14.976l-4.25 5a.75.75 0 01-1.14 0l-4.25-5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                </svg>
              </button>

              <div v-show="isGroupOpen(item.name)" class="mt-1 space-y-1 pl-10">
                <a
                  v-for="child in item.children"
                  :key="child.href"
                  :href="child.href"
                  class="block px-3 py-1.5 text-xs rounded-md transition-colors duration-150"
                  :class="isActive(child.href)
                    ? 'bg-admin-forest text-white font-semibold'
                    : 'text-gray-300 hover:bg-admin-forest hover:text-white'"
                >
                  {{ child.name }}
                </a>
              </div>
            </div>
          </template>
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

            <!-- Header actions (optional) -->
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
                <div class="text-xs font-semibold text-white leading-none">{{ userName || 'Vendor' }}</div>
                <div class="text-[10px] text-gray-300 leading-none mt-0.5">{{ userEmail || '' }}</div>
              </div>
              <div class="h-6 w-6 rounded-full bg-admin-forest flex items-center justify-center text-gray-100 font-semibold text-[11px] overflow-hidden">
                {{ userInitials }}
              </div>
            </div>

            <form method="POST" action="/vendor/logout" class="hidden sm:block">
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
import {
  HomeIcon,
  CubeIcon,
  Squares2X2Icon,
  ClipboardDocumentCheckIcon,
  BanknotesIcon,
  MegaphoneIcon,
  GiftIcon,
  StarIcon,
  ChartBarIcon,
  Cog6ToothIcon,
  LifebuoyIcon,
  MapPinIcon,
} from '@heroicons/vue/24/outline'

export default {
  name: 'VendorLayout',
  props: {
    pageTitle: { type: String, default: 'Vendor' },
    pageDescription: { type: String, default: '' }
  },
  data() {
    return {
      sidebarOpen: false,
      isLoaded: false,
      siteSettings: {},
      openGroups: {},
      navigation: [
        { name: 'Dashboard', href: '/vendor/dashboard', iconCmp: HomeIcon },
        { name: 'Product Management', href: '/vendor/products', iconCmp: CubeIcon },
        { name: 'Media Library', href: '/vendor/media', iconCmp: Squares2X2Icon },
        {
          name: 'Experiences',
          iconCmp: MapPinIcon,
          children: [
            { name: 'Dashboard', href: '/vendor/experience/dashboard' },
            { name: 'Experiences', href: '/vendor/experiences' },
            { name: 'Categories & Tags', href: '/vendor/experience/categories' },
            { name: 'Slots', href: '/vendor/experience/slots' },
            { name: 'Add-ons', href: '/vendor/experience/addons' },
            { name: 'Policies', href: '/vendor/experience/policies' },
            { name: 'Venues', href: '/vendor/experience/venues' },
            { name: 'Tables', href: '/vendor/experience/tables' },
            { name: 'Slot Inventory', href: '/vendor/experience/slot-inventory' },
            { name: 'My Bookings', href: '/vendor/experience/bookings' },
            { name: 'Tickets (QR)', href: '/vendor/experience/tickets' },
            { name: 'Experience Types', href: '/vendor/experience/types' },
            { name: 'Vibes', href: '/vendor/experience/vibes' },
          ],
        },
        { name: 'Orders & Sales', href: '/vendor/orders', iconCmp: ClipboardDocumentCheckIcon },
        { name: 'Payments & Payouts', href: '/vendor/payments', iconCmp: BanknotesIcon },
        { name: 'Reels Engagement', href: '/vendor/reels', iconCmp: MegaphoneIcon },
        { name: 'Cashback & Rewards', href: '/vendor/rewards', iconCmp: GiftIcon },
        { name: 'Reviews & Ratings', href: '/vendor/reviews', iconCmp: StarIcon },
        { name: 'Analytics', href: '/vendor/analytics', iconCmp: ChartBarIcon },
        { name: 'Reports & Downloads', href: '/vendor/reports', iconCmp: Squares2X2Icon },
        { name: 'Profile & Settings', href: '/vendor/profile', iconCmp: Cog6ToothIcon },
        { name: 'Support', href: '/vendor/support', iconCmp: LifebuoyIcon },
      ],
      userName: 'Vendor',
      userEmail: '',
    }
  },
  mounted() {
    try {
      this.siteSettings = window.siteSettings || {}
      this.isLoaded = true
      if (this.siteSettings.current_user_name) this.userName = this.siteSettings.current_user_name
      if (this.siteSettings.current_user_email) this.userEmail = this.siteSettings.current_user_email
    } catch (e) {}
    this.fetchVendorProfile()
    this.syncOpenGroups()
  },
  computed: {
    csrf() { return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' },
    userInitials() {
      const n = (this.userName || '').trim();
      if (!n) return 'V';
      const parts = n.split(/\s+/);
      return (parts[0][0] || 'V').toUpperCase() + (parts[1]?.[0] || '').toUpperCase();
    }
  },
  methods: {
    async fetchVendorProfile() {
      try {
        const res = await fetch('/api/vendor/profile', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) return
        const data = await res.json()
        const vendor = data?.vendor || {}
        if (vendor?.restaurant_enabled) {
          this.navigation.splice(this.navigation.length - 2, 0, {
            name: 'Restaurant Layout',
            href: '/vendor/restaurant-layout',
            iconCmp: Squares2X2Icon
          })
        }
      } catch (e) {}
    },
    isActive(href) { return window.location.pathname === href },
    hasActiveChild(item) {
      return (item.children || []).some((child) => this.isActive(child.href))
    },
    toggleGroup(name) {
      this.openGroups[name] = !this.openGroups[name]
    },
    isGroupOpen(name) {
      return !!this.openGroups[name]
    },
    syncOpenGroups() {
      (this.navigation || []).forEach((item) => {
        if (item.children && this.hasActiveChild(item)) {
          this.openGroups[item.name] = true
        }
      })
    },
  }
}
</script>
