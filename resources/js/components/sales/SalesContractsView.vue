<template>
  <SalesLayout
    pageTitle="Contracts"
    pageDescription="Monitor vendor contracts and partner agreements that have been onboarded through the sales portal">
    <div class="space-y-8">
      <!-- Summary -->
      <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl p-4">
          <p class="text-sm text-gray-500">Vendor contracts (total)</p>
          <p class="mt-2 text-2xl font-semibold text-gray-900">{{ vendorSummary.total.toLocaleString() }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
          <p class="text-sm text-gray-500">Approved in view</p>
          <p class="mt-2 text-2xl font-semibold text-emerald-600">{{ vendorSummary.approved.toLocaleString() }}</p>
          <p class="text-xs text-gray-500 mt-1">Contracts marked as approved on this page</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
          <p class="text-sm text-gray-500">Needs attention</p>
          <p class="mt-2 text-2xl font-semibold text-amber-600">{{ vendorSummary.awaiting.toLocaleString() }}</p>
          <p class="text-xs text-gray-500 mt-1">Pending, viewed or terms not yet signed</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
          <p class="text-sm text-gray-500">Active partners (total)</p>
          <p class="mt-2 text-2xl font-semibold text-indigo-600">{{ partnerSummary.total.toLocaleString() }}</p>
        </div>
      </section>

      <!-- Vendor Contracts -->
      <section class="bg-white border border-gray-200 rounded-xl">
        <div class="p-4 border-b flex flex-wrap items-center justify-between gap-3">
          <div class="flex flex-wrap items-center gap-4">
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-600">Vendor status</span>
              <select v-model="vendorStatusFilter" @change="vendorRefresh(1)" class="border border-gray-300 rounded-md px-3 py-1.5 text-sm">
                <option value="">All</option>
                <option value="approved">Approved</option>
                <option value="pending">Pending</option>
                <option value="rejected">Rejected</option>
                <option value="suspended">Suspended</option>
              </select>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-600">Contract status</span>
              <select v-model="vendorContractFilter" @change="vendorRefresh(1)" class="border border-gray-300 rounded-md px-3 py-1.5 text-sm">
                <option value="">All</option>
                <option value="approved">Approved</option>
                <option value="signed">Signed</option>
                <option value="uploaded">Uploaded</option>
                <option value="terms_accepted">Terms Accepted</option>
                <option value="viewed">Viewed</option>
                <option value="pending">Pending</option>
                <option value="rejected">Rejected</option>
                <option value="none">No Contract</option>
              </select>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="text-sm text-gray-600">Per page</span>
            <select v-model.number="vendorPerPage" @change="vendorRefresh(1)" class="border border-gray-300 rounded-md px-2 py-1.5 text-sm">
              <option :value="10">10</option>
              <option :value="20">20</option>
              <option :value="50">50</option>
            </select>
          </div>
        </div>

        <div v-if="vendorError" class="px-4 py-2 bg-red-50 text-red-700 border-b border-red-200 text-sm">
          {{ vendorError }}
        </div>

        <div v-if="vendorLoading" class="p-8 text-center text-gray-500">Loading vendor contracts…</div>

        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Business</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Contact</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Email</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Phone</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Vendor Status</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Contract</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Approved</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Created</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="vendor in vendorItems" :key="vendor.id" class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ vendor.business_name || '-' }}</td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ vendor.contact_name || '-' }}</td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ vendor.email || '-' }}</td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ vendor.phone || '-' }}</td>
                <td class="px-6 py-3 text-sm">
                  <span :class="statusClass(vendor.status)" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium">
                    {{ statusLabel(vendor.status) }}
                  </span>
                </td>
                <td class="px-6 py-3 text-sm">
                  <div class="flex items-center gap-2">
                    <span :class="contractStatusClass(vendor.contract_status)" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium">
                      {{ contractStatusLabel(vendor.contract_status) }}
                    </span>
                    <a
                      v-if="vendor.contract_view_url"
                      :href="vendor.contract_view_url"
                      target="_blank"
                      rel="noopener"
                      class="inline-flex items-center p-1.5 rounded hover:bg-indigo-50 text-indigo-600"
                      :title="'Open contract for ' + (vendor.business_name || 'vendor')">
                      <EyeIcon class="w-4 h-4" />
                      <span class="sr-only">View contract</span>
                    </a>
                    <a
                      v-if="vendor.contract_download_url && String(vendor.contract_status || '').toLowerCase() === 'approved'"
                      :href="vendor.contract_download_url"
                      download
                      class="inline-flex items-center p-1.5 rounded hover:bg-emerald-50 text-emerald-600"
                      :title="'Download signed contract for ' + (vendor.business_name || 'vendor')">
                      <ArrowDownTrayIcon class="w-4 h-4" />
                      <span class="sr-only">Download contract</span>
                    </a>
                  </div>
                </td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ formatDate(vendor.approved_at) }}</td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ formatDate(vendor.created_at) }}</td>
              </tr>
              <tr v-if="vendorItems.length === 0">
                <td colspan="8" class="px-6 py-10 text-center text-gray-500">No vendor contracts found for the current filters.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="p-4 border-t flex items-center justify-between text-sm text-gray-600" v-if="vendorTotal > 0">
          <div>Page {{ vendorPage }} of {{ vendorLastPage }} • {{ vendorTotal.toLocaleString() }} total vendors</div>
          <div class="flex items-center gap-2">
            <button @click="vendorPrev" :disabled="vendorPage <= 1" class="px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 disabled:opacity-40">Prev</button>
            <button @click="vendorNext" :disabled="vendorPage >= vendorLastPage" class="px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 disabled:opacity-40">Next</button>
          </div>
        </div>
      </section>

      <!-- Partner Agreements -->
      <section class="bg-white border border-gray-200 rounded-xl">
        <div class="p-4 border-b flex flex-wrap items-center justify-between gap-3">
          <div>
            <h3 class="text-lg font-semibold text-gray-900">Partner agreements</h3>
            <p class="text-sm text-gray-500">Partners that have been onboarded or are pending review.</p>
          </div>
          <div class="flex items-center gap-3">
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-600">Status</span>
              <select v-model="partnerStatusFilter" @change="partnerRefresh(1)" class="border border-gray-300 rounded-md px-3 py-1.5 text-sm">
                <option value="">All</option>
                <option value="approved">Approved</option>
                <option value="pending">Pending</option>
                <option value="rejected">Rejected</option>
                <option value="suspended">Suspended</option>
              </select>
            </div>
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-600">Per page</span>
              <select v-model.number="partnerPerPage" @change="partnerRefresh(1)" class="border border-gray-300 rounded-md px-2 py-1.5 text-sm">
                <option :value="10">10</option>
                <option :value="20">20</option>
                <option :value="50">50</option>
              </select>
            </div>
          </div>
        </div>

        <div v-if="partnerError" class="px-4 py-2 bg-red-50 text-red-700 border-b border-red-200 text-sm">
          {{ partnerError }}
        </div>

        <div v-if="partnerLoading" class="p-8 text-center text-gray-500">Loading partner agreements…</div>

        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Company</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Contact</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Email</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Phone</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Status</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Approved</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600">Created</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr v-for="partner in partnerItems" :key="partner.id" class="hover:bg-gray-50">
                <td class="px-6 py-3 text-sm font-medium text-gray-900">{{ partner.company_name || '-' }}</td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ partner.contact_name || '-' }}</td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ partner.email || '-' }}</td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ partner.phone || '-' }}</td>
                <td class="px-6 py-3 text-sm">
                  <span :class="statusClass(partner.status)" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium">
                    {{ statusLabel(partner.status) }}
                  </span>
                </td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ formatDate(partner.approved_at) }}</td>
                <td class="px-6 py-3 text-sm text-gray-700">{{ formatDate(partner.created_at) }}</td>
              </tr>
              <tr v-if="partnerItems.length === 0">
                <td colspan="7" class="px-6 py-10 text-center text-gray-500">No partner agreements found for the current filters.</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="p-4 border-t flex items-center justify-between text-sm text-gray-600" v-if="partnerTotal > 0">
          <div>Page {{ partnerPage }} of {{ partnerLastPage }} • {{ partnerTotal.toLocaleString() }} total partners</div>
          <div class="flex items-center gap-2">
            <button @click="partnerPrev" :disabled="partnerPage <= 1" class="px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 disabled:opacity-40">Prev</button>
            <button @click="partnerNext" :disabled="partnerPage >= partnerLastPage" class="px-3 py-1.5 rounded-md border border-gray-300 text-gray-700 disabled:opacity-40">Next</button>
          </div>
        </div>
      </section>
    </div>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'
