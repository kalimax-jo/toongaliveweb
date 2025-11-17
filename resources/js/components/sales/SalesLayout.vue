<template>
  <div class="min-h-screen bg-slate-50 text-slate-900">
    <transition name="fade">
      <div
        v-if="isSidebarOpen"
        class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 lg:hidden"
        @click="closeSidebar"
      ></div>
    </transition>

    <aside
      class="fixed inset-y-0 left-0 w-72 bg-slate-950 text-slate-100 shadow-2xl z-50 transition-transform duration-300"
      :class="{ '-translate-x-full lg:translate-x-0': !isSidebarOpen }"
    >
      <div class="h-20 flex items-center px-6 border-b border-white/10">
        <div class="flex items-center gap-3">
          <div class="bg-indigo-500/20 text-white rounded-2xl p-3 border border-indigo-500/40">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h7v7H3V3zm0 11h7v7H3v-7zm11-11h7v7h-7V3zm0 11h7v7h-7v-7z"/>
            </svg>
          </div>
          <div>
            <p class="text-xs uppercase tracking-[0.3em] text-white/60">Toonga</p>
            <h1 class="text-lg font-semibold">Sales Portal</h1>
          </div>
        </div>
      </div>
      <nav class="px-4 pt-6 pb-8 space-y-1 text-sm overflow-y-auto h-[calc(100%-5rem)]">
        <a
          v-for="item in (nav || [])"
          :key="item.href"
          :href="item.href"
          class="flex items-center gap-3 px-4 py-2 rounded-xl transition-all"
          :class="navClasses(item.href)"
          @click="handleNavClick(item.href)"
        >
          <component :is="item.icon || 'span'" class="w-5 h-5" />
          <span>{{ item.label }}</span>
        </a>
      </nav>
    </aside>

    <div class="min-h-screen lg:pl-72 flex flex-col">
      <header class="sticky top-0 z-30 bg-gradient-to-r from-white via-white to-slate-50/80 backdrop-blur border-b border-white/70 shadow-[0_10px_30px_-25px_rgb(15,23,42)] px-5 sm:px-8 py-4 sm:py-5 flex flex-wrap items-center gap-4 sm:gap-6 justify-between">
        <div class="flex flex-col gap-1">
          <div class="inline-flex items-center gap-2 text-xs uppercase tracking-wide text-slate-500">
            <button
              class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-slate-200 text-slate-600"
              @click="toggleSidebar"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse hidden sm:inline-block"></span>
            Sales Ops Control
          </div>
          <div>
            <h2 class="text-2xl font-semibold text-slate-900">{{ pageTitle }}</h2>
            <p v-if="pageDescription" class="text-sm text-slate-500">{{ pageDescription }}</p>
          </div>
        </div>
        <div class="flex flex-wrap items-center gap-3 sm:gap-5">
          <div v-if="$slots.headerActions" class="flex flex-wrap items-center gap-2">
            <slot name="headerActions"></slot>
          </div>
          <div class="hidden lg:block h-10 w-px bg-slate-200"></div>
          <div class="relative">
            <button
              class="relative inline-flex items-center justify-center w-10 h-10 rounded-full border border-slate-200 text-slate-600 hover:text-indigo-600 hover:border-indigo-200"
              @click.stop="toggleNotifications"
              ref="notificationButton"
            >
              <BellIcon class="w-5 h-5" />
              <span
                v-if="notificationTotal > 0"
                class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center rounded-full bg-rose-500 px-1.5 text-[10px] font-semibold text-white"
              >
                {{ notificationTotal }}
              </span>
            </button>
            <transition name="fade">
              <div
                v-if="showNotifications"
                ref="notificationPanel"
                class="absolute right-0 mt-3 w-72 rounded-2xl border border-slate-100 bg-white p-4 text-sm shadow-xl"
              >
                <div class="flex items-center justify-between">
                  <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Updates (last 24h)</p>
                  <button class="text-xs font-semibold text-indigo-600" @click="fetchNotifications">Refresh</button>
                </div>
                <div v-if="notificationsLoading" class="py-6 text-center text-slate-400 text-xs">Loading...</div>
                <div v-else-if="notificationsError" class="py-4 text-xs text-rose-500">{{ notificationsError }}</div>
                <ul v-else class="mt-3 space-y-2">
                  <li
                    v-for="item in notificationItems"
                    :key="item.key"
                    class="flex items-center justify-between rounded-xl border border-slate-100 bg-slate-50 px-3 py-2"
                  >
                    <div>
                      <p class="text-xs font-semibold text-slate-900">{{ item.label }}</p>
                      <p class="text-[11px] text-slate-500">{{ item.helper }}</p>
                    </div>
                    <span class="text-sm font-semibold text-slate-900">{{ item.value }}</span>
                  </li>
                  <li v-if="notificationTotal === 0" class="rounded-xl border border-dashed border-slate-200 px-3 py-4 text-center text-xs text-slate-400">
                    No new approvals or tickets in the last day.
                  </li>
                </ul>
              </div>
            </transition>
          </div>
          <div class="flex items-center gap-3">
            <div class="relative">
              <img
                v-if="userAvatar"
                :src="userAvatar"
                alt="Sales avatar"
                class="w-11 h-11 rounded-full object-cover border border-white shadow-md"
              />
              <div
                v-else
                class="w-11 h-11 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm font-semibold border border-indigo-200">
                {{ userInitials }}
              </div>
              <span class="absolute bottom-0 right-0 block w-2.5 h-2.5 bg-emerald-500 rounded-full border border-white"></span>
            </div>
            <div class="text-right">
              <p class="text-sm font-semibold text-slate-900">{{ user.name || 'Sales User' }}</p>
              <p class="text-xs text-slate-500">{{ user.email || '' }}</p>
            </div>
            <form method="POST" action="/sales/logout">
              <input type="hidden" name="_token" :value="csrf" />
              <button class="text-xs font-semibold px-3.5 py-2 rounded-full border border-slate-200 hover:border-slate-300 hover:bg-slate-50 transition">
                Logout
              </button>
            </form>
          </div>
        </div>
      </header>

      <main class="flex-1 px-6 sm:px-8 py-8">
        <slot />
      </main>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import { HomeIcon, BuildingStorefrontIcon, ShoppingBagIcon, ShoppingCartIcon, CreditCardIcon, DocumentTextIcon, UserPlusIcon, PlayCircleIcon, Cog6ToothIcon, ChatBubbleLeftRightIcon, ChartBarIcon, DocumentChartBarIcon, BellIcon } from '@heroicons/vue/24/outline'

