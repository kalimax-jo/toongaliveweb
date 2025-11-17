<template>
  <div class="min-h-screen bg-white text-gray-900 relative">
    <div class="pointer-events-none absolute -top-40 right-0 h-72 w-72 rounded-full bg-amber-300/20 blur-[160px]"></div>
    <div class="pointer-events-none absolute bottom-0 -left-20 h-72 w-72 rounded-full bg-orange-200/30 blur-[180px]"></div>

    <transition name="fade">
      <div
        v-if="isSidebarOpen"
        class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-40 lg:hidden"
        @click="closeSidebar"
      ></div>
    </transition>

    <aside
      class="fixed inset-y-0 left-0 w-72 bg-[#080808]/95 backdrop-blur-xl border-r border-amber-500/20 shadow-[0_0_45px_rgba(255,176,0,0.08)] z-50 transition-transform duration-300"
      :class="{ '-translate-x-full lg:translate-x-0': !isSidebarOpen }"
    >
      <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div v-if="vendorLogo" class="h-12 w-12 rounded-2xl border border-white/10 overflow-hidden bg-white/5 flex items-center justify-center">
            <img :src="vendorLogo" alt="Vendor logo" class="h-full w-full object-cover" />
          </div>
          <div v-else class="bg-gradient-to-br from-amber-400 to-orange-500 text-black rounded-2xl p-3 border border-white/10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z" />
            </svg>
          </div>
          <div>
            <p class="text-[10px] uppercase tracking-[0.5em] text-amber-200/80">Toonga Vendor account</p>
            <p class="text-lg font-semibold text-white">{{ brandName }}</p>
          </div>
        </div>
      </div>

      <nav class="px-4 py-5 space-y-1 overflow-y-auto h-[calc(100%-5.5rem)] custom-scroll">
        <a
          v-for="item in navigation"
          :key="item.href"
          :href="item.href"
          :aria-disabled="item.disabled ? 'true' : null"
          @click="item.disabled && $event.preventDefault()"
          :class="navClasses(item)"
        >
          <span class="mr-3 relative inline-flex">
            <component
              :is="item.iconCmp"
              class="w-5 h-5"
              :class="isActive(item.href) ? 'text-white' : 'text-white/60 group-hover:text-white'"
            />
            <span
              v-if="item.href === '/vendor/support' && supportAlert"
              class="absolute -top-0.5 -right-0.5 inline-flex h-2.5 w-2.5 rounded-full bg-rose-400 shadow-[0_0_10px_rgba(251,113,133,0.8)] animate-pulse"
              aria-label="New support reply"
            ></span>
          </span>
          <span class="flex-1">{{ item.name }}</span>
          <span
            v-if="item.badge"
            class="ml-2 text-[10px] px-1.5 py-0.5 rounded-full bg-white/10 text-white/80"
          >
            {{ item.badge }}
          </span>
        </a>
      </nav>
    </aside>

    <div class="min-h-screen lg:pl-72 relative z-10">
      <header
        class="sticky top-0 z-30 bg-white/95 backdrop-blur-xl border-b border-amber-200 shadow-[0_10px_30px_rgba(15,23,42,0.08)] px-4 sm:px-6 lg:px-10 py-4 flex flex-wrap gap-4 items-center justify-between"
      >
        <div class="flex items-center gap-4">
          <button
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-2xl border border-gray-200 text-gray-600 hover:text-gray-900"
            @click="toggleSidebar"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <div>
            <p class="text-[11px] uppercase tracking-[0.35em] text-amber-600">Vendor Growth Hub</p>
            <div class="flex flex-col sm:flex-row sm:items-center sm:gap-3">
              <h1 class="text-2xl font-semibold text-amber-700">{{ pageTitle }}</h1>
              <p class="text-sm font-semibold text-gray-600">
                {{ brandName }}
              </p>
            </div>
            <p v-if="pageDescription" class="text-sm text-gray-500">{{ pageDescription }}</p>
          </div>
        </div>

        <div class="flex items-center gap-4">
          <div v-if="$slots.headerActions" class="hidden md:flex items-center gap-2">
            <slot name="headerActions"></slot>
          </div>
          <div class="relative">
            <button
              class="relative inline-flex items-center justify-center w-10 h-10 rounded-2xl border border-gray-200 text-gray-500 hover:text-gray-900 hover:border-amber-400/60"
              @click.stop="toggleNotifications"
              ref="notificationButton"
            >
              <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                aria-hidden="true"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.6"
                  d="M15 17h5l-1.405-1.405C18.21 14.21 18 13.702 18 13.172V11a6 6 0 00-5-5.917V4a1 1 0 10-2 0v1.083A6 6 0 006 11v2.172c0 .53-.21 1.038-.595 1.423L4 17h5m6 0a3 3 0 01-6 0h6z"
                />
              </svg>
              <span
                v-if="notificationCount > 0"
                class="absolute -top-1 -right-1 inline-flex items-center justify-center rounded-full bg-rose-500 px-1.5 text-[10px] font-semibold text-white"
              >
                {{ notificationCount }}
              </span>
            </button>
            <transition name="fade">
              <div
                v-if="showNotifications"
                ref="notificationPanel"
                class="absolute right-0 mt-3 w-72 rounded-2xl border border-gray-100 bg-white p-4 text-sm shadow-xl z-40"
              >
                <div class="flex items-center justify-between">
                  <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Latest updates</p>
                  <button class="text-xs font-semibold text-amber-600 hover:text-amber-700" @click="fetchNotifications">Refresh</button>
                </div>
                <div v-if="notificationsLoading" class="py-6 text-center text-gray-400 text-xs">Loading...</div>
                <div v-else-if="notificationsError" class="py-4 text-xs text-rose-500">{{ notificationsError }}</div>
                <ul v-else class="mt-3 space-y-2">
                  <li
                    v-for="item in notificationItems"
                    :key="item.key"
                    class="flex items-center justify-between rounded-xl border border-gray-100 bg-gray-50 px-3 py-2"
                  >
                    <div>
                      <p class="text-xs font-semibold text-gray-900">{{ item.label }}</p>
                      <p class="text-[11px] text-gray-500">{{ item.helper }}</p>
                    </div>
                    <span class="text-sm font-semibold text-gray-900">{{ item.value }}</span>
                  </li>
                  <li v-if="notificationCount === 0" class="rounded-xl border border-dashed border-gray-200 px-3 py-4 text-center text-xs text-gray-400">
                    No new notifications yet.
                  </li>
                </ul>
              </div>
            </transition>
          </div>
          <div class="relative">
            <button
              ref="profileTrigger"
              class="flex items-center gap-3 rounded-2xl border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-900 hover:border-amber-300/60 transition-colors shadow-sm"
              @click.stop="toggleProfileMenu"
            >
              <div class="h-9 w-9 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-sm font-semibold text-black">
                {{ userInitials }}
              </div>
              <div class="text-left">
                <p class="text-sm font-semibold leading-tight text-gray-900">{{ user.name || 'Vendor' }}</p>
                <p class="text-xs text-gray-500">{{ user.email || 'team@toonga.app' }}</p>
                <p v-if="user.status" class="text-[11px] font-semibold text-emerald-500">{{ user.status }}</p>
              </div>
              <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7" />
              </svg>
            </button>
            <transition name="fade">
              <div
                v-if="showProfileMenu"
                ref="profileDropdown"
                class="absolute right-0 mt-3 w-64 rounded-2xl border border-amber-50 bg-white shadow-2xl p-4 space-y-4"
              >
                <div>
                  <p class="text-sm font-semibold text-gray-900">{{ user.name || 'Vendor team' }}</p>
                  <p class="text-xs text-gray-500">{{ user.email || 'team@toonga.app' }}</p>
                </div>
                <div class="grid grid-cols-2 gap-3 text-xs">
                  <div class="rounded-xl bg-amber-50 p-3">
                    <p class="text-[11px] uppercase tracking-wide text-amber-500">Status</p>
                    <p class="text-sm font-semibold text-amber-700">{{ user.status || 'Active' }}</p>
                  </div>
                  <div class="rounded-xl bg-gray-50 p-3">
                    <p class="text-[11px] uppercase tracking-wide text-gray-500">Brand</p>
                    <p class="text-sm font-semibold text-gray-800">{{ brandName }}</p>
                  </div>
                </div>
                <a
                  href="/vendor/profile"
                  class="block w-full rounded-xl border border-gray-200 py-2 text-center text-sm font-medium text-gray-700 hover:border-amber-300 hover:text-amber-700"
                >
                  Manage Profile
                </a>
                <button
                  class="w-full rounded-xl bg-rose-500/10 text-rose-600 py-2 text-sm font-semibold hover:bg-rose-500/20"
                  @click="logout"
                >
                  Sign out
                </button>
              </div>
            </transition>
          </div>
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
import {
  HomeIcon,
  CubeIcon,
  ClipboardDocumentCheckIcon,
  BanknotesIcon,
  MegaphoneIcon,
  GiftIcon,
  StarIcon,
  ChartBarIcon,
  Cog6ToothIcon,
  Squares2X2Icon,
  ChatBubbleLeftRightIcon
} from '@heroicons/vue/24/outline'