import { ArrowDownTrayIcon, EyeIcon } from '@heroicons/vue/24/outline'

export default {
  name: 'SalesContractsView',
  components: { SalesLayout, ArrowDownTrayIcon, EyeIcon },
  data() {
    return {
      vendorItems: [],
      vendorLoading: true,
      vendorPage: 1,
      vendorLastPage: 1,
      vendorTotal: 0,
      vendorPerPage: 20,
      vendorStatusFilter: '',
      vendorContractFilter: '',
      vendorError: '',
      partnerItems: [],
      partnerLoading: true,
      partnerPage: 1,
      partnerLastPage: 1,
      partnerTotal: 0,
      partnerPerPage: 10,
      partnerStatusFilter: '',
      partnerError: '',
      debugMode: false,
      lastVendorUrl: '',
      lastPartnerUrl: ''
    }
  },
  mounted() {
    try {
      const url = new URL(window.location.href)
      this.debugMode = url.searchParams.get('debug') === '1'
    } catch (_) {
      this.debugMode = false
    }
    this.fetchVendors()
    this.fetchPartners()
  },
  computed: {
    vendorSummary() {
      const breakdown = this.vendorItems.reduce((acc, vendor) => {
        const status = String(vendor.contract_status || '').toLowerCase()
        if (status === 'approved') acc.approved += 1
        else if (['uploaded', 'signed'].includes(status)) acc.signed += 1
        else if (['pending', 'terms_accepted', 'viewed'].includes(status)) acc.awaiting += 1
        else if (status === 'rejected') acc.rejected += 1
        else acc.none += 1
        return acc
      }, { approved: 0, signed: 0, awaiting: 0, rejected: 0, none: 0 })

      return {
        total: this.vendorTotal,
        approved: breakdown.approved,
        signed: breakdown.signed,
        awaiting: breakdown.awaiting,
        rejected: breakdown.rejected
      }
    },
    partnerSummary() {
      const counts = this.partnerItems.reduce((acc, partner) => {
        const status = String(partner.status || '').toLowerCase()
        acc[status] = (acc[status] || 0) + 1
        return acc
      }, {})

      return {
        total: this.partnerTotal,
        approved: counts.approved || 0,
        pending: counts.pending || 0,
        rejected: counts.rejected || 0
      }
    }
  },
  methods: {
    async fetchVendors() {
      this.vendorLoading = true
      this.vendorError = ''
      const params = {
        page: this.vendorPage,
        per_page: this.vendorPerPage,
        status: this.vendorStatusFilter,
        contract_status: this.vendorContractFilter
      }

      try {
        const url = new URL('/api/sales/vendors', window.location.origin)
        Object.entries(params).forEach(([key, value]) => {
          if (value !== '' && value !== null && value !== undefined) {
            url.searchParams.set(key, value)
          }
        })
        this.lastVendorUrl = url.toString()
      } catch (_) {
        this.lastVendorUrl = '/api/sales/vendors'
      }

      try {
        const response = await axios.get('/api/sales/vendors', { params })
        const raw = response.data?.vendors
        const pagination = Array.isArray(raw)
          ? { data: raw, current_page: 1, last_page: 1, per_page: raw.length, total: raw.length }
          : (raw || {})

        this.vendorItems = Array.isArray(pagination.data) ? pagination.data : []
        this.vendorPage = pagination.current_page || 1
        this.vendorLastPage = pagination.last_page || 1
        this.vendorPerPage = pagination.per_page || this.vendorPerPage
        this.vendorTotal = pagination.total ?? this.vendorItems.length

        if (this.vendorPage > this.vendorLastPage && this.vendorLastPage >= 1) {
          this.vendorPage = this.vendorLastPage
          return this.fetchVendors()
        }

        if (this.debugMode) {
          console.debug('sales/contracts vendors', {
            url: this.lastVendorUrl,
            page: this.vendorPage,
            lastPage: this.vendorLastPage,
            perPage: this.vendorPerPage,
            total: this.vendorTotal
          })
        }
      } catch (error) {
        this.vendorItems = []
        this.vendorError = error?.response?.data?.message || error.message || 'Failed to load vendors'
      } finally {
        this.vendorLoading = false
      }
    },
    vendorRefresh(page) {
      if (page) this.vendorPage = page
      this.fetchVendors()
    },
    vendorNext() {
      if (this.vendorPage < this.vendorLastPage) {
        this.vendorPage += 1
        this.fetchVendors()
      }
    },
    vendorPrev() {
      if (this.vendorPage > 1) {
        this.vendorPage -= 1
        this.fetchVendors()
      }
    },
    async fetchPartners() {
      this.partnerLoading = true
      this.partnerError = ''
      const params = {
        page: this.partnerPage,
        per_page: this.partnerPerPage,
        status: this.partnerStatusFilter
      }

      try {
        const url = new URL('/api/sales/partners', window.location.origin)
        Object.entries(params).forEach(([key, value]) => {
          if (value !== '' && value !== null && value !== undefined) {
            url.searchParams.set(key, value)
          }
        })
        this.lastPartnerUrl = url.toString()
      } catch (_) {
        this.lastPartnerUrl = '/api/sales/partners'
      }

      try {
        const response = await axios.get('/api/sales/partners', { params })
        const raw = response.data?.partners
        const pagination = Array.isArray(raw)
          ? { data: raw, current_page: 1, last_page: 1, per_page: raw.length, total: raw.length }
          : (raw || {})

        this.partnerItems = Array.isArray(pagination.data) ? pagination.data : []
        this.partnerPage = pagination.current_page || 1
        this.partnerLastPage = pagination.last_page || 1
        this.partnerPerPage = pagination.per_page || this.partnerPerPage
        this.partnerTotal = pagination.total ?? this.partnerItems.length

        if (this.partnerPage > this.partnerLastPage && this.partnerLastPage >= 1) {
          this.partnerPage = this.partnerLastPage
          return this.fetchPartners()
        }

        if (this.debugMode) {
          console.debug('sales/contracts partners', {
            url: this.lastPartnerUrl,
            page: this.partnerPage,
            lastPage: this.partnerLastPage,
            perPage: this.partnerPerPage,
            total: this.partnerTotal
          })
        }
      } catch (error) {
        this.partnerItems = []
        this.partnerError = error?.response?.data?.message || error.message || 'Failed to load partners'
      } finally {
        this.partnerLoading = false
      }
    },
    partnerRefresh(page) {
      if (page) this.partnerPage = page
      this.fetchPartners()
    },
    partnerNext() {
      if (this.partnerPage < this.partnerLastPage) {
        this.partnerPage += 1
        this.fetchPartners()
      }
    },
    partnerPrev() {
      if (this.partnerPage > 1) {
        this.partnerPage -= 1
        this.fetchPartners()
      }
    },
    statusLabel(status) {
      const value = String(status || '').toLowerCase()
      const labels = {
        approved: 'Approved',
        pending: 'Pending',
        rejected: 'Rejected',
        suspended: 'Suspended'
      }
      return labels[value] || (value ? value.charAt(0).toUpperCase() + value.slice(1) : 'Unknown')
    },
    statusClass(status) {
      const value = String(status || '').toLowerCase()
      return {
        'bg-emerald-100 text-emerald-700': value === 'approved',
        'bg-amber-100 text-amber-700': value === 'pending',
        'bg-rose-100 text-rose-700': value === 'rejected',
        'bg-gray-100 text-gray-700': value === 'suspended' || !value
      }
    },
    contractStatusLabel(status) {
      const value = String(status || '').toLowerCase()
      const labels = {
        approved: 'Approved',
        signed: 'Signed',
        uploaded: 'Uploaded',
        rejected: 'Rejected',
        viewed: 'Viewed',
        terms_accepted: 'Terms Accepted',
        pending: 'Pending'
      }
      if (value === '' || value === 'null') return 'None'
      return labels[value] || value.replace('_', ' ').replace(/\b\w/g, (c) => c.toUpperCase())
    },
    contractStatusClass(status) {
      const value = String(status || '').toLowerCase()
      return {
        'bg-emerald-100 text-emerald-700': value === 'approved',
        'bg-blue-100 text-blue-700': ['signed', 'uploaded', 'viewed', 'terms_accepted'].includes(value),
        'bg-amber-100 text-amber-700': value === 'pending',
        'bg-rose-100 text-rose-700': value === 'rejected',
        'bg-gray-100 text-gray-700': !value || value === 'none'
      }
    },
    formatDate(date) {
      if (!date) return '—'
      const parsed = new Date(date)
      if (Number.isNaN(parsed.getTime())) {
        return '—'
      }
      return parsed.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
    }
  }
}
</script>
