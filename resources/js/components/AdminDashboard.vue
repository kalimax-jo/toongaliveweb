<template>
  <AdminLayout 
    pageTitle="Dashboard Overview" 
    pageDescription="Monitor your platform performance and manage key metrics"
    activePage="Dashboard"
    @page-changed="handlePageChange"
  >
    <!-- Main Content -->
    <div v-if="loading" class="flex items-center justify-center h-48">
      <div class="animate-spin rounded-full h-10 w-10 border-2 border-gray-300 border-t-gray-900"></div>
    </div>

    <div v-else>
      <!-- Stats overview -->
      <div v-if="stats.length" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div 
          v-for="stat in stats" 
          :key="stat.name"
          class="group bg-gradient-to-br from-white to-gray-50 rounded-xl border border-gray-200 shadow-sm hover:shadow-md p-4 transition-all duration-300 hover:scale-[1.02] cursor-pointer"
        >
          <div class="flex items-center justify-between">
            <div class="min-w-0">
              <p class="text-xs font-medium text-gray-500">{{ stat.name }}</p>
              <p class="text-2xl sm:text-3xl font-semibold text-gray-900 tracking-tight truncate">{{ stat.value }}</p>
            </div>
            <div :class="[stat.iconColor, 'p-2.5 rounded-xl shadow-sm flex items-center justify-center group-hover:scale-110 transition-transform duration-300']">
              <component :is="stat.icon" class="h-5 w-5 text-white" />
            </div>
          </div>
          <div v-if="stat.change !== null && stat.change !== undefined" class="mt-3 flex items-center">
            <span :class="[
              stat.change > 0 ? 'text-green-600' : stat.change < 0 ? 'text-red-600' : 'text-gray-500',
              'text-xs font-medium'
            ]">
              {{ stat.change > 0 ? '+' : '' }}{{ stat.change }}%
            </span>
          </div>
        </div>
      </div>

      <!-- System Settings Overview -->
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4">
        <div class="px-4 py-3 sm:px-5 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">System Configuration</h3>
          <p class="text-sm text-gray-500 mt-1">Current marketplace settings and configurations</p>
        </div>
        <div class="p-4 sm:p-5">
          <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
            <!-- Business Info -->
            <div class="bg-gradient-to-br from-gray-50 to-white rounded-xl p-4 border border-gray-200 hover:border-admin-green transition-colors duration-300 hover:shadow-md">
              <div class="flex items-center mb-3">
                <div class="bg-gradient-to-br from-admin-forest to-admin-black rounded-lg p-2 mr-3 flex items-center justify-center shadow-sm">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H5m4 0V9a1 1 0 011-1h4a1 1 0 011 1v12m-6 0h6"/>
                  </svg>
                </div>
                <h4 class="font-medium text-gray-900">Business Info</h4>
              </div>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600">Name:</span>
                  <span class="font-medium">{{ siteSettings.name }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Email:</span>
                  <span class="font-medium">{{ siteSettings.email }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Phone:</span>
                  <span class="font-medium">{{ siteSettings.phone }}</span>
                </div>
              </div>
            </div>

            <!-- Payment Methods -->
            <div class="bg-gray-50 rounded-xl p-3 sm:p-4 border border-gray-200">
              <div class="flex items-center mb-3">
                <div class="bg-admin-green rounded-lg p-2 mr-3 flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                  </svg>
                </div>
                <h4 class="font-medium text-gray-900">Payment Methods</h4>
              </div>
              <div class="space-y-1 text-sm">
                <div class="flex items-center justify-between">
                  <span class="text-gray-600">MTN MoMo:</span>
                  <span :class="paymentSettings.mtnMomoEnabled ? 'text-admin-green' : 'text-gray-400'">
                    {{ paymentSettings.mtnMomoEnabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-gray-600">Airtel Money:</span>
                  <span :class="paymentSettings.airtelMoneyEnabled ? 'text-admin-green' : 'text-gray-400'">
                    {{ paymentSettings.airtelMoneyEnabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-gray-600">Cards:</span>
                  <span :class="paymentSettings.cardPaymentsEnabled ? 'text-admin-green' : 'text-gray-400'">
                    {{ paymentSettings.cardPaymentsEnabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-gray-600">COD:</span>
                  <span :class="paymentSettings.codEnabled ? 'text-admin-green' : 'text-gray-400'">
                    {{ paymentSettings.codEnabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
              </div>
            </div>

            <!-- Shipping Info -->
            <div class="bg-gray-50 rounded-xl p-3 sm:p-4 border border-gray-200">
              <div class="flex items-center mb-3">
                <div class="bg-admin-forest rounded-lg p-2 mr-3 flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                  </svg>
                </div>
                <h4 class="font-medium text-gray-900">Shipping & Delivery</h4>
              </div>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600">Service:</span>
                  <span :class="shippingSettings.enabled ? 'text-admin-green' : 'text-gray-400'">
                    {{ shippingSettings.enabled ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Standard:</span>
                  <span class="font-medium">{{ formatCurrency(shippingSettings.standardCost) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Express:</span>
                  <span class="font-medium">{{ formatCurrency(shippingSettings.expressCost) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600">Free at:</span>
                  <span class="font-medium">{{ formatCurrency(shippingSettings.freeThreshold) }}</span>
                </div>
              </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-gray-50 rounded-xl p-3 sm:p-4 border border-gray-200">
              <div class="flex items-center mb-3">
                <div class="bg-admin-forest rounded-lg p-2 mr-3 flex items-center justify-center">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                </div>
                <h4 class="font-medium text-gray-900">Quick Actions</h4>
              </div>
              <div class="space-y-2">
                <a href="/admin/settings" class="block w-full text-center bg-gradient-to-r from-admin-green to-admin-forest text-white py-2.5 px-3 rounded-lg text-sm font-semibold hover:shadow-lg hover:scale-[1.02] transition-all duration-200">
                  Manage Settings
                </a>
                <a href="/admin/categories" class="block w-full text-center bg-white border-2 border-gray-200 text-gray-700 py-2.5 px-3 rounded-lg text-sm font-semibold hover:border-admin-green hover:bg-gray-50 transition-all duration-200">
                  Manage Categories
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Category Performance -->
      <div v-if="categories.length" class="bg-white rounded-xl border border-gray-200 shadow-sm mb-4">
        <div class="px-4 py-3 sm:px-5 border-b border-gray-200">
          <h3 class="text-lg font-medium text-gray-900">Category Performance</h3>
        </div>
        <div class="p-4 sm:p-5">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-3">
            <div 
              v-for="category in categories" 
              :key="category.name"
              class="relative p-3 rounded-xl border-2 bg-white"
              :style="{ borderColor: category.color }"
            >
              <div class="flex items-center justify-between mb-2">
                <h4 class="font-medium text-gray-900">{{ category.name }}</h4>
                <div 
                  class="w-3 h-3 rounded-full"
                  :style="{ backgroundColor: category.color }"
                ></div>
              </div>
              <p v-if="category.revenueDisplay" class="text-xl font-semibold text-gray-900 tracking-tight">{{ category.revenueDisplay }}</p>
              <p v-if="category.vendors !== undefined && category.vendors !== null" class="text-xs text-gray-500">{{ category.vendors }} vendors</p>
              <p v-if="category.products !== undefined && category.products !== null" class="text-xs text-gray-500">{{ category.products }} products</p>
              
              <!-- Toggle switch -->
              <div v-if="typeof category.enabled === 'boolean'" class="mt-3 flex items-center justify-between">
                <span class="text-xs text-gray-500">Status</span>
                <Switch
                  v-model="category.enabled"
                  @update:modelValue="handleCategoryToggle(category)"
                  :class="category.enabled ? 'bg-gradient-to-r from-admin-green to-admin-forest shadow-sm' : 'bg-gray-200'"
                  class="relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-all duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-admin-green focus:ring-offset-2 hover:scale-110"
                >
                  <span
                    :class="category.enabled ? 'translate-x-4' : 'translate-x-0'"
                    class="pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                  />
                </Switch>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div :class="activityColumnsClass">
        <!-- Pending Approvals -->
        <div v-if="pendingApprovals.length" class="bg-white rounded-xl border border-gray-200 shadow-sm">
          <div class="px-4 py-3 sm:px-5 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Pending Approvals</h3>
          </div>
          <div class="p-4 sm:p-5">
            <div class="space-y-4">
              <div 
                v-for="approval in pendingApprovals" 
                :key="approval.id"
                class="flex items-center justify-between p-3 border border-gray-200 rounded-xl hover:border-admin-green hover:shadow-md transition-all duration-200 bg-gradient-to-r from-white to-gray-50"
              >
                <div>
                  <p class="font-medium text-gray-900">{{ approval.title }}</p>
                  <p v-if="approval.type || approval.category" class="text-sm text-gray-500">
                    <span v-if="approval.type">{{ approval.type }}</span>
                    <span v-if="approval.type && approval.category"> - </span>
                    <span v-if="approval.category">{{ approval.category }}</span>
                  </p>
                </div>
                <div class="flex items-center gap-2">
                  <a
                    v-if="approval.href || approval.url"
                    :href="approval.href || approval.url"
                    class="px-3 py-1.5 text-xs font-semibold bg-gradient-to-r from-admin-green to-admin-forest text-white rounded-lg hover:shadow-md transition-all duration-200"
                  >
                    Review
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
          <div class="px-4 py-4 sm:px-5 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
          </div>
          <div class="p-4 sm:p-5">
            <div v-if="recentActivity.length" class="space-y-4">
              <div 
                v-for="activity in recentActivity" 
                :key="activity.id || activity._key"
                class="flex items-start space-x-3"
              >
                <div 
                  :class="[activity.badgeClass, 'flex-shrink-0 w-7 h-7 rounded-full flex items-center justify-center']"
                >
                  <component :is="activity.icon" class="h-4 w-4 text-white" />
                </div>
                <div class="flex-1 min-w-0">
                  <p class="text-sm text-gray-900">{{ activity.description }}</p>
                  <p v-if="activity.time" class="text-xs text-gray-500">{{ activity.time }}</p>
                </div>
              </div>
            </div>
            <p v-else class="text-sm text-gray-500">No recent activity yet.</p>
          </div>
        </div>

        <!-- Web Logo -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
          <div class="px-4 py-4 sm:px-5 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Web Logo</h3>
          </div>
          <div class="p-4 sm:p-5">
            <div class="flex items-center gap-4">
              <div class="h-16 w-16 rounded-xl border border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden">
                <img :src="logoDisplay" alt="Site logo" class="h-full w-full object-contain" />
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-sm text-gray-600">Upload a new logo for the public site.</p>
                <p v-if="logoMessage" class="text-xs text-admin-green mt-1">{{ logoMessage }}</p>
                <p v-if="logoError" class="text-xs text-red-600 mt-1">{{ logoError }}</p>
              </div>
            </div>
            <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-3">
              <input
                type="file"
                accept="image/png,image/jpeg,image/jpg,image/svg+xml"
                class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                @change="handleLogoChange"
              />
              <button
                type="button"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-gradient-to-r from-admin-green to-admin-forest hover:shadow-md transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed"
                :disabled="logoSaving"
                @click="updateLogo"
              >
                {{ logoSaving ? 'Updating...' : 'Update Logo' }}
              </button>
            </div>
          </div>
        </div>

        <!-- Landing Page Visuals -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
          <div class="px-4 py-4 sm:px-5 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Landing Page Visuals</h3>
          </div>
          <div class="p-4 sm:p-5 space-y-4">
            <div class="text-sm text-gray-600">
              Update the hero background and category flame images used on the desktop landing page.
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
              <div
                v-for="item in landingItems"
                :key="item.key"
                class="border border-gray-200 rounded-xl p-4 bg-gray-50"
              >
                <div class="flex items-center justify-between mb-3">
                  <div class="text-sm font-semibold text-gray-900">{{ item.label }}</div>
                  <span class="text-xs text-gray-400">{{ item.sizeHint }}</span>
                </div>
                <div class="h-24 w-full rounded-lg border border-gray-200 bg-white flex items-center justify-center overflow-hidden">
                  <img :src="item.previewUrl" :alt="item.label" class="h-full w-full object-contain" />
                </div>
                <div class="mt-3 text-xs text-gray-500">{{ item.description }}</div>
                <input
                  type="file"
                  accept="image/png,image/jpeg,image/jpg,image/svg+xml"
                  class="mt-3 block w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                  @change="handleLandingFileChange($event, item.key)"
                />
              </div>
            </div>
            <div class="border-t border-gray-200 pt-4 space-y-3">
              <div class="text-sm font-semibold text-gray-900">Category Highlights</div>
              <div class="text-xs text-gray-500">
                Upload category images and set the title/description shown on the landing hero.
              </div>
              <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div
                  v-for="item in landingCategoryItems"
                  :key="item.imageKey"
                  class="border border-gray-200 rounded-xl p-4 bg-gray-50"
                >
                  <div class="flex items-center justify-between mb-3">
                    <div class="text-sm font-semibold text-gray-900">{{ item.name }}</div>
                    <span class="text-xs text-gray-400">{{ item.slug }}</span>
                  </div>
                  <div class="h-20 w-full rounded-lg border border-gray-200 bg-white flex items-center justify-center overflow-hidden">
                    <img v-if="item.imageUrl" :src="item.imageUrl" :alt="item.name" class="h-full w-full object-cover" />
                    <span v-else class="text-xs text-gray-400">No image</span>
                  </div>
                  <input
                    type="file"
                    accept="image/png,image/jpeg,image/jpg,image/svg+xml"
                    class="mt-3 block w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200"
                    @change="handleLandingCategoryFileChange($event, item.imageKey)"
                  />
                  <div class="mt-3 grid gap-2">
                    <input
                      type="text"
                      class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm"
                      :value="item.title"
                      @input="handleLandingCategoryInput(item.titleKey, $event.target.value)"
                      placeholder="Title"
                    />
                    <textarea
                      class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm"
                      rows="2"
                      :value="item.description"
                      @input="handleLandingCategoryInput(item.descKey, $event.target.value)"
                      placeholder="Description"
                    ></textarea>
                  </div>
                </div>
              </div>
              <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <button
                  type="button"
                  class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-gradient-to-r from-admin-green to-admin-forest hover:shadow-md transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed"
                  :disabled="landingCategorySaving"
                  @click="updateLandingCategories"
                >
                  {{ landingCategorySaving ? 'Updating...' : 'Update Category Highlights' }}
                </button>
                <p v-if="landingCategoryMessage" class="text-xs text-admin-green">{{ landingCategoryMessage }}</p>
                <p v-if="landingCategoryError" class="text-xs text-red-600">{{ landingCategoryError }}</p>
              </div>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
              <div class="flex items-center gap-2 text-sm text-gray-600">
                <span class="font-medium text-gray-900">Hero Orbit</span>
                <span
                  class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                  :class="landingOrbitEnabled ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'"
                >
                  {{ landingOrbitEnabled ? 'On' : 'Off' }}
                </span>
              </div>
              <div class="flex items-center gap-2">
                <label class="text-sm text-gray-600">Color</label>
                <input
                  type="color"
                  class="h-10 w-16 rounded border border-gray-200 bg-white p-1"
                  :value="landingOrbitColor"
                  @input="updateLandingOrbitColor($event.target.value)"
                />
                <span class="text-xs text-gray-500">{{ landingOrbitColor }}</span>
              </div>
              <button
                type="button"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-gradient-to-r from-admin-green to-admin-forest hover:shadow-md transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed"
                :disabled="landingOrbitSaving"
                @click="toggleLandingOrbit"
              >
                {{ landingOrbitSaving ? 'Updating...' : (landingOrbitEnabled ? 'Pause Orbit' : 'Start Orbit') }}
              </button>
              <p v-if="landingOrbitMessage" class="text-xs text-admin-green">{{ landingOrbitMessage }}</p>
              <p v-if="landingOrbitError" class="text-xs text-red-600">{{ landingOrbitError }}</p>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
              <button
                type="button"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-sm font-semibold text-white bg-gradient-to-r from-admin-green to-admin-forest hover:shadow-md transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed"
                :disabled="landingSaving"
                @click="updateLandingVisuals"
              >
                {{ landingSaving ? 'Updating...' : 'Update Landing Visuals' }}
              </button>
              <p v-if="landingMessage" class="text-xs text-admin-green">{{ landingMessage }}</p>
              <p v-if="landingError" class="text-xs text-red-600">{{ landingError }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { Switch } from '@headlessui/vue'
import AdminLayout from './AdminLayout.vue'
import {
  CurrencyDollarIcon,
  UsersIcon,
  ShoppingCartIcon,
  BellIcon,
  BuildingStorefrontIcon,
  ShoppingBagIcon,
  GiftIcon
} from '@heroicons/vue/24/outline'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'AdminDashboard',
  components: {
    AdminLayout,
    Switch
  },
  setup() {
    const { formatCurrency, siteSettings, paymentSettings, shippingSettings, getSetting, fetchSettings } = useSettings()
    
    const handlePageChange = (pageName) => {
      // Handle navigation here - you can emit events or use router
    }

    const stats = ref([])
    const categories = ref([])
    const pendingApprovals = ref([])
    const recentActivity = ref([])
    const loading = ref(true)
    const logoUrl = ref('')
    const logoPreview = ref('')
    const logoFile = ref(null)
    const logoMessage = ref('')
    const logoError = ref('')
    const logoSaving = ref(false)
    const landingFiles = ref({})
    const landingPreviews = ref({})
    const landingMessage = ref('')
    const landingError = ref('')
    const landingSaving = ref(false)
    const landingOrbitMessage = ref('')
    const landingOrbitError = ref('')
    const landingOrbitSaving = ref(false)
    const landingOrbitColorSaving = ref(false)
    const landingCategoryFiles = ref({})
    const landingCategoryDraft = ref({})
    const landingCategoryMessage = ref('')
    const landingCategoryError = ref('')
    const landingCategorySaving = ref(false)

    const landingDefaults = {
      landing_hero_bg: '/image/bgimage.png',
      landing_flame_beverage: '/image/layerBeverage.png',
      landing_flame_travel: '/image/layerTravel.png',
      landing_flame_cars: '/image/layerCars.png',
      landing_flame_housing: '/image/layerHousing.png',
      landing_flame_nightlife: '/image/layerNightlife.png',
      landing_flame_electronics: '/image/layerElectronics.png'
    }

    const landingDefinitions = [
      {
        key: 'landing_hero_bg',
        label: 'Hero Background',
        description: 'Desktop hero background image.',
        sizeHint: '1920x1080'
      },
      {
        key: 'landing_flame_beverage',
        label: 'Beverage Flame',
        description: 'Used for beverage category visual.',
        sizeHint: '800+ x 1000+'
      },
      {
        key: 'landing_flame_travel',
        label: 'Travel Flame',
        description: 'Used for travel category visual.',
        sizeHint: '800+ x 1000+'
      },
      {
        key: 'landing_flame_cars',
        label: 'Cars Flame',
        description: 'Used for cars category visual.',
        sizeHint: '800+ x 1000+'
      },
      {
        key: 'landing_flame_housing',
        label: 'Housing Flame',
        description: 'Used for housing category visual.',
        sizeHint: '800+ x 1000+'
      },
      {
        key: 'landing_flame_nightlife',
        label: 'Nightlife Flame',
        description: 'Used for nightlife category visual.',
        sizeHint: '800+ x 1000+'
      },
      {
        key: 'landing_flame_electronics',
        label: 'Electronics Flame',
        description: 'Used for electronics category visual.',
        sizeHint: '800+ x 1000+'
      }
    ]

    const activityColumnsClass = computed(() => {
      return pendingApprovals.value.length
        ? 'grid grid-cols-1 lg:grid-cols-3 gap-3'
        : 'grid grid-cols-1 lg:grid-cols-2 gap-3'
    })

    const logoDisplay = computed(() => {
      return logoPreview.value || logoUrl.value || '/image/logo.png'
    })

    const landingItems = computed(() => {
      return landingDefinitions.map((item) => {
        const stored = getSetting(item.key, '')
        const storedUrl = stored ? `/storage/${stored}` : landingDefaults[item.key]
        const preview = landingPreviews.value[item.key]
        return {
          ...item,
          previewUrl: preview || storedUrl
        }
      })
    })

    const landingOrbitEnabled = computed(() => {
      const value = getSetting('landing_hero_orbit_enabled', '0')
      return value === true || value === 1 || value === '1' || value === 'true'
    })

    const landingOrbitColor = computed(() => {
      return getSetting('landing_hero_orbit_color', '#2cff5c')
    })

    const landingCategoryItems = computed(() => {
      return categories.value.map((category) => {
        const slug = category.slug || String(category.id)
        const baseKey = `landing_category_${slug}`
        const titleKey = `${baseKey}_title`
        const descKey = `${baseKey}_description`
        const imageKey = `${baseKey}_image`
        const storedImage = getSetting(imageKey, '')
        const preview = landingCategoryFiles.value[imageKey]?.preview
        return {
          id: category.id,
          slug,
          name: category.name,
          titleKey,
          descKey,
          imageKey,
          title: landingCategoryDraft.value[titleKey] ?? getSetting(titleKey, category.name),
          description: landingCategoryDraft.value[descKey] ?? getSetting(descKey, ''),
          imageUrl: preview || (storedImage ? `/storage/${storedImage}` : '')
        }
      })
    })

    const normalizeActivityItem = (activity, index) => {
      const type = (activity?.type || activity?.kind || activity?.action || '').toString().toLowerCase()
      const description = activity?.description || activity?.message || activity?.title || ''
      const time = activity?.time || activity?.created_at || activity?.date || ''

      const iconMap = {
        order: ShoppingCartIcon,
        user: UsersIcon,
        vendor: BuildingStorefrontIcon,
        product: ShoppingBagIcon,
        reward: GiftIcon
      }
      const badgeClassMap = {
        order: 'bg-admin-green',
        user: 'bg-admin-forest',
        vendor: 'bg-gray-900',
        product: 'bg-admin-forest',
        reward: 'bg-admin-green'
      }

      return {
        ...activity,
        id: activity?.id,
        _key: `activity-${index}`,
        description,
        time,
        icon: iconMap[type] || BellIcon,
        badgeClass: badgeClassMap[type] || 'bg-admin-forest'
      }
    }

    // Fetch dashboard data from API
    const fetchDashboardData = async () => {
      try {
        loading.value = true
        const response = await fetch('/api/admin/dashboard', {
          credentials: 'same-origin',
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        const data = await response.json()

        // Transform stats for display (only if provided by backend)
        const statsData = data?.stats && typeof data.stats === 'object' ? data.stats : {}
        const nextStats = []
        if (Object.prototype.hasOwnProperty.call(statsData, 'total_revenue')) {
          nextStats.push({
            name: 'Total Revenue',
            value: formatCurrency(statsData.total_revenue),
            icon: CurrencyDollarIcon,
            iconColor: 'bg-admin-green'
          })
        }
        if (Object.prototype.hasOwnProperty.call(statsData, 'active_users')) {
          nextStats.push({
            name: 'Active Users',
            value: Number(statsData.active_users).toLocaleString(),
            icon: UsersIcon,
            iconColor: 'bg-admin-forest'
          })
        }
        if (Object.prototype.hasOwnProperty.call(statsData, 'total_orders')) {
          nextStats.push({
            name: 'Total Orders',
            value: Number(statsData.total_orders).toLocaleString(),
            icon: ShoppingCartIcon,
            iconColor: 'bg-gray-900'
          })
        }
        if (Object.prototype.hasOwnProperty.call(statsData, 'pending_approvals')) {
          nextStats.push({
            name: 'Pending Approvals',
            value: String(statsData.pending_approvals),
            icon: BellIcon,
            iconColor: 'bg-gray-700'
          })
        }
        stats.value = nextStats

        categories.value = Array.isArray(data?.categories)
          ? data.categories.map(cat => {
              const enabled =
                typeof cat?.enabled === 'boolean'
                  ? cat.enabled
                  : Object.prototype.hasOwnProperty.call(cat || {}, 'is_active')
                    ? !!cat.is_active
                    : undefined

              const revenueDisplay = Object.prototype.hasOwnProperty.call(cat || {}, 'revenue')
                ? formatCurrency(cat.revenue)
                : null

              return {
                ...cat,
                enabled,
                revenueDisplay
              }
            })
          : []

        pendingApprovals.value = Array.isArray(data?.pending_approvals) ? data.pending_approvals : []
        recentActivity.value = Array.isArray(data?.recent_activity)
          ? data.recent_activity.map((a, i) => normalizeActivityItem(a, i)).filter(a => !!a.description)
          : []

      } catch (error) {
        console.error('Error fetching dashboard data:', error)
      } finally {
        loading.value = false
      }
    }

    const fetchLogo = async () => {
      try {
        const response = await fetch('/api/public/site-logo', {
          headers: { 'Accept': 'application/json' }
        })
        const data = await response.json()
        logoUrl.value = data?.logo_url || '/image/logo.png'
      } catch (error) {
        logoUrl.value = '/image/logo.png'
      }
    }

    const handleLogoChange = (event) => {
      logoMessage.value = ''
      logoError.value = ''
      const file = event?.target?.files?.[0]
      if (!file) {
        logoFile.value = null
        logoPreview.value = ''
        return
      }
      logoFile.value = file
      const reader = new FileReader()
      reader.onload = (e) => {
        logoPreview.value = e.target?.result || ''
      }
      reader.readAsDataURL(file)
    }

    const updateLogo = async () => {
      logoMessage.value = ''
      logoError.value = ''
      if (!logoFile.value) {
        logoError.value = 'Select a logo file first.'
        return
      }

      const formData = new FormData()
      formData.append('logo', logoFile.value)

      try {
        logoSaving.value = true
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        const response = await fetch('/api/admin/site-logo', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          },
          credentials: 'same-origin',
          body: formData
        })

        if (!response.ok) {
          const errorBody = await response.json().catch(() => ({}))
          const message = errorBody?.message || errorBody?.error || 'Failed to update logo.'
          throw new Error(message)
        }

        const data = await response.json()
        logoUrl.value = data?.logo_url || logoUrl.value
        logoPreview.value = ''
        logoFile.value = null
        logoMessage.value = 'Logo updated successfully.'
      } catch (error) {
        logoError.value = error?.message || 'Failed to update logo.'
      } finally {
        logoSaving.value = false
      }
    }

    const handleLandingFileChange = (event, key) => {
      landingMessage.value = ''
      landingError.value = ''
      const file = event.target?.files?.[0]
      if (!file) return

      const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/svg+xml']
      if (!allowedTypes.includes(file.type)) {
        landingError.value = 'Please select a valid image file (JPG, PNG, SVG).'
        return
      }
      if (file.size > 2 * 1024 * 1024) {
        landingError.value = 'Image must be smaller than 2MB.'
        return
      }

      landingFiles.value = { ...landingFiles.value, [key]: file }
      const reader = new FileReader()
      reader.onload = (e) => {
        landingPreviews.value = { ...landingPreviews.value, [key]: e.target?.result || '' }
      }
      reader.readAsDataURL(file)
    }

    const updateLandingVisuals = async () => {
      landingMessage.value = ''
      landingError.value = ''

      const keys = Object.keys(landingFiles.value || {})
      if (keys.length === 0) {
        landingError.value = 'Select at least one image to update.'
        return
      }

      const formData = new FormData()
      keys.forEach((key) => {
        formData.append(`${key}_file`, landingFiles.value[key])
      })

      try {
        landingSaving.value = true
        const response = await fetch('/api/admin/settings', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          },
          body: formData
        })

        if (!response.ok) {
          const errorBody = await response.json().catch(() => ({}))
          const message = errorBody?.message || errorBody?.error || 'Failed to update landing visuals.'
          throw new Error(message)
        }

        await fetchSettings()
        landingFiles.value = {}
        landingPreviews.value = {}
        landingMessage.value = 'Landing visuals updated successfully.'
      } catch (error) {
        landingError.value = error?.message || 'Failed to update landing visuals.'
      } finally {
        landingSaving.value = false
      }
    }

    const toggleLandingOrbit = async () => {
      landingOrbitMessage.value = ''
      landingOrbitError.value = ''

      const nextValue = landingOrbitEnabled.value ? 0 : 1

      try {
        landingOrbitSaving.value = true
        const response = await fetch('/api/admin/settings', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          },
          credentials: 'same-origin',
          body: JSON.stringify({
            settings: {
              landing_hero_orbit_enabled: nextValue
            }
          })
        })

        if (!response.ok) {
          const errorBody = await response.json().catch(() => ({}))
          const message = errorBody?.message || errorBody?.error || 'Failed to update orbit setting.'
          throw new Error(message)
        }

        await fetchSettings()
        landingOrbitMessage.value = nextValue ? 'Orbit enabled on landing hero.' : 'Orbit paused on landing hero.'
      } catch (error) {
        landingOrbitError.value = error?.message || 'Failed to update orbit setting.'
      } finally {
        landingOrbitSaving.value = false
      }
    }

    const updateLandingOrbitColor = async (value) => {
      landingOrbitMessage.value = ''
      landingOrbitError.value = ''

      if (!value) return

      try {
        landingOrbitColorSaving.value = true
        const response = await fetch('/api/admin/settings', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          },
          credentials: 'same-origin',
          body: JSON.stringify({
            settings: {
              landing_hero_orbit_color: value
            }
          })
        })

        if (!response.ok) {
          const errorBody = await response.json().catch(() => ({}))
          const message = errorBody?.message || errorBody?.error || 'Failed to update orbit color.'
          throw new Error(message)
        }

        await fetchSettings()
        landingOrbitMessage.value = 'Orbit color updated.'
      } catch (error) {
        landingOrbitError.value = error?.message || 'Failed to update orbit color.'
      } finally {
        landingOrbitColorSaving.value = false
      }
    }

    const handleLandingCategoryInput = (key, value) => {
      landingCategoryDraft.value = { ...landingCategoryDraft.value, [key]: value }
    }

    const handleLandingCategoryFileChange = (event, key) => {
      landingCategoryMessage.value = ''
      landingCategoryError.value = ''
      const file = event.target?.files?.[0]
      if (!file) return

      const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/svg+xml']
      if (!allowedTypes.includes(file.type)) {
        landingCategoryError.value = 'Please select a valid image file (JPG, PNG, SVG).'
        return
      }
      if (file.size > 2 * 1024 * 1024) {
        landingCategoryError.value = 'Image must be smaller than 2MB.'
        return
      }

      const reader = new FileReader()
      reader.onload = (e) => {
        landingCategoryFiles.value = {
          ...landingCategoryFiles.value,
          [key]: { file, preview: e.target?.result || '' }
        }
      }
      reader.readAsDataURL(file)
    }

    const updateLandingCategories = async () => {
      landingCategoryMessage.value = ''
      landingCategoryError.value = ''

      const files = landingCategoryFiles.value || {}
      const draft = landingCategoryDraft.value || {}

      if (Object.keys(files).length === 0 && Object.keys(draft).length === 0) {
        landingCategoryError.value = 'Select an image or edit a title/description first.'
        return
      }

      const formData = new FormData()
      Object.keys(files).forEach((key) => {
        formData.append(`${key}_file`, files[key].file)
      })

      const settingsPayload = {}
      Object.keys(draft).forEach((key) => {
        settingsPayload[key] = draft[key]
      })
      if (Object.keys(settingsPayload).length) {
        formData.append('settings', JSON.stringify(settingsPayload))
      }

      try {
        landingCategorySaving.value = true
        const response = await fetch('/api/admin/settings', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          },
          body: formData
        })

        if (!response.ok) {
          const errorBody = await response.json().catch(() => ({}))
          const message = errorBody?.message || errorBody?.error || 'Failed to update category highlights.'
          throw new Error(message)
        }

        await fetchSettings()
        landingCategoryFiles.value = {}
        landingCategoryDraft.value = {}
        landingCategoryMessage.value = 'Category highlights updated.'
      } catch (error) {
        landingCategoryError.value = error?.message || 'Failed to update category highlights.'
      } finally {
        landingCategorySaving.value = false
      }
    }

    // Update category status
    const updateCategoryStatus = async (categoryId, enabled) => {
      try {
        const response = await fetch(`/api/admin/categories/${categoryId}`, {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') || '',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          credentials: 'same-origin',
          body: JSON.stringify({ is_active: enabled })
        })
        
        if (response.ok) {
          // Update local state
          const categoryIndex = categories.value.findIndex(cat => cat.id === categoryId)
          if (categoryIndex !== -1) {
            // keep local display field `enabled` in sync but update source is_active
            categories.value[categoryIndex].enabled = enabled
            categories.value[categoryIndex].is_active = enabled
          }
        }
      } catch (error) {
        console.error('Error updating category:', error)
      }
    }

    // Watch for category status changes
    const handleCategoryToggle = (category) => {
      updateCategoryStatus(category.id, category.enabled)
    }

    // Load data on component mount
    onMounted(() => {
      fetchDashboardData()
      fetchLogo()
    })

    return {
      handlePageChange,
      stats,
      categories,
      pendingApprovals,
      recentActivity,
      loading,
      activityColumnsClass,
      logoDisplay,
      logoMessage,
      logoError,
      logoSaving,
      handleLogoChange,
      updateLogo,
      landingItems,
      landingOrbitEnabled,
      landingOrbitColor,
      landingOrbitMessage,
      landingOrbitError,
      landingOrbitSaving,
      landingOrbitColorSaving,
      landingMessage,
      landingError,
      landingSaving,
      handleLandingFileChange,
      updateLandingVisuals,
      toggleLandingOrbit,
      updateLandingOrbitColor,
      landingCategoryItems,
      landingCategoryMessage,
      landingCategoryError,
      landingCategorySaving,
      handleLandingCategoryInput,
      handleLandingCategoryFileChange,
      updateLandingCategories,
      handleCategoryToggle,
      formatCurrency,
      siteSettings,
      paymentSettings,
      shippingSettings
    }
  }
}
</script>