export default {
  name: 'VendorLayout',
  props: {
    pageTitle: { type: String, default: 'Product Listings' },
    pageDescription: { type: String, default: '' }
  },
  data() {
    return {
      isSidebarOpen: false,
      showProfileMenu: false,
      notificationCount: 0,
      notificationsLoading: false,
      notificationsError: '',
      showNotifications: false,
      supportAlert: false,
      latestSupportCommentId: typeof window !== 'undefined'
        ? Number(window.localStorage?.getItem('vendorSupportLastSeenComment') || 0)
        : 0,
      siteSettings: typeof window !== 'undefined' ? window.siteSettings || {} : {},
      supportCheckTimer: null,
      supportSummary: null,
      user: {
        name: 'Vendor team',
        email: 'team@toonga.app',
        store_name: '',
        status: 'Active'
      },
      vendorDetails: null,
      navigation: [
        { name: 'Dashboard', href: '/vendor/dashboard', iconCmp: HomeIcon },
        { name: 'Product Management', href: '/vendor/products', iconCmp: CubeIcon },
        { name: 'Orders & Sales', href: '/vendor/orders', iconCmp: ClipboardDocumentCheckIcon },
        { name: 'Payments & Payouts', href: '/vendor/payments', iconCmp: BanknotesIcon },
        { name: 'Reels & Engagement', href: '/vendor/reels', iconCmp: MegaphoneIcon },
        { name: 'Rewards & Loyalty', href: '/vendor/rewards', iconCmp: GiftIcon },
        { name: 'Reviews & Ratings', href: '/vendor/reviews', iconCmp: StarIcon },
        { name: 'Analytics', href: '/vendor/analytics', iconCmp: ChartBarIcon },
        { name: 'Reports & Exports', href: '/vendor/reports', iconCmp: Squares2X2Icon },
        { name: 'Support', href: '/vendor/support', iconCmp: ChatBubbleLeftRightIcon },
        { name: 'Profile & Settings', href: '/vendor/profile', iconCmp: Cog6ToothIcon }
      ]
    }
  },
  computed: {
    brandName() {
      const store = this.user.store_name || ''
      if (store.trim().length) return store
      const globalName = this.siteSettings.site_name || 'Toonga'
      return globalName.split(' ')[0]
    },
    userInitials() {
      const base = (this.user.name || this.brandName || 'Vendor').trim()
      if (!base) return 'V'
      const parts = base.split(/\s+/)
      return (parts[0][0] || 'V').toUpperCase() + (parts[1]?.[0] || '').toUpperCase()
    },
    notificationItems() {
      const summary = this.supportSummary || {}
      return [
        { key: 'open', label: 'Open tickets', value: this.formatNotificationValue(summary.open), helper: 'Awaiting response' },
        { key: 'in_progress', label: 'In progress', value: this.formatNotificationValue(summary.in_progress), helper: 'Assigned to support' },
        { key: 'resolved', label: 'Resolved', value: this.formatNotificationValue(summary.resolved), helper: 'Closed conversations' },
      ]
    },
    vendorLogo() {
      const source =
        this.vendorDetails?.logo_url ||
        this.vendorDetails?.logo ||
        this.user?.logo ||
        null
      if (!source || typeof source !== 'string') return null
      const trimmed = source.trim()
      if (!trimmed.length) return null
      if (trimmed.startsWith('http://') || trimmed.startsWith('https://')) {
        return trimmed
      }
      if (trimmed.startsWith('/')) {
        return trimmed
      }
      if (trimmed.startsWith('storage/')) {
        return `/${trimmed}`
      }
      return `/storage/${trimmed}`
    }
  },
  mounted() {
    if (typeof window !== 'undefined') {
      window.vendorMode = true
    }
    document.addEventListener('click', this.handleGlobalClick)
    this.loadVendorProfile()
    this.ensureFavicon()
    this.checkSupportNotifications()
    if (typeof window !== 'undefined') {
      window.addEventListener('vendor-support-viewed', this.handleSupportViewed)
      if (this.isActive('/vendor/support')) {
        this.markSupportNotificationsSeen(this.latestSupportCommentId)
      }
      this.supportCheckTimer = window.setInterval(() => {
        this.checkSupportNotifications()
      }, 120000)
    }
  },
  beforeUnmount() {
    document.removeEventListener('click', this.handleGlobalClick)
    if (typeof window !== 'undefined' && window.vendorMode) {
      delete window.vendorMode
    }
    if (typeof window !== 'undefined') {
      window.removeEventListener('vendor-support-viewed', this.handleSupportViewed)
      if (this.supportCheckTimer) {
        window.clearInterval(this.supportCheckTimer)
        this.supportCheckTimer = null
      }
    }
  },
  methods: {
    async loadVendorProfile() {
      try {
        const { data } = await axios.get('/api/vendor/me', { withCredentials: true })
        if (data?.vendor) {
          this.vendorDetails = data.vendor
          const account = data.user || data.vendor?.user || {}
          const vendor = data.vendor
          this.user = {
            name: account.name || vendor.contact_name || vendor.business_name || this.user.name,
            email: account.email || vendor.contact_email || vendor.email || this.user.email,
            store_name: vendor.business_name || '',
            status: vendor.status || vendor.approval_status || account.status || this.user.status
          }
          this.ensureFavicon()
        }
      } catch (error) {
        console.error('Failed to load vendor profile', error)
      }
    },
    async ensureFavicon() {
      if (typeof document === 'undefined') return
      try {
        const href = await this.resolveFaviconHref()
        if (!href) return
        const head = document.head || document.getElementsByTagName('head')[0]
        const rels = ['icon', 'shortcut icon', 'apple-touch-icon']
        rels.forEach((rel) => {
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
        // ignore favicon failures
      }
    },
    async resolveFaviconHref() {
      if (typeof window === 'undefined') return null
      const existing = Array.from(document.querySelectorAll('link[rel="icon"], link[rel="shortcut icon"]'))
        .map((node) => node.getAttribute('href'))
        .filter(Boolean)
      const settings = window.siteSettings || window.settings || {}
      const candidates = [
        ...existing,
        this.vendorLogo,
        this.vendorDetails?.logo_url,
        this.vendorDetails?.logo,
        settings.site_favicon,
        settings.favicon,
        '/image/logo.png',
        '/favicon.ico',
      ].filter(Boolean)

      for (const candidate of candidates) {
        const normalized = this.normalizeFaviconCandidate(candidate)
        if (!normalized) continue
        if (normalized.startsWith('data:')) return normalized
        const absolute = this.asAbsoluteUrl(normalized)
        if (absolute && (await this.canUseFavicon(absolute))) {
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
    async checkSupportNotifications(showLoader = false) {
      if (showLoader) {
        this.notificationsLoading = true
        this.notificationsError = ''
      }
      try {
        const { data } = await axios.get('/api/vendor/support/tickets', {
          params: { per_page: 3 },
          withCredentials: true
        })
        if (data?.summary) {
          this.supportSummary = data.summary
          this.notificationCount = Number(data.summary.open || 0)
        }
        const tickets = Array.isArray(data?.tickets?.data)
          ? data.tickets.data
          : Array.isArray(data?.tickets)
          ? data.tickets
          : []
        const latest = this.extractLatestSupportCommentId(tickets)
        if (latest > 0) {
          this.latestSupportCommentId = Math.max(this.latestSupportCommentId || 0, latest)
        }
        const seen = this.getStoredSupportCommentId()
        if (latest > seen && !this.isActive('/vendor/support')) {
          this.supportAlert = true
        } else if (this.isActive('/vendor/support')) {
          this.markSupportNotificationsSeen(this.latestSupportCommentId)
        }
      } catch (error) {
        console.error('Failed to check support notifications', error)
        if (showLoader) {
          this.notificationsError = 'Unable to load notifications'
        }
      } finally {
        if (showLoader) {
          this.notificationsLoading = false
        }
      }
    },
    extractLatestSupportCommentId(tickets) {
      if (!Array.isArray(tickets)) return 0
      return tickets.reduce((maxId, ticket) => {
        const comments = Array.isArray(ticket?.comments) ? ticket.comments : []
        comments.forEach((comment) => {
          const role = String(comment?.author_role || '').toLowerCase()
          const idNum = Number(comment?.id) || 0
          if (role && role !== 'vendor' && idNum > maxId) {
            maxId = idNum
          }
        })
        return maxId
      }, 0)
    },
    getStoredSupportCommentId() {
      if (typeof window === 'undefined' || !window.localStorage) return 0
      return Number(window.localStorage.getItem('vendorSupportLastSeenComment') || 0)
    },
    handleSupportViewed(event) {
      const latest = Number(event?.detail?.latestSupportCommentId || 0)
      if (latest) {
        this.latestSupportCommentId = Math.max(this.latestSupportCommentId || 0, latest)
      }
      this.markSupportNotificationsSeen(this.latestSupportCommentId)
    },
    markSupportNotificationsSeen(latestId) {
      if (typeof window !== 'undefined' && window.localStorage) {
        const value = Number(latestId || this.latestSupportCommentId || 0)
        if (value) {
          window.localStorage.setItem('vendorSupportLastSeenComment', String(value))
        }
      }
      this.supportAlert = false
      this.notificationCount = Number(this.supportSummary?.open || 0)
    },
    toggleNotifications() {
      this.showNotifications = !this.showNotifications
      if (this.showNotifications && !this.notificationsLoading) {
        this.fetchNotifications()
      }
    },
    async fetchNotifications() {
      await this.checkSupportNotifications(true)
    },
    formatNotificationValue(value) {
      const num = Number(value || 0)
      if (Number.isNaN(num) || num < 0) return '0'
      return num.toLocaleString()
    },
    toggleSidebar() {
      this.isSidebarOpen = !this.isSidebarOpen
    },
    closeSidebar() {
      this.isSidebarOpen = false
    },
    toggleProfileMenu() {
      this.showProfileMenu = !this.showProfileMenu
    },
    handleGlobalClick(event) {
      if (this.showProfileMenu) {
        const dropdown = this.$refs.profileDropdown
        const trigger = this.$refs.profileTrigger
        if (!(dropdown && dropdown.contains(event.target)) && !(trigger && trigger.contains(event.target))) {
          this.showProfileMenu = false
        }
      }
      if (this.showNotifications) {
        const panel = this.$refs.notificationPanel
        const button = this.$refs.notificationButton
        if (!(panel && panel.contains(event.target)) && !(button && button.contains(event.target))) {
          this.showNotifications = false
        }
      }
    },
    isActive(href) {
      const current = window.location.pathname || '/'
      if (href === '/vendor/dashboard') {
        return current === href
      }
      return current.startsWith(href)
    },
    navClasses(item) {
      const base =
        'group flex items-center px-4 py-2.5 rounded-xl text-sm font-medium transition-all border border-transparent'
      if (item.disabled) {
        return `${base} text-white/40 cursor-not-allowed border-white/5`
      }
      return this.isActive(item.href)
        ? `${base} bg-white/10 text-white border-amber-300/40 shadow-[0_15px_35px_rgba(0,0,0,0.45)]`
        : `${base} text-white/70 hover:text-white hover:bg-white/5`
    },
    async logout() {
      try {
        await axios.post('/vendor/logout', {}, { withCredentials: true })
      } catch (error) {
        // ignore
      }
      window.location.href = '/vendor/login'
    }
  }
}
</script>

<style scoped>
.custom-scroll::-webkit-scrollbar {
  width: 6px;
}
.custom-scroll::-webkit-scrollbar-thumb {
  background: rgba(255, 255, 255, 0.15);
  border-radius: 999px;
}
</style>