export default {
  name: 'SalesLayout',
  components: { BellIcon },
  props: {
    pageTitle: { type: String, default: 'Dashboard' },
    pageDescription: { type: String, default: '' }
  },
  data() {
    return {
      nav: [
        { label: 'Dashboard', href: '/sales/dashboard', icon: HomeIcon },
        { label: 'Vendors', href: '/sales/vendors', icon: BuildingStorefrontIcon },
        { label: 'Vendor Onboarding', href: '/sales/vendors/create', icon: DocumentTextIcon },
        { label: 'Partner Onboarding', href: '/sales/partners/create', icon: UserPlusIcon },
        { label: 'Products', href: '/sales/products', icon: ShoppingBagIcon },
        { label: 'Partner Offers', href: '/sales/offers', icon: DocumentTextIcon },
        { label: 'Orders', href: '/sales/orders', icon: ShoppingCartIcon },
        { label: 'Payments', href: '/sales/payments', icon: CreditCardIcon },
        { label: 'Analytics', href: '/sales/analytics', icon: ChartBarIcon },
        { label: 'Reports', href: '/sales/reports', icon: DocumentChartBarIcon },
        { label: 'Raised Tickets', href: '/sales/tickets', icon: ChatBubbleLeftRightIcon },
        { label: 'Reels & Offers', href: '/sales/reels', icon: PlayCircleIcon },
        { label: 'Contracts', href: '/sales/contracts', icon: DocumentTextIcon },
        { label: 'Profile Settings', href: '/sales/settings', icon: Cog6ToothIcon },
      ],
      user: { name: '', email: '', avatar_url: '' },
      isSidebarOpen: false,
      notifications: {
        vendor_approved: 0,
        product_approved: 0,
        reel_approved: 0,
        new_tickets: 0,
        total: 0,
      },
      showNotifications: false,
      notificationsLoading: false,
      notificationsError: '',
    }
  },
  
  methods: {
    toggleSidebar() {
      this.isSidebarOpen = !this.isSidebarOpen
    },
    closeSidebar() {
      this.isSidebarOpen = false
    },
    handleNavClick(href) {
      if (window.innerWidth < 1024) {
        this.closeSidebar()
      }
      return href
    },
    isActive(href) {
      const current = window.location.pathname || '/'
      if (href === '/') return current === '/'
      return current === href || current.startsWith(href + '/')
    },
    navClasses(href) {
      const active = this.isActive(href)
      return active
        ? 'bg-white/10 text-white font-semibold shadow-inner shadow-black/20'
        : 'text-slate-400 hover:text-white hover:bg-white/5'
    },
    async ensureFavicon() {
      if (typeof document === 'undefined') return
      try {
        const href = await this.resolveFaviconHref()
        if (!href) return
        const head = document.head || document.getElementsByTagName('head')[0]
        const rels = ['icon', 'shortcut icon', 'apple-touch-icon']
        rels.forEach(rel => {
          let link = head.querySelector(`link[rel="${rel}"]`)
          if (!link) {
            link = document.createElement('link')
            link.rel = rel
            head.appendChild(link)
          }
          link.type = 'image/png'
          link.href = href
        })
      } catch (_) {
        // ignore
      }
    },
    async resolveFaviconHref() {
      if (typeof window === 'undefined') return null
      const existingLinks = Array.from(document.querySelectorAll('link[rel="icon"], link[rel="shortcut icon"]'))
        .map(node => node.getAttribute('href'))
        .filter(Boolean)
      const settings = window.siteSettings || window.settings || {}
      const candidates = [
        ...existingLinks,
        settings.site_favicon,
        settings.favicon,
        '/image/logo.png',
        '/favicon.ico',
      ].filter(Boolean)

      for (const candidate of candidates) {
        const normalized = this.normalizeFaviconCandidate(candidate)
        if (!normalized) continue
        if (normalized.startsWith('data:')) {
          return normalized
        }
        const absolute = this.asAbsoluteUrl(normalized)
        if (absolute && await this.canUseFavicon(absolute)) {
          return absolute
        }
      }

      return null
    },
    normalizeFaviconCandidate(candidate) {
      if (!candidate) return null
      if (candidate.startsWith('data:')) return candidate
      if (/^https?:\/\//i.test(candidate) || candidate.startsWith('/') || candidate.startsWith('//')) return candidate
      if (candidate.startsWith('storage/')) {
        return `/${candidate.replace(/^\/+/, '')}`
      }
      return `/storage/${candidate.replace(/^\/+/, '')}`
    },
    asAbsoluteUrl(path) {
      if (!path) return null
      if (path.startsWith('data:')) return path
      if (/^https?:\/\//i.test(path)) return path
      if (path.startsWith('//')) {
        return `${window.location.protocol}${path}`
      }
      return `${window.location.origin}${path.startsWith('/') ? path : `/${path}`}`
    },
    async canUseFavicon(url) {
      if (!url || url.startsWith('data:')) return Boolean(url)
      try {
        const response = await fetch(url, { method: 'HEAD', cache: 'no-store' })
        return response.ok
      } catch (_) {
        return false
      }
    },
    async fetchNotifications() {
      if (this.notificationsLoading) return
      this.notificationsLoading = true
      this.notificationsError = ''
      try {
        const { data } = await axios.get('/api/sales/notifications', { withCredentials: true })
        this.notifications = Object.assign({}, this.notifications, data || {})
      } catch (error) {
        console.error('Failed to load notifications', error)
        this.notificationsError = 'Unable to load notifications'
      } finally {
        this.notificationsLoading = false
      }
    },
    toggleNotifications() {
      this.showNotifications = !this.showNotifications
      if (this.showNotifications && !this.notificationsLoading) {
        this.fetchNotifications()
      }
    },
    handleGlobalClick(event) {
      const panel = this.$refs.notificationPanel
      const button = this.$refs.notificationButton
      if (!this.showNotifications) return
      if (panel && panel.contains(event.target)) return
      if (button && button.contains(event.target)) return
      this.showNotifications = false
    },
  },
  mounted() {
    if (typeof window !== 'undefined') {
      window.salesMode = true
    }
    // Load current sales user info
    fetch('/api/sales/me', { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
      .then(r => r.ok ? r.json() : null)
      .then(data => {
        if (data) {
          this.user = { name: data.name, email: data.email, avatar_url: data.avatar_url ?? '' }
        }
      })
      .catch(() => {})

    this.ensureFavicon()
    this.fetchNotifications()
    document.addEventListener('click', this.handleGlobalClick)
  },
  beforeUnmount() {
    if (typeof window !== 'undefined' && window.salesMode) {
      delete window.salesMode
    }
    document.removeEventListener('click', this.handleGlobalClick)
  },
  computed: {
    csrf() { return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '' },
    userInitials() {
      const n = (this.user.name || '').trim();
      if (!n) return 'S';
      const parts = n.split(/\s+/);
      return (parts[0][0] || 'S').toUpperCase() + (parts[1]?.[0] || '').toUpperCase();
    },
    userAvatar() {
      return this.user.avatar_url || null
    },
    notificationTotal() {
      return Number(this.notifications.total || 0)
    },
    notificationItems() {
      return [
        { key: 'vendor_approved', label: 'Vendors approved', value: this.notifications.vendor_approved || 0, helper: 'Approved vendors' },
        { key: 'product_approved', label: 'Products approved', value: this.notifications.product_approved || 0, helper: 'Approved catalog items' },
        { key: 'reel_approved', label: 'Reels approved', value: this.notifications.reel_approved || 0, helper: 'Published reels' },
        { key: 'new_tickets', label: 'New tickets', value: this.notifications.new_tickets || 0, helper: 'Ticket activity' },
      ]
    },
  }
}
</script>
