<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Sidebar (styled like admin) -->
    <div class="fixed inset-y-0 left-0 w-64 bg-white shadow-lg z-50">
      <div class="flex flex-col h-full">
        <!-- Logo (reuse admin logo logic) -->
        <div class="flex items-center justify-center h-16 border-b border-gray-200 px-4">
          <div v-if="isLoaded && siteSettings.admin_logo" class="flex items-center">
            <img :src="`/storage/${siteSettings.admin_logo}`" :alt="siteSettings.site_name || 'Toonga'" class="h-8 w-auto object-contain" @error="showFallbackLogo = true" v-show="!showFallbackLogo"/>
            <span v-show="showFallbackLogo" class="text-xl font-bold text-gray-900">{{ (siteSettings.site_name || 'Toonga').split(' ')[0] }}</span>
          </div>
          <div v-else class="flex items-center">
            <div class="bg-blue-600 text-white rounded-lg p-2 mr-3">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">{{ (isLoaded ? siteSettings.site_name : 'Toonga') || 'Toonga Marketplace' }}</h1>
          </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-4 py-4 space-y-2">
          <a
            v-for="item in navigation"
            :key="item.name"
            :href="item.href"
            :aria-disabled="item.disabled ? 'true' : null"
            @click="item.disabled && $event.preventDefault()"
            :class="[
              item.disabled
                ? 'text-gray-400 cursor-not-allowed opacity-60 pointer-events-none'
                : (isActive(item.href) ? 'bg-gray-100 text-gray-900' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900'),
              'group flex items-center px-2 py-2 text-sm font-medium rounded-md transition-colors duration-200'
            ]"
          >
            <component :is="item.iconCmp" :class="[
                isActive(item.href) && !item.disabled ? 'text-gray-500' : 'text-gray-400 group-hover:text-gray-500',
                'mr-3 h-6 w-6'
            ]" />
            <span class="flex-1">{{ item.name }}</span>
            <span v-if="item.badge" class="ml-2 text-[10px] px-1.5 py-0.5 rounded bg-blue-100 text-blue-700">{{ item.badge }}</span>
          </a>
        </nav>
      </div>
    </div>

    <!-- Main content -->
    <div class="ml-64">
      <!-- Top bar -->
      <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="flex items-center justify-between h-16 px-6">
          <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ pageTitle }}</h1>
            <p v-if="pageDescription" class="text-sm text-gray-500 mt-1">{{ pageDescription }}</p>
          </div>
          <div class="flex items-center space-x-4">
            <!-- Notifications -->
            <button class="p-2 text-gray-400 hover:text-gray-500 relative">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
              <span v-if="notificationCount > 0" class="absolute -top-1 -right-1 h-5 w-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">{{ notificationCount }}</span>
            </button>

            <!-- Profile -->
            <div class="relative">
              <button @click="showProfileMenu = !showProfileMenu" class="flex items-center space-x-3 text-sm font-medium text-gray-700 hover:text-gray-900">
                <div class="h-8 w-8 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-semibold text-sm">{{ userInitials }}</div>
                <div class="flex flex-col items-start">
                  <span class="text-sm font-medium">{{ userName }}</span>
                  <span class="text-xs text-gray-500">Vendor</span>
                </div>
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
              </button>
              <div v-if="showProfileMenu" class="absolute right-0 mt-2 w-56 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200">
                <div class="px-4 py-2 border-b border-gray-100">
                  <p class="text-sm font-medium text-gray-900">{{ userName }}</p>
                  <p class="text-sm text-gray-500">{{ userEmail }}</p>
                </div>
                <a href="/vendor/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile Settings</a>
                <button @click="logout" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Sign out</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="p-6">
        <slot></slot>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import {
  HomeIcon,
  CubeIcon,
  Squares2X2Icon,
  ClipboardDocumentCheckIcon,
  BanknotesIcon,
  MegaphoneIcon,
  GiftIcon,
  StarIcon,
  BellIcon,
  ChartBarIcon,
  Cog6ToothIcon,
  LifebuoyIcon,
  UserCircleIcon,
} from '@heroicons/vue/24/outline'

export default {
  name: 'VendorLayout',
  props: {
    pageTitle: { type: String, default: 'Vendor' },
    pageDescription: { type: String, default: '' }
  },
  data() {
    return {
      isLoaded: false,
      siteSettings: {},
      showFallbackLogo: false,
      navigation: [
        { name: 'Dashboard', href: '/vendor/dashboard', iconCmp: HomeIcon },
        { name: 'Product Management', href: '/vendor/products', iconCmp: CubeIcon },
        { name: 'Orders & Sales', href: '/vendor/orders', iconCmp: ClipboardDocumentCheckIcon },
        { name: 'Payments & Commissions', href: '/vendor/payments', iconCmp: BanknotesIcon, disabled: true },
        { name: 'Advertisement Performance', href: '/vendor/ads/performance', iconCmp: MegaphoneIcon, disabled: true },
        { name: 'Cashback & Rewards', href: '/vendor/rewards', iconCmp: GiftIcon, disabled: true },
        { name: 'Reviews & Ratings', href: '/vendor/reviews', iconCmp: StarIcon, disabled: true },
        { name: 'Notifications', href: '/vendor/notifications', iconCmp: BellIcon, disabled: true, badge: 0 },
        { name: 'Analytics & Reports', href: '/vendor/analytics', iconCmp: ChartBarIcon, disabled: true },
        { name: 'Profile & Settings', href: '/vendor/profile', iconCmp: Cog6ToothIcon },
        { name: 'Support', href: '/vendor/support', iconCmp: LifebuoyIcon, disabled: true },
      ],
      showProfileMenu: false,
      notificationCount: 0,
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
  },
  methods: {
    isActive(href) { return window.location.pathname === href },
    async logout() {
      try { await axios.post('/vendor/logout') } catch (e) {}
      window.location.href = '/vendor/login'
    }
  }
}
</script>
