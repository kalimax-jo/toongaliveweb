<template>
  <SalesLayout pageTitle="Vendors" pageDescription="Read-only list of vendors and their status">
    <div class="admin-card">
      <div class="admin-card-header flex items-center justify-between gap-3 flex-wrap">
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

      <div v-else class="admin-table-wrap">
        <table class="admin-table">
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
            </tr>
            <tr v-if="items.length === 0">
              <td colspan="9" class="px-6 py-10 text-center text-gray-500">No vendors found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="admin-card-footer flex items-center justify-between" v-if="total > 0">
        <div class="text-sm text-gray-600">Page {{ page }} of {{ lastPage }} &middot; {{ total }} total</div>
        <div class="flex items-center gap-2">
          <button @click="prev" :disabled="page<=1" class="px-3 py-1.5 text-sm rounded-md border border-gray-300 disabled:opacity-50">Prev</button>
          <button @click="next" :disabled="page>=lastPage" class="px-3 py-1.5 text-sm rounded-md border border-gray-300 disabled:opacity-50">Next</button>
        </div>
      </div>
    </div>
  </SalesLayout>
  
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'
import { ArrowDownTrayIcon, EyeIcon } from '@heroicons/vue/24/outline'

export default {
  name: 'SalesVendorsList',
  components: { SalesLayout, ArrowDownTrayIcon, EyeIcon },
  data() { return { items: [], loading: true, page: 1, lastPage: 1, total: 0, perPage: 20, status: '', contractStatus: '', errorMsg: '', debugMode: false, lastUrl: '', lastStatus: null, lastTotal: 0, lastRawType: '', sampleFirst: null } },
  mounted() { try { const u = new URL(window.location.href); this.debugMode = (u.searchParams.get('debug') === '1') } catch (_) {} this.fetch() },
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
    formatDate(d) {
      if (!d) return '-'
      const dt = new Date(d)
      if (isNaN(dt.getTime())) return '-'
      return dt.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
    }
  }
}
</script>


