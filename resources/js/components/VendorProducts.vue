<template>
  <VendorLayout pageTitle="Product Listings" pageDescription="Keep your catalog in sync with the Toonga experience">
    <div class="space-y-8">
      <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <article
          v-for="card in summaryCards"
          :key="card.label"
          class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:shadow-md transition-shadow"
        >
          <p class="text-xs uppercase tracking-[0.4em] text-amber-500/80">{{ card.label }}</p>
          <p class="mt-3 text-3xl font-semibold text-gray-900">{{ card.value }}</p>
          <p class="text-xs text-gray-500">{{ card.helper }}</p>
        </article>
      </section>

      <section v-if="!loading" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <article
          v-for="indicator in healthIndicators"
          :key="indicator.label"
          class="rounded-3xl border border-gray-200 bg-gray-50 p-5 shadow-sm"
        >
          <div class="flex items-start justify-between gap-4">
            <div>
              <p class="text-xs uppercase tracking-[0.35em] text-amber-600/80">{{ indicator.label }}</p>
              <p class="mt-2 text-2xl font-semibold text-gray-900">
                {{ indicator.value }}
                <span class="ml-1 text-sm text-gray-500">{{ indicator.helper }}</span>
              </p>
            </div>
            <span class="px-3 py-1 rounded-full text-[10px] uppercase tracking-[0.4em] border border-amber-200 text-amber-600/80 bg-white">{{ indicator.tag }}</span>
          </div>
          <div class="mt-5 h-1.5 w-full rounded-full bg-white overflow-hidden border border-amber-100/60">
            <span
              class="block h-full rounded-full bg-gradient-to-r"
              :class="indicator.barClass"
              :style="{ width: indicator.percent + '%' }"
            ></span>
          </div>
        </article>
      </section>

      <section class="rounded-3xl border border-gray-200 bg-white shadow-sm">
        <header class="px-6 py-5 border-b border-gray-100 space-y-3 lg:space-y-0 lg:flex lg:items-center lg:justify-between gap-4">
          <div class="flex flex-col sm:flex-row gap-3 flex-1">
            <div class="relative flex-1">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </div>
              <input
                v-model="search"
                @input="onSearch"
                placeholder="Search products by name or SKU"
                class="pl-10 pr-4 py-2.5 w-full rounded-2xl bg-gray-50 border border-gray-200 text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-amber-400/60 focus:border-amber-300 text-sm"
              />
            </div>
            <select
              v-model="status"
              @change="filter"
              class="px-4 py-2.5 rounded-2xl bg-gray-50 border border-gray-200 text-sm font-medium text-gray-700 focus:ring-2 focus:ring-amber-400/60 focus:border-amber-300"
            >
              <option value="all">All Statuses</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="pending">Pending</option>
              <option value="approved">Approved</option>
              <option value="rejected">Rejected</option>
            </select>
            <select
              v-model="stockFilter"
              @change="filter"
              class="px-4 py-2.5 rounded-2xl bg-gray-50 border border-gray-200 text-sm font-medium text-gray-700 focus:ring-2 focus:ring-amber-400/60 focus:border-amber-300"
            >
              <option value="all">All Stock Levels</option>
              <option value="in-stock">In Stock</option>
              <option value="low-stock">Low Stock</option>
              <option value="out-of-stock">Out of Stock</option>
            </select>
          </div>
          <div class="flex gap-2">
            <button
              @click="toggleView"
              class="px-4 py-2.5 rounded-2xl border border-gray-200 text-sm font-medium text-gray-700 hover:bg-gray-50 flex items-center gap-2"
            >
              <svg v-if="viewMode === 'table'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
              </svg>
              <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
              <span class="hidden sm:inline">{{ viewMode === 'table' ? 'Grid' : 'List' }}</span>
            </button>
            <a
              href="/vendor/products/create"
              class="px-4 py-2.5 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 text-sm font-semibold text-black hover:from-amber-300 hover:to-orange-400 flex items-center gap-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              Add Product
            </a>
          </div>
        </header>

        <div class="px-6 py-3 flex flex-wrap items-center gap-3 text-sm text-gray-600" v-if="!loading && !error">
          <span>Showing <span class="font-semibold text-gray-900">{{ filteredSorted.length }}</span> of <span class="font-semibold text-gray-900">{{ all.length }}</span> products</span>
          <button
            v-if="search || status !== 'all' || stockFilter !== 'all'"
            @click="clearFilters"
            class="text-amber-600 hover:text-amber-700 font-semibold text-xs uppercase tracking-[0.3em]"
          >
            Clear filters
          </button>
        </div>
        <div v-if="!loading && !error" class="px-6 pb-5 border-b border-gray-100">
          <div class="flex flex-wrap items-center gap-3">
            <div
              v-for="chip in insightChips"
              :key="chip.label"
              class="flex items-center gap-3 rounded-2xl border px-4 py-2 text-xs uppercase tracking-[0.35em] backdrop-blur-sm transition"
              :class="[chip.accent, !chip.value ? 'opacity-60' : '']"
            >
              <span class="text-lg font-semibold tracking-normal text-gray-900">{{ chip.displayValue }}</span>
              <span class="text-gray-500">{{ chip.label }}</span>
            </div>
          </div>
        </div>

        <div v-if="loading" class="py-16 flex flex-col items-center text-gray-500">
          <div class="h-12 w-12 rounded-full border-4 border-gray-100 border-t-amber-400 animate-spin"></div>
          <p class="mt-4 text-sm">Loading products...</p>
        </div>

        <div v-else-if="error" class="py-16 text-center space-y-4">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-red-50 text-red-500 mx-auto">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </div>
          <p class="text-red-600 font-medium">{{ error }}</p>
          <button @click="loadProducts" class="px-4 py-2 rounded-2xl bg-gradient-to-r from-amber-400 to-orange-500 text-sm font-semibold text-white shadow">
            Retry
          </button>
        </div>

        <div v-else-if="viewMode === 'table'" class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-100 text-sm text-gray-700">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
              <tr>
                <th class="px-6 py-3 text-left">Product</th>
                <th class="px-6 py-3 text-left">Price</th>
                <th class="px-6 py-3 text-left">Approval</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Payout split</th>
                <th class="px-6 py-3 text-left">Inventory</th>
                <th class="px-6 py-3 text-left">Created</th>
                <th class="px-6 py-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
              <tr v-for="p in filteredSorted" :key="p.id" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4">
                  <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-gray-100 border border-gray-200 overflow-hidden flex-shrink-0">
                      <img
                        v-if="productImage(p)"
                        :src="productImage(p)"
                        alt=""
                        class="w-full h-full object-cover"
                        @error="handleImageError"
                      />
                      <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                      </div>
                    </div>
                    <div class="min-w-0 flex-1">
                      <p class="font-semibold text-gray-900 truncate">{{ p.name }}</p>
                      <p class="text-xs text-gray-500 mt-0.5">SKU: {{ p.sku || '-' }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <p class="font-semibold text-gray-900">{{ formatCurrency(p.price) }}</p>
                </td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border" :class="approvalStatusClass(p)">
                    <span class="w-1.5 h-1.5 rounded-full mr-2" :class="approvalStatusDotClass(p)"></span>
                    {{ approvalStatusLabel(p) }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border" :class="productStatusClass(p)">
                    <span class="w-1.5 h-1.5 rounded-full mr-2" :class="productStatusDotClass(p)"></span>
                    {{ productStatusLabel(p) }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div v-for="share in [shareBreakdown(p)]" :key="`share-${p.id || p.sku || p.name}`" class="space-y-2 text-sm text-gray-700">
                    <div class="flex items-center justify-between">
                      <span class="font-semibold text-gray-900">Vendor share</span>
                      <span>{{ formatCurrency(share.vendorAmount) }}</span>
                    </div>
                    <p class="text-xs text-gray-500">{{ formatPercent(share.vendorRate) }}</p>
                    <div class="flex items-center justify-between pt-1 border-t border-dashed border-gray-200">
                      <span class="font-semibold text-gray-900">Toonga share</span>
                      <span>{{ formatCurrency(share.toongaAmount) }}</span>
                    </div>
                    <p class="text-xs text-gray-500">
                      {{ formatPercent(share.toongaRate) }}
                      <span v-if="share.cashbackRate" class="text-amber-600">
                        (includes cashback {{ formatPercent(share.cashbackRate) }})
                      </span>
                    </p>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span v-if="(p.quantity ?? 0) <= 0" class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold border border-red-200 bg-red-50 text-red-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                    Out of stock
                  </span>
                  <span v-else-if="(p.quantity ?? 0) <= 5" class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold border border-amber-200 bg-amber-50 text-amber-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    Low: {{ p.quantity }}
                  </span>
                  <span v-else class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold border border-green-200 bg-green-50 text-green-700">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                    In stock: {{ p.quantity }}
                  </span>
                </td>
                <td class="px-6 py-4 text-gray-500 text-sm">{{ formatDate(p.created_at) }}</td>
                <td class="px-6 py-4 text-right text-sm">
                  <div class="inline-flex items-center gap-3">
                    <a :href="`/vendor/products/${p.id}/edit`" class="text-amber-600 hover:text-amber-700 font-semibold">Edit</a>
                    <button @click="confirmDelete(p)" class="text-red-600 hover:text-red-700 font-semibold">Delete</button>
                  </div>
                </td>
              </tr>
              <tr v-if="!filteredSorted.length">
                <td colspan="8" class="px-6 py-12 text-center text-gray-500">No products match your filters.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-else class="px-6 py-6 grid gap-4 md:grid-cols-2">
          <article
            v-for="p in filteredSorted"
            :key="p.id"
            class="rounded-3xl border border-gray-200 bg-white p-5 space-y-4 shadow-sm hover:shadow-md transition"
          >
            <div class="flex items-center gap-4">
              <div class="w-20 h-20 rounded-2xl bg-gray-100 border border-gray-200 overflow-hidden">
                <img v-if="productImage(p)" :src="productImage(p)" class="w-full h-full object-cover" @error="handleImageError" />
                <div v-else class="w-full h-full flex items-center justify-center text-gray-400">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
              </div>
              <div class="flex-1 min-w-0">
                <p class="text-lg font-semibold text-gray-900 truncate">{{ p.name }}</p>
                <p class="text-xs text-gray-500">SKU: {{ p.sku || '-' }}</p>
              </div>
            </div>
            <div class="flex flex-wrap gap-2">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border" :class="approvalStatusClass(p)">{{ approvalStatusLabel(p) }}</span>
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border" :class="productStatusClass(p)">{{ productStatusLabel(p) }}</span>
              <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border border-gray-200 text-gray-700">{{ formatCurrency(p.price) }}</span>
            </div>
            <div class="space-y-2 text-sm text-gray-700" v-for="share in [shareBreakdown(p)]" :key="`split-${p.id || p.sku || p.name}`">
              <div class="flex items-center justify-between">
                <span>Vendor share</span>
                <span class="font-semibold text-gray-900">{{ formatCurrency(share.vendorAmount) }}</span>
              </div>
              <div class="flex items-center justify-between">
                <span>Toonga share</span>
                <span class="font-semibold text-gray-900">{{ formatCurrency(share.toongaAmount) }}</span>
              </div>
              <p class="text-xs text-gray-500">
                {{ formatPercent(share.vendorRate) }} / {{ formatPercent(share.toongaRate) }}
                <span v-if="share.cashbackRate" class="text-amber-600">
                  Cashback {{ formatPercent(share.cashbackRate) }} from Toonga
                </span>
              </p>
            </div>
            <div class="flex items-center justify-between text-sm text-gray-600">
              <span>Inventory: {{ p.quantity ?? 0 }}</span>
              <span class="text-gray-500">{{ formatDate(p.created_at) }}</span>
            </div>
            <div class="flex items-center gap-3">
              <a :href="`/vendor/products/${p.id}/edit`" class="flex-1 text-center rounded-2xl border border-gray-200 text-gray-700 font-semibold py-2 hover:bg-gray-50 transition">Edit</a>
              <button @click="confirmDelete(p)" class="flex-1 text-center rounded-2xl border border-red-200 text-red-600 font-semibold py-2 hover:bg-red-50 transition">Delete</button>
            </div>
          </article>
          <div v-if="!filteredSorted.length" class="col-span-full text-center text-gray-500 py-12">
            Start by adding your first product.
          </div>
        </div>
      </section>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'
import axios from 'axios'

export default {
  components: { VendorLayout },
  data() {
    return {
      loading: true,
      search: '',
      status: 'all',
      stockFilter: 'all',
      viewMode: 'table',
      all: [],
      filtered: [],
      error: '',
      searchTimer: null,
      siteSettings: typeof window !== 'undefined' ? window.siteSettings || {} : {},
    }
  },
  computed: {
    filteredSorted() {
      const arr = Array.isArray(this.filtered) ? this.filtered : []
      try {
        return [...arr].sort((a, b) => {
          const ad = a?.created_at ? new Date(a.created_at).getTime() : 0
          const bd = b?.created_at ? new Date(b.created_at).getTime() : 0
          return bd - ad
        })
      } catch (error) {
        return arr
      }
    },
    stats() {
      const list = Array.isArray(this.all) ? this.all : []
      let approved = 0
      let pending = 0
      let rejected = 0
      let draft = 0
      let outOfStock = 0
      let lowStock = 0

      for (const p of list) {
        const s = this.resolveApprovalStatus(p)
        if (s === 'approved') approved++
        else if (s === 'pending') pending++
        else if (s === 'rejected') rejected++
        else if (s === 'draft') draft++

        const qty = Number(p.quantity ?? 0)
        if (!qty || qty <= 0) outOfStock++
        else if (qty <= 5) lowStock++
      }
      return { total: list.length, approved, pending, rejected, draft, outOfStock, lowStock }
    },
    summaryCards() {
      return [
        { label: 'Total products', value: this.formatNumber(this.stats.total), helper: 'All listings' },
        { label: 'Approved', value: this.formatNumber(this.stats.approved), helper: 'Live on Toonga' },
        { label: 'Pending review', value: this.formatNumber(this.stats.pending), helper: 'Waiting for QC' },
        { label: 'Out of stock', value: this.formatNumber(this.stats.outOfStock), helper: 'Needs restock' },
      ]
    },
    healthIndicators() {
      const total = this.stats.total || 0
      const safeTotal = total || 1
      const clamp = (value) => Math.max(0, Math.min(100, Math.round(value)))
      const approvalPercent = total ? (this.stats.approved / safeTotal) * 100 : 0
      const pendingPercent = total ? (this.stats.pending / safeTotal) * 100 : 0
      const riskTotal = (this.stats.outOfStock || 0) + (this.stats.lowStock || 0)
      const stockPercent = total ? (riskTotal / safeTotal) * 100 : 0

      return [
        {
          label: 'Approval rate',
          value: `${clamp(approvalPercent)}%`,
          helper: `${this.formatNumber(this.stats.approved)} live`,
          tag: 'Quality',
          percent: clamp(approvalPercent),
          barClass: 'from-emerald-500/80 to-green-400/40',
        },
        {
          label: 'Pending review',
          value: `${clamp(pendingPercent)}%`,
          helper: `${this.formatNumber(this.stats.pending)} queued`,
          tag: 'Review',
          percent: clamp(pendingPercent),
          barClass: 'from-amber-400/80 to-orange-500/40',
        },
        {
          label: 'Inventory at risk',
          value: `${clamp(stockPercent)}%`,
          helper: `${this.formatNumber(riskTotal)} alerts`,
          tag: 'Stock',
          percent: clamp(stockPercent),
          barClass: 'from-rose-400/80 to-red-500/40',
        },
      ]
    },
    insightChips() {
      const chips = [
        {
          label: 'Approved',
          value: this.stats.approved,
          accent: 'border-green-200 bg-green-50 text-green-700',
        },
        {
          label: 'Pending',
          value: this.stats.pending,
          accent: 'border-amber-200 bg-amber-50 text-amber-700',
        },
        {
          label: 'Rejected',
          value: this.stats.rejected,
          accent: 'border-red-200 bg-red-50 text-red-700',
        },
        {
          label: 'Out of stock',
          value: this.stats.outOfStock,
          accent: 'border-gray-200 bg-gray-50 text-gray-600',
        },
        {
          label: 'Low stock',
          value: this.stats.lowStock,
          accent: 'border-orange-200 bg-orange-50 text-orange-700',
        },
      ]

      return chips.map((chip) => ({
        ...chip,
        displayValue: this.formatNumber(chip.value || 0),
      }))
    },
  },
  async mounted() {
    await this.loadProducts()
    const savedView = localStorage.getItem('vendorProductsView')
    if (savedView) this.viewMode = savedView
  },
  methods: {
    async loadProducts() {
      this.loading = true
      this.error = ''
      try {
        const response = await axios.get('/api/vendor/products', { withCredentials: true })
        const payload = response.data?.products ?? response.data?.data ?? []
        this.all = Array.isArray(payload) ? payload : []
        this.filter()
      } catch (error) {
        console.error('Failed to load products', error)
        this.error = 'Failed to load products.'
      } finally {
        this.loading = false
      }
    },
    onSearch() {
      clearTimeout(this.searchTimer)
      this.searchTimer = setTimeout(() => this.filter(), 300)
    },
    filter() {
      const q = this.search.trim().toLowerCase()
      const statusFilter = (this.status || 'all').toLowerCase()
      const stock = (this.stockFilter || 'all').toLowerCase()
      const statusOf = (p) => (p.approval_status || '').toLowerCase()

      this.filtered = this.all.filter((product) => {
        const matchesSearch =
          !q ||
          (product.name || '').toLowerCase().includes(q) ||
          (product.sku || '').toLowerCase().includes(q)

        const matchesStatus = statusFilter === 'all' || statusOf(product) === statusFilter

        let matchesStock = true
        const qty = product.quantity ?? 0
        if (stock !== 'all') {
          if (stock === 'out-of-stock') matchesStock = qty <= 0
          else if (stock === 'low-stock') matchesStock = qty > 0 && qty <= 5
          else if (stock === 'in-stock') matchesStock = qty > 5
        }

        return matchesSearch && matchesStatus && matchesStock
      })
    },
    clearFilters() {
      this.search = ''
      this.status = 'all'
      this.stockFilter = 'all'
      this.filter()
    },
    toggleView() {
      this.viewMode = this.viewMode === 'table' ? 'grid' : 'table'
      localStorage.setItem('vendorProductsView', this.viewMode)
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatDate(date) {
      if (!date) return '-'
      const parsed = new Date(date)
      if (Number.isNaN(parsed.getTime())) return '-'
      return parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    },
    normalizeImg(path) {
      if (typeof path === 'string' && (path.startsWith('http://') || path.startsWith('https://'))) {
        return path
      }
      return '/' + String(path || '').replace(/^\/+/, '')
    },
    productImage(product) {
      if (!product) return null
      const collection = Array.isArray(product.images) ? product.images : []
      const candidates = [
        product.featured_image_url,
        product.image_url,
        product.featured_image,
        collection[0]?.url,
        collection[0]?.path,
      ]
      for (const item of candidates) {
        if (typeof item === 'string' && item.trim().length) {
          return this.normalizeImg(item.trim())
        }
      }
      return null
    },
    handleImageError(event) {
      event.target.style.display = 'none'
    },
    rawStatus(product) {
      return String(product.approval_status || '').toLowerCase()
    },
    statusLabel(product) {
      const status = this.rawStatus(product)
      if (status === 'approved' || status === 'active') return 'Approved'
      if (status === 'pending') return 'Pending'
      if (status === 'rejected' || status === 'inactive') return 'Rejected'
      if (status === 'draft') return 'Draft'
      return status ? status.charAt(0).toUpperCase() + status.slice(1) : 'Unknown'
    },
    statusClass(product) {
      const status = this.rawStatus(product)
      return {
        'bg-green-500/10 text-green-100 border border-green-400/20': status === 'approved' || status === 'active',
        'bg-amber-500/10 text-amber-100 border border-amber-400/20': status === 'pending',
        'bg-red-500/10 text-red-100 border border-red-400/20': status === 'rejected' || status === 'inactive',
        'bg-white/10 text-white border border-white/10': !status || status === 'draft',
      }
    },
    approvalStatusLabel(product) {
      const status = this.resolveApprovalStatus(product)
      if (status === 'approved') return 'Approved'
      if (status === 'pending') return 'Pending'
      if (status === 'rejected') return 'Rejected'
      return status ? status.charAt(0).toUpperCase() + status.slice(1) : 'Unknown'
    },
    approvalStatusClass(product) {
      const status = this.resolveApprovalStatus(product)
      return {
        'bg-green-50 text-green-700 border border-green-200': status === 'approved',
        'bg-amber-50 text-amber-700 border border-amber-200': status === 'pending',
        'bg-red-50 text-red-700 border border-red-200': status === 'rejected',
        'bg-gray-50 text-gray-600 border border-gray-200': !status,
      }
    },
    approvalStatusDotClass(product) {
      const status = this.resolveApprovalStatus(product)
      return {
        'bg-green-400': status === 'approved',
        'bg-amber-400': status === 'pending',
        'bg-red-400': status === 'rejected',
        'bg-gray-300': !status,
      }
    },
    productStatusLabel(product) {
      const s = this.resolveProductStatus(product)
      if (s === 'active') return 'Active'
      if (s === 'inactive') return 'Inactive'
      return s ? s.charAt(0).toUpperCase() + s.slice(1) : 'Unknown'
    },
    productStatusClass(product) {
      const s = this.resolveProductStatus(product)
      return {
        'bg-blue-50 text-blue-700 border border-blue-200': s === 'active',
        'bg-gray-50 text-gray-600 border border-gray-200': s === 'inactive' || !s,
      }
    },
    productStatusDotClass(product) {
      const s = this.resolveProductStatus(product)
      return {
        'bg-blue-400': s === 'active',
        'bg-gray-300': s === 'inactive' || !s,
      }
    },
    commissionRate(product) {
      const candidates = [
        product?.commission_rate,
        product?.category?.default_commission_rate,
        product?.vendor?.commission_rate,
        this.siteSettings?.default_commission_rate,
      ]
      for (const value of candidates) {
        const num = Number(value)
        if (!Number.isNaN(num) && num > 0) {
          return Math.min(100, Math.max(0, num))
        }
      }
      return 10
    },
    shareBreakdown(product) {
      const price = Number(product?.price || 0)
      const toongaRate = this.commissionRate(product)
      const vendorRate = Math.max(0, Math.min(100, 100 - toongaRate))
      const vendorAmount = (price * vendorRate) / 100
      const toongaAmount = Math.max(price - vendorAmount, 0)
      const cashbackRate = Number(product?.cashback_percentage || 0)
      return {
        price,
        vendorRate,
        toongaRate,
        vendorAmount,
        toongaAmount,
        cashbackRate: cashbackRate > 0 ? cashbackRate : 0,
      }
    },
    formatPercent(value) {
      const num = Number(value || 0)
      if (Number.isNaN(num)) return '0%'
      if (Number.isInteger(num)) return `${num}%`
      return `${(Math.round(num * 10) / 10).toFixed(1)}%`
    },
    resolveApprovalStatus(product) {
      const candidates = [product?.approval_status, product?.status, product?.product_status]
      const normalized = (candidates.find((val) => typeof val === 'string' && val.trim().length) || '').toString().toLowerCase()
      if (normalized === 'active') return 'approved'
      if (normalized === 'inactive' && product?.approval_status) return product.approval_status.toString().toLowerCase()
      return normalized
    },
    resolveProductStatus(product) {
      const candidates = [product?.product_status, product?.status]
      let normalized = (candidates.find((val) => typeof val === 'string' && val.trim().length) || '').toString().toLowerCase()
      if (!normalized && product?.approval_status) {
        normalized = product.approval_status.toString().toLowerCase() === 'approved' ? 'active' : 'inactive'
      }
      if (['approved', 'pending', 'rejected'].includes(normalized)) {
        return normalized === 'approved' ? 'active' : 'inactive'
      }
      return normalized
    },
    confirmDelete(product) {
      if (!window.confirm(`Delete product "${product.name}"? This cannot be undone.`)) return
      axios
        .delete(`/api/vendor/products/${product.id}`, { withCredentials: true })
        .then(() => {
          this.all = this.all.filter((item) => item.id !== product.id)
          this.filter()
        })
        .catch((error) => {
          console.error('Delete failed', error)
          alert('Failed to delete product. Please try again.')
        })
    },
  },
}
</script>
