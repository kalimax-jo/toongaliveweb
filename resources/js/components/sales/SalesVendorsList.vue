<template>
  <SalesLayout pageTitle="Vendors" pageDescription="Read-only list of vendors and their status">
    <div class="bg-white border border-gray-200 rounded-xl">
      <div class="p-4 border-b flex items-center justify-between gap-3 flex-wrap">
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600">Status</span>
            <select v-model="status" @change="refresh(1)" class="border border-gray-300 rounded-md px-3 py-1.5 text-sm">
              <option value="">All</option>
              <option value="approved">Approved</option>
              <option value="pending">Pending</option>
              <option value="rejected">Rejected</option>
              <option value="suspended">Suspended</option>
            </select>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600">Contract</span>
            <select v-model="contractStatus" @change="refresh(1)" class="border border-gray-300 rounded-md px-3 py-1.5 text-sm">
              <option value="">All</option>
              <option value="approved">Approved</option>
              <option value="signed">Signed</option>
              <option value="uploaded">Uploaded</option>
              <option value="terms_accepted">Terms Accepted</option>
              <option value="viewed">Viewed</option>
              <option value="rejected">Rejected</option>
              <option value="none">No Contract</option>
            </select>
          </div>
        </div>
        <div class="flex items-center gap-2">
          <span class="text-sm text-gray-600">Per page</span>
          <select v-model.number="perPage" @change="refresh(1)" class="border border-gray-300 rounded-md px-2 py-1.5 text-sm">
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
        </div>
        <a href="/sales/vendors/create" class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">
          Onboard Vendor
        </a>
      </div>

      <div v-if="errorMsg" class="px-4 py-2 bg-red-50 text-red-700 border-t border-red-200 text-sm">
        {{ errorMsg }}
      </div>

      <div v-if="loading" class="p-8 text-center text-gray-500">Loading vendors&hellip;</div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 w-12">#</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Business</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Contact</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Email</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Phone</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Contract</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Approved</th>
              <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Created</th>
              <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600">Actions</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="(v, idx) in items" :key="v.id" class="hover:bg-gray-50">
              <td class="px-4 py-3 text-sm text-gray-500">{{ rowNumber(idx) }}</td>
              <td class="px-6 py-3 text-sm text-gray-900">
                <div class="flex items-center gap-3">
                  <img v-if="v.logo_url" :src="v.logo_url" alt="" class="w-8 h-8 rounded-md object-cover border border-gray-200"/>
                  <div v-else class="w-8 h-8 rounded-md bg-gray-200 flex items-center justify-center text-xs font-semibold text-gray-600">
                    {{ (v.business_name || '?').toString().charAt(0).toUpperCase() }}
                  </div>
                  <span :title="v.business_name">{{ v.business_name || '-' }}</span>
                </div>
              </td>
              <td class="px-6 py-3 text-sm text-gray-700">{{ v.contact_name || '-' }}</td>
              <td class="px-6 py-3 text-sm text-gray-700">{{ v.email || '-' }}</td>
              <td class="px-6 py-3 text-sm text-gray-700">{{ v.phone || '-' }}</td>
              <td class="px-6 py-3 text-sm">
                <span :class="statusClass(v.status)" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium">
                  {{ statusLabel(v.status) }}
                </span>
              </td>
              <td class="px-6 py-3 text-sm">
                <div class="flex items-center gap-2">
                  <span :class="contractStatusClass(v.contract_status)" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium">
                    {{ contractStatusLabel(v.contract_status) }}
                  </span>
                  <a v-if="v.contract_view_url"
                     :href="v.contract_view_url"
                     target="_blank" rel="noopener"
                     :title="'View contract'"
                     class="inline-flex items-center p-1.5 rounded hover:bg-gray-100 text-gray-600"
                  >
                    <EyeIcon class="w-4 h-4" />
                    <span class="sr-only">View contract</span>
                  </a>
                  <a v-if="v.contract_download_url && String(v.contract_status).toLowerCase()==='approved'"
                     :href="v.contract_download_url"
                     download
                     :title="'Download signed contract'"
                     class="inline-flex items-center p-1.5 rounded hover:bg-indigo-50 text-indigo-600"
                  >
                    <ArrowDownTrayIcon class="w-4 h-4" />
                    <span class="sr-only">Download signed contract</span>
                  </a>
                </div>
              </td>
              <td class="px-6 py-3 text-sm text-gray-700">{{ formatDate(v.approved_at) }}</td>
              <td class="px-6 py-3 text-sm text-gray-700">{{ formatDate(v.created_at) }}</td>
              <td class="px-6 py-3 text-sm text-right">
                <button
                  type="button"
                  class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-indigo-600 hover:bg-indigo-50"
                  @click="openVendorDetail(v)"
                >
                  <EyeIcon class="w-4 h-4" />
                  View
                </button>
              </td>
            </tr>
            <tr v-if="items.length === 0">
              <td colspan="10" class="px-6 py-10 text-center text-gray-500">No vendors found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="p-4 border-t flex items-center justify-between" v-if="total > 0">
        <div class="text-sm text-gray-600">Page {{ page }} of {{ lastPage }} &middot; {{ total }} total</div>
        <div class="flex items-center gap-2">
          <button @click="prev" :disabled="page<=1" class="px-3 py-1.5 text-sm rounded-md border border-gray-300 disabled:opacity-50">Prev</button>
          <button @click="next" :disabled="page>=lastPage" class="px-3 py-1.5 text-sm rounded-md border border-gray-300 disabled:opacity-50">Next</button>
        </div>
      </div>
    </div>
    <transition name="fade">
      <div
        v-if="detailOpen"
        class="fixed inset-0 z-40 flex items-start justify-center bg-gray-900/70 px-4 py-10"
        @click.self="closeVendorDetail"
      >
        <div class="w-full max-w-5xl overflow-hidden rounded-2xl bg-white shadow-2xl">
          <div class="flex items-start justify-between gap-4 border-b border-gray-100 px-6 py-4">
            <div class="flex items-start gap-4">
              <img
                v-if="detailVendor && detailVendor.logo_url"
                :src="detailVendor.logo_url"
                alt=""
                class="h-12 w-12 rounded-xl object-cover border border-gray-200"
              />
              <div v-else class="h-12 w-12 rounded-xl bg-gray-200 flex items-center justify-center text-sm font-semibold text-gray-600">
                {{ (detailVendor && detailVendor.business_name ? detailVendor.business_name.charAt(0) : 'V').toUpperCase() }}
              </div>
              <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-gray-500">Vendor overview</p>
                <h3 class="text-lg font-semibold text-gray-900">
                  {{ (detailVendor && (detailVendor.business_name || detailVendor.contact_name)) || 'Vendor' }}
                </h3>
                <div class="mt-1 flex flex-wrap gap-2 text-xs text-gray-500">
                  <span class="inline-flex items-center rounded-full border border-gray-200 px-2 py-0.5">
                    Status: {{ statusLabel(detailVendor && detailVendor.status) }}
                  </span>
                  <span v-if="detailContract" class="inline-flex items-center rounded-full border border-gray-200 px-2 py-0.5">
                    Contract: {{ contractStatusLabel(detailContract.status) }}
                  </span>
                </div>
              </div>
            </div>
            <button
              type="button"
              class="rounded-full border border-gray-200 p-2 text-gray-500 hover:bg-gray-50"
              @click="closeVendorDetail"
            >
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div v-if="detailLoading" class="p-10 text-center text-gray-500">
            Loading vendor details&hellip;
          </div>
          <div v-else-if="detailError" class="p-10 text-center space-y-4">
            <p class="text-red-600 font-medium">{{ detailError }}</p>
            <button
              class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
              @click="retryVendorDetail"
            >
              Retry
            </button>
          </div>
          <div v-else class="space-y-6 p-6">
            <section>
              <h4 class="text-xs font-semibold uppercase tracking-[0.3em] text-gray-500">Performance snapshot</h4>
              <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <article
                  v-for="card in detailMetricCards"
                  :key="card.label"
                  class="rounded-xl border border-gray-100 bg-gray-50 px-4 py-3"
                >
                  <p class="text-[11px] uppercase tracking-widest text-gray-500">{{ card.label }}</p>
                  <p class="mt-1 text-xl font-semibold text-gray-900">{{ card.value }}</p>
                  <p class="text-xs text-gray-500">{{ card.helper }}</p>
                </article>
              </div>
            </section>

            <section class="grid gap-6 md:grid-cols-2">
              <div class="rounded-xl border border-gray-100 p-4">
                <h5 class="text-sm font-semibold text-gray-800">Vendor profile</h5>
                <dl class="mt-3 space-y-2 text-sm text-gray-600">
                  <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Business</dt>
                    <dd class="text-right font-medium text-gray-900">{{ (detailVendor && detailVendor.business_name) || '—' }}</dd>
                  </div>
                  <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Contact person</dt>
                    <dd class="text-right text-gray-800">{{ (detailVendor && detailVendor.contact_name) || '—' }}</dd>
                  </div>
                  <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Email</dt>
                    <dd class="text-right text-gray-800">{{ (detailVendor && detailVendor.email) || '—' }}</dd>
                  </div>
                  <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Phone</dt>
                    <dd class="text-right text-gray-800">{{ (detailVendor && detailVendor.phone) || '—' }}</dd>
                  </div>
                  <div class="flex justify-between gap-4">
                    <dt class="text-gray-500">Website</dt>
                    <dd
                      class="text-right text-indigo-600 underline decoration-dotted decoration-indigo-400"
                      v-if="detailVendor && detailVendor.website"
                    >
                      <a :href="detailVendor.website" target="_blank" rel="noopener">{{ detailVendor.website }}</a>
                    </dd>
                    <dd v-else class="text-right text-gray-800">—</dd>
                  </div>
                  <div>
                    <dt class="text-gray-500">Address</dt>
                    <dd class="text-gray-800">{{ (detailVendor && detailVendor.address) || '—' }}</dd>
                  </div>
                  <div>
                    <dt class="text-gray-500">Categories</dt>
                    <dd class="mt-1 flex flex-wrap gap-2">
                      <span
                        v-for="cat in detailCategoryList"
                        :key="cat.id"
                        class="inline-flex items-center rounded-full border border-gray-200 px-2 py-0.5 text-xs text-gray-700"
                      >
                        {{ cat.name }}
                        <span v-if="cat.is_primary" class="ml-1 text-[10px] uppercase text-indigo-500">Primary</span>
                      </span>
                      <span v-if="!detailCategoryList.length" class="text-xs text-gray-400">No categories linked.</span>
                    </dd>
                  </div>
                </dl>
              </div>
              <div class="rounded-xl border border-gray-100 p-4">
                <h5 class="text-sm font-semibold text-gray-800">Linked user</h5>
                <div v-if="detailUser" class="mt-3 space-y-2 text-sm text-gray-600">
                  <p class="text-base font-semibold text-gray-900">{{ detailUser.name }}</p>
                  <p>{{ detailUser.email }}</p>
                  <p>{{ detailUser.phone || '—' }}</p>
                  <p class="text-xs text-gray-500">Role: {{ detailUser.role || 'vendor' }}</p>
                  <p class="text-xs text-gray-500">
                    Last login: {{ detailUser.last_login_at ? formatDateTime(detailUser.last_login_at) : '—' }}
                  </p>
                  <span
                    class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold"
                    :class="detailUser.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                  >
                    {{ detailUser.is_active ? 'Active' : 'Disabled' }}
                  </span>
                </div>
                <div v-else class="mt-4 rounded-lg border border-dashed border-gray-200 p-4 text-center text-sm text-gray-500">
                  No user account is linked to this vendor.
                </div>
              </div>
            </section>

            <section class="grid gap-6 md:grid-cols-2">
              <div class="rounded-xl border border-gray-100 p-4">
                <h5 class="text-sm font-semibold text-gray-800">MoMo accounts</h5>
                <ul class="mt-3 space-y-2 text-sm text-gray-700">
                  <li
                    v-for="account in detailAccounts"
                    :key="account.id"
                    class="rounded-lg border border-gray-200 px-3 py-2 flex items-center justify-between"
                  >
                    <div>
                      <p class="font-semibold text-gray-900">{{ account.provider || 'Wallet' }}</p>
                      <p class="text-xs text-gray-500">{{ account.phone }}</p>
                    </div>
                    <span
                      v-if="account.is_default"
                      class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold uppercase text-emerald-600"
                    >Default</span>
                  </li>
                  <li v-if="!detailAccounts.length" class="text-xs text-gray-400">No MoMo payout details.</li>
                </ul>
              </div>
              <div class="rounded-xl border border-gray-100 p-4">
                <h5 class="text-sm font-semibold text-gray-800">Latest contract</h5>
                <div v-if="detailContract" class="mt-3 space-y-2 text-sm text-gray-600">
                  <p>Status: <span class="font-semibold text-gray-900">{{ contractStatusLabel(detailContract.status) }}</span></p>
                  <p>Signed: {{ detailContract.contract_signed_at ? formatDateTime(detailContract.contract_signed_at) : '—' }}</p>
                  <p>Approved: {{ detailContract.contract_approved_at ? formatDateTime(detailContract.contract_approved_at) : '—' }}</p>
                  <div class="flex gap-3 pt-2 text-sm font-semibold">
                    <a
                      v-if="detailContract.view_url"
                      :href="detailContract.view_url"
                      target="_blank" rel="noopener"
                      class="text-indigo-600 hover:underline"
                    >View</a>
                    <a
                      v-if="detailContract.download_url"
                      :href="detailContract.download_url"
                      class="text-amber-600 hover:underline"
                    >Download</a>
                  </div>
                </div>
                <div v-else class="mt-4 rounded-lg border border-dashed border-gray-200 p-4 text-center text-sm text-gray-500">
                  No contract has been issued yet.
                </div>
              </div>
            </section>

            <section>
              <div class="flex items-center justify-between">
                <h5 class="text-sm font-semibold text-gray-800">Recent orders</h5>
                <span class="text-xs text-gray-500">Last 5 records</span>
              </div>
              <div v-if="!detailRecentOrders.length" class="mt-3 rounded-lg border border-dashed border-gray-200 p-4 text-center text-sm text-gray-500">
                No order data yet.
              </div>
              <div v-else class="mt-3 overflow-x-auto rounded-lg border border-gray-100">
                <table class="min-w-full text-sm">
                  <thead class="bg-gray-50 text-gray-500">
                    <tr>
                      <th class="px-3 py-2 text-left">Order #</th>
                      <th class="px-3 py-2 text-left">Status</th>
                      <th class="px-3 py-2 text-left">Payment</th>
                      <th class="px-3 py-2 text-right">Total</th>
                      <th class="px-3 py-2 text-right">Commission</th>
                      <th class="px-3 py-2 text-right">Date</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100 text-gray-700">
                    <tr v-for="order in detailRecentOrders" :key="order.id">
                      <td class="px-3 py-2 font-medium text-gray-900">{{ order.order_number }}</td>
                      <td class="px-3 py-2 capitalize">{{ order.status || '-' }}</td>
                      <td class="px-3 py-2 capitalize">{{ order.payment_status || '-' }}</td>
                      <td class="px-3 py-2 text-right">{{ formatCurrency(order.total_amount) }}</td>
                      <td class="px-3 py-2 text-right">
                        {{ order.commission_amount != null ? formatCurrency(order.commission_amount) : '—' }}
                      </td>
                      <td class="px-3 py-2 text-right">{{ formatDateTime(order.created_at) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section>
              <div class="flex items-center justify-between">
                <h5 class="text-sm font-semibold text-gray-800">Recent products</h5>
                <span class="text-xs text-gray-500">Last 5 listings</span>
              </div>
              <div v-if="!detailRecentProducts.length" class="mt-3 rounded-lg border border-dashed border-gray-200 p-4 text-center text-sm text-gray-500">
                No products yet.
              </div>
              <div v-else class="mt-3 grid gap-3 md:grid-cols-2">
                <article
                  v-for="product in detailRecentProducts"
                  :key="product.id"
                  class="rounded-xl border border-gray-100 p-4"
                >
                  <p class="text-base font-semibold text-gray-900">{{ product.name }}</p>
                  <p class="text-sm text-gray-500">SKU: {{ product.sku || '—' }}</p>
                  <div class="mt-2 flex items-center gap-2 text-xs">
                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-gray-600">
                      {{ product.product_status || product.approval_status || 'pending' }}
                    </span>
                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-gray-600">{{ formatCurrency(product.price) }}</span>
                  </div>
                  <p class="mt-2 text-xs text-gray-500">Added {{ formatDateTime(product.created_at) }}</p>
                </article>
              </div>
            </section>
          </div>
        </div>
      </div>
    </transition>
  </SalesLayout>
  
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'
import { ArrowDownTrayIcon, EyeIcon } from '@heroicons/vue/24/outline'

export default {
  name: 'SalesVendorsList',
  components: { SalesLayout, ArrowDownTrayIcon, EyeIcon },
  data() {
    return {
      items: [],
      loading: true,
      page: 1,
      lastPage: 1,
      total: 0,
      perPage: 20,
      status: '',
      contractStatus: '',
      errorMsg: '',
      debugMode: false,
      lastUrl: '',
      lastStatus: null,
      lastTotal: 0,
      lastRawType: '',
      sampleFirst: null,
      detailOpen: false,
      detailLoading: false,
      detailError: '',
      detailVendor: null,
      detailUser: null,
      detailMetrics: {},
      detailContract: null,
      detailAccounts: [],
      detailRecentOrders: [],
      detailRecentProducts: [],
      detailVendorId: null,
    }
  },
  computed: {
    detailMetricCards() {
      const m = this.detailMetrics || {}
      return [
        { label: 'Products', helper: 'Catalog', value: this.formatNumber(m.products_total || 0) },
        { label: 'Live listings', helper: 'Active products', value: this.formatNumber(m.products_active || 0) },
        { label: 'Orders', helper: 'All time', value: this.formatNumber(m.orders_total || 0) },
        { label: 'Paid orders', helper: 'Completed', value: this.formatNumber(m.orders_paid || 0) },
        { label: 'Cancelled', helper: 'Orders', value: this.formatNumber(m.orders_cancelled || 0) },
        { label: 'Revenue', helper: 'Paid amount', value: this.formatCurrency(m.revenue_total || 0) },
        {
          label: 'Commission',
          helper: 'Toonga share',
          value: m.commission_total != null ? this.formatCurrency(m.commission_total) : 'N/A',
        },
      ]
    },
    detailCategoryList() {
      if (this.detailVendor && Array.isArray(this.detailVendor.categories)) {
        return this.detailVendor.categories
      }
      return []
    },
  },
  mounted() {
    try {
      const u = new URL(window.location.href)
      this.debugMode = u.searchParams.get('debug') === '1'
    } catch (_) {}
    this.fetch()
  },
  methods: {
    rowNumber(i) {
      const p = Number(this.page) || 1
      const per = Number(this.perPage) || 20
      return (p - 1) * per + (i + 1)
    },
    async fetch() {
      try {
        this.loading = true
        this.errorMsg = ''
        const params = { page: this.page, per_page: this.perPage, status: this.status, contract_status: this.contractStatus };
        try { const u = new URL('/api/sales/vendors', window.location.origin); Object.entries(params).forEach(([k,v]) => { if (v !== '' && v !== null && v !== undefined) u.searchParams.set(k, v) }); this.lastUrl = u.toString() } catch (_) { this.lastUrl = '/api/sales/vendors' }
        const r = await axios.get('/api/sales/vendors', { params })
        const raw = r.data && r.data.vendors
        const p = Array.isArray(raw)
          ? { data: raw, current_page: 1, last_page: 1, per_page: this.perPage, total: raw.length }
          : (raw || {})
        this.items = (p && p.data && typeof p.data.length === 'number') ? p.data : (Array.isArray(raw) ? raw : [])
        this.page = p.current_page || 1
        this.lastPage = p.last_page || 1
        this.perPage = p.per_page || this.perPage
        this.total = p.total || this.items.length; this.lastStatus = r.status; this.lastTotal = this.total; this.lastRawType = Array.isArray(raw) ? 'array' : (raw ? 'object' : 'null'); this.sampleFirst = (this.items && this.items.length) ? this.items[0] : null; if (this.debugMode) { console.log('sales/vendors response', { url: this.lastUrl, status: this.lastStatus, rawType: this.lastRawType, total: this.lastTotal, page: this.page, lastPage: this.lastPage, perPage: this.perPage, sample: this.sampleFirst }) }

        // If user is on an out-of-range page (e.g., page 2 but now only 1 page),
        // auto-clamp to last page and refetch once.
        if (this.page > this.lastPage && this.lastPage >= 1) {
          this.page = this.lastPage
          return this.fetch()
        }
      } catch (e) {
        this.items = []
        try { this.errorMsg = e.response?.data?.message || e.response?.statusText || e.message } catch (_) { this.errorMsg = 'Failed to load vendors' }
      } finally {
        this.loading = false
      }
    },
    refresh(toPage) {
      if (toPage) this.page = toPage
      this.fetch()
    },
    next() { if (this.page < this.lastPage) { this.page++; this.fetch() } },
    prev() { if (this.page > 1) { this.page--; this.fetch() } },
    statusLabel(s) {
      const m = String(s || '').toLowerCase()
      const map = { approved: 'Approved', pending: 'Pending', rejected: 'Rejected', suspended: 'Suspended' }
      return map[m] || (m ? m[0].toUpperCase() + m.slice(1) : 'Unknown')
    },
    statusClass(s) {
      const m = String(s || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': m === 'approved',
        'bg-yellow-100 text-yellow-800': m === 'pending',
        'bg-red-100 text-red-800': m === 'rejected',
        'bg-gray-100 text-gray-800': m === 'suspended' || !m,
      }
    },
    openVendorDetail(vendor) {
      this.detailVendorId = vendor?.id || null
      this.detailOpen = true
      this.detailVendor = vendor || null
      this.detailUser = null
      this.detailMetrics = {}
      this.detailRecentOrders = []
      this.detailRecentProducts = []
      this.detailAccounts = []
      this.detailContract = null
      this.detailError = ''
      if (this.detailVendorId) {
        this.fetchVendorDetail()
      } else {
        this.detailLoading = false
        this.detailError = 'Missing vendor identifier.'
      }
    },
    closeVendorDetail() {
      this.detailOpen = false
    },
    async fetchVendorDetail() {
      if (!this.detailVendorId) return
      this.detailLoading = true
      this.detailError = ''
      try {
        const response = await axios.get(`/api/sales/vendors/${this.detailVendorId}`)
        this.detailVendor = response.data?.vendor || this.detailVendor
        this.detailUser = response.data?.user || null
        this.detailMetrics = response.data?.metrics || {}
        this.detailContract = response.data?.latest_contract || null
        this.detailAccounts = Array.isArray(response.data?.momo_accounts) ? response.data.momo_accounts : []
        this.detailRecentOrders = Array.isArray(response.data?.recent_orders) ? response.data.recent_orders : []
        this.detailRecentProducts = Array.isArray(response.data?.recent_products) ? response.data.recent_products : []
      } catch (error) {
        console.error('Failed to load vendor detail', error)
        this.detailError = error.response?.data?.message || error.message || 'Failed to load vendor detail.'
      } finally {
        this.detailLoading = false
      }
    },
    retryVendorDetail() {
      this.fetchVendorDetail()
    },
    contractStatusLabel(s) {
      const m = String(s || '').toLowerCase()
      const map = {
        approved: 'Approved',
        signed: 'Signed',
        uploaded: 'Uploaded',
        rejected: 'Rejected',
        viewed: 'Viewed',
        terms_accepted: 'Terms Accepted',
        '': 'None',
        null: 'None',
      }
      return map[m] || (m ? m[0].toUpperCase() + m.slice(1).replace('_',' ') : 'None')
    },
    contractStatusClass(s) {
      const m = String(s || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': m === 'approved',
        'bg-blue-100 text-blue-800': m === 'signed' || m === 'uploaded' || m === 'viewed' || m === 'terms_accepted',
        'bg-red-100 text-red-800': m === 'rejected',
        'bg-gray-100 text-gray-800': !m,
      }
    },
    formatCurrency(value) {
      const number = Number(value || 0)
      return `RWF ${number.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 0 })}`
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatDateTime(value) {
      if (!value) return '-'
      const dt = new Date(value)
      if (isNaN(dt.getTime())) return '-'
      return dt.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      })
    },
    formatDate(d) {
      if (!d) return '-'
      const dt = new Date(d)
      if (isNaN(dt.getTime())) return '-'
      return dt.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
    }
  }
}
</script>
