<template>
  <div class="min-h-screen bg-gray-50 text-slate-900 relative">
    <transition name="fade">
      <div
        v-if="isSidebarOpen"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 lg:hidden"
        @click="closeSidebar"
      ></div>
    </transition>

    <aside
      class="fixed inset-y-0 left-0 w-72 bg-admin-black text-gray-100 z-50 shadow-xl border-r border-admin-forest transition-transform duration-300"
      :class="{ '-translate-x-full lg:translate-x-0': !isSidebarOpen }"
    >
      <div class="px-6 py-5 border-b border-admin-forest">
        <a href="/driver/dashboard" class="flex items-center gap-3">
          <img src="/image/logo.png" alt="Toonga" class="h-8 w-auto object-contain" />
          <div class="min-w-0">
            <p class="text-xs font-semibold text-gray-100 truncate">Toonga Driver</p>
            <p class="text-[10px] text-gray-300 truncate">Delivery Console</p>
          </div>
        </a>
      </div>

      <div class="px-6 py-4 border-b border-admin-forest/70">
        <div class="flex items-center gap-3">
          <div class="h-12 w-12 rounded-2xl bg-admin-forest text-gray-100 font-semibold text-lg flex items-center justify-center">
            {{ driverInitials }}
          </div>
          <div>
            <p class="text-sm font-semibold">{{ driver?.name || 'Driver' }}</p>
            <p class="text-xs text-gray-300">{{ driver?.email || 'Loading profile...' }}</p>
          </div>
        </div>
      </div>

      <nav class="px-4 py-4 space-y-1 overflow-y-auto h-[calc(100%-10.5rem)] custom-scroll">
        <a
          v-for="item in navigation"
          :key="item.href"
          :href="item.href"
          :class="navClasses(item)"
        >
          <span class="mr-3 inline-flex items-center justify-center h-9 w-9 rounded-xl bg-admin-forest/70 text-gray-100">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path :d="item.icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" />
            </svg>
          </span>
          <div class="flex-1">
            <p class="text-sm font-semibold">{{ item.name }}</p>
            <p v-if="item.description" class="text-[11px] text-white/60">{{ item.description }}</p>
          </div>
          <span
            v-if="item.badge"
            class="ml-2 text-[10px] px-1.5 py-0.5 rounded-full bg-admin-forest/60 text-gray-100"
          >
            {{ item.badge }}
          </span>
        </a>
      </nav>
    </aside>

    <div class="min-h-screen lg:pl-72 relative z-10">
      <header class="admin-topbar sticky top-0 z-30 border-b border-admin-forest bg-gradient-to-r from-admin-black via-admin-forest to-admin-black px-4 sm:px-6 lg:px-10 py-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-4">
          <button
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-2xl border border-admin-forest text-gray-200 hover:text-white"
            @click="toggleSidebar"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-gray-200">Driver Network</p>
            <h1 class="text-2xl font-semibold text-white">{{ pageTitle }}</h1>
            <p v-if="pageDescription" class="text-sm text-gray-200">{{ pageDescription }}</p>
          </div>
        </div>
        <div class="flex items-center gap-3">
          <div class="text-right hidden sm:block">
            <p class="text-sm font-semibold text-white">{{ driver?.name || 'Driver' }}</p>
            <p class="text-xs text-gray-200">{{ driver?.email || '...' }}</p>
          </div>
          <button
            @click="logout"
            class="inline-flex items-center gap-2 rounded-lg border border-admin-forest px-3 py-2 text-sm font-semibold text-white hover:bg-admin-forest/60"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
            </svg>
            Logout
          </button>
        </div>
      </header>
      <main class="px-4 sm:px-6 lg:px-10 py-6">
        <slot></slot>
      </main>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'DriverLayout',
  props: {
    pageTitle: { type: String, default: 'Driver Portal' },
    pageDescription: { type: String, default: '' }
  },
  data() {
    return {
      driver: null,
      isSidebarOpen: false,
      navigation: [
        {
          name: 'Dashboard',
          description: 'Assignments and KPIs',
          href: '/driver/dashboard',
          icon: 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'
        },
        {
          name: 'Deliveries',
          description: 'All assigned packages',
          href: '/driver/deliveries',
          icon: 'M4 7h13l4 4v7h-4a2 2 0 01-4 0H8a2 2 0 01-4 0H3V9a2 2 0 011-2z'
        },
        {
          name: 'Support',
          description: 'Reach coordinator',
          href: '/driver/support',
          icon: 'M18 13a4 4 0 00-8 0v1h8m-4 4v2m0 0H9m4 0h4M12 3a9 9 0 00-9 9v3a4 4 0 004 4h10a4 4 0 004-4v-3a9 9 0 00-9-9z'
        },
        {
          name: 'My Profile',
          description: 'Account & contact info',
          href: '/driver/profile',
          icon: 'M12 14a4 4 0 100-8 4 4 0 000 8zm0 2c-3.314 0-6 2.239-6 5v1h12v-1c0-2.761-2.686-5-6-5z'
        }
      ]
    }
  },
  mounted() {
    this.fetchDriver()
  },
  methods: {
    toggleSidebar() {
      this.isSidebarOpen = !this.isSidebarOpen
    },
    closeSidebar() {
      this.isSidebarOpen = false
    },
    isActive(href) {
      return window.location.pathname === href
    },
    navClasses(item) {
      return [
        'group flex items-start gap-3 px-3 py-3 rounded-2xl transition-all border border-transparent',
        this.isActive(item.href)
          ? 'bg-admin-forest/70 border-admin-forest text-white shadow-[0_15px_35px_rgba(15,23,42,0.35)]'
          : 'text-gray-200 hover:text-white hover:bg-admin-forest/40'
      ]
    },
    async fetchDriver() {
      try {
        const { data } = await axios.get('/api/driver/me', { withCredentials: true })
        this.driver = data?.driver || null
      } catch (error) {
        console.error('Failed to load driver profile', error)
      }
    },
    async logout() {
      try {
        await axios.post('/driver/logout', {}, { withCredentials: true })
      } catch (_) {
        // ignore
      } finally {
        window.location.href = '/driver/login'
      }
    }
  },
  computed: {
    driverInitials() {
      if (this.driver?.name) {
        return this.driver.name
          .split(' ')
          .filter(Boolean)
          .map(n => n[0]?.toUpperCase())
          .join('')
          .slice(0, 2)
      }
      return 'DR'
    }
  }
}
</script>
