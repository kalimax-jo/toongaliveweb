<template>
  <div class="min-h-screen bg-gray-50">
    <header class="bg-white border-b border-gray-200">
      <div class="max-w-6xl mx-auto px-4 py-5 flex items-center justify-between">
        <div>
          <h1 class="text-2xl font-semibold text-gray-900">Partner Dashboard</h1>
          <p class="text-sm text-gray-500">Submit offers and monitor ad performance</p>
        </div>
        <form method="POST" action="/partner/logout">
          <input type="hidden" name="_token" :value="csrf">
          <button class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-medium">Logout</button>
        </form>
      </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8 space-y-8">
      <section class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white border border-gray-200 rounded-xl p-4">
          <p class="text-sm text-gray-500">Active Offers</p>
          <p class="text-3xl font-semibold text-gray-900 mt-2">{{ stats.active_offers }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
          <p class="text-sm text-gray-500">Pending Review</p>
          <p class="text-3xl font-semibold text-gray-900 mt-2">{{ stats.pending_offers }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
          <p class="text-sm text-gray-500">Running Ads</p>
          <p class="text-3xl font-semibold text-gray-900 mt-2">{{ stats.running_ads }}</p>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-4">
          <p class="text-sm text-gray-500">Active Channels</p>
          <p class="text-3xl font-semibold text-gray-900 mt-2">{{ Object.keys(stats.channels).length }}</p>
        </div>
      </section>

      <section class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-semibold text-gray-900">Submit Offer</h2>
          <span class="text-xs text-gray-500 uppercase tracking-wide">{{ formStatus }}</span>
        </div>
        <form class="grid grid-cols-1 lg:grid-cols-2 gap-4" @submit.prevent="submitOffer">
          <div>
            <label class="text-sm font-medium text-gray-700">Title</label>
            <input v-model="form.title" type="text" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500">
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700">Miles Required</label>
            <input v-model.number="form.miles_required" type="number" min="1" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700">Offer Value (RWF)</label>
            <input v-model.number="form.value" type="number" min="0" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700">Quantity Available</label>
            <input v-model.number="form.quantity_available" type="number" min="1" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700">Starts At</label>
            <input v-model="form.starts_at" type="date" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700">Expires At</label>
            <input v-model="form.expires_at" type="date" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2">
          </div>
          <div class="lg:col-span-2">
            <label class="text-sm font-medium text-gray-700">Description</label>
            <textarea v-model="form.description" rows="4" class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
          </div>
          <div>
            <label class="text-sm font-medium text-gray-700">Image</label>
            <input type="file" @change="onImageChange" class="mt-1 w-full text-sm text-gray-600">
          </div>
          <div class="lg:col-span-2 flex justify-end gap-3">
            <button type="button" @click="resetForm" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700">Clear</button>
            <button type="submit" :disabled="submitting" class="px-5 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700 disabled:opacity-50">
              {{ submitting ? 'Submitting…' : 'Submit Offer' }}
            </button>
          </div>
        </form>
      </section>

      <section class="bg-white border border-gray-200 rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
          <h2 class="text-lg font-semibold text-gray-900">Recent Offers</h2>
          <span class="text-sm text-gray-500">{{ offers.total || 0 }} total</span>
        </div>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Title</th>
                <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Miles</th>
                <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Value</th>
                <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Status</th>
                <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase text-xs">Created</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
              <tr v-for="offer in offers.data" :key="offer.id">
                <td class="px-4 py-3 font-medium text-gray-900">{{ offer.title }}</td>
                <td class="px-4 py-3 text-gray-700">{{ offer.miles_required }}</td>
                <td class="px-4 py-3 text-gray-700">{{ formatCurrency(offer.value) }}</td>
                <td class="px-4 py-3">
                  <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium" :class="statusClass(offer.status)">
                    {{ offer.status }}
                  </span>
                </td>
                <td class="px-4 py-3 text-gray-600">{{ formatDate(offer.created_at) }}</td>
              </tr>
              <tr v-if="!offers.data.length">
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">No offers yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="bg-white border border-gray-200 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Ad Channel Performance</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="bg-gray-50 rounded-lg p-4 text-center">
            <p class="text-xs uppercase text-gray-500 tracking-wide">Impressions</p>
            <p class="text-2xl font-semibold text-gray-900 mt-1">{{ formatNumber(adReports.report.impressions) }}</p>
          </div>
          <div class="bg-gray-50 rounded-lg p-4 text-center">
            <p class="text-xs uppercase text-gray-500 tracking-wide">Clicks</p>
            <p class="text-2xl font-semibold text-gray-900 mt-1">{{ formatNumber(adReports.report.clicks) }}</p>
          </div>
          <div class="bg-gray-50 rounded-lg p-4 text-center">
            <p class="text-xs uppercase text-gray-500 tracking-wide">Engagements</p>
            <p class="text-2xl font-semibold text-gray-900 mt-1">{{ formatNumber(adReports.report.engagements) }}</p>
          </div>
        </div>
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
          <div v-for="(count, channel) in adReports.channel_counts" :key="channel" class="p-4 border border-gray-200 rounded-lg">
            <p class="text-sm font-semibold text-gray-900">{{ formatChannel(channel) }}</p>
            <p class="text-xs text-gray-500">{{ count }} active campaigns</p>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'PartnerDashboard',
  data() {
    return {
      csrf: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
      stats: { active_offers: 0, pending_offers: 0, running_ads: 0, channels: {} },
      adReports: { report: { impressions: 0, clicks: 0, engagements: 0 }, channel_counts: {} },
      offers: { data: [], total: 0 },
      form: {
        title: '',
        description: '',
        miles_required: null,
        value: null,
        quantity_available: null,
        starts_at: '',
        expires_at: '',
        image: null,
      },
      formStatus: 'Draft',
      submitting: false,
    }
  },
  mounted() {
    this.loadOverview()
    this.loadOffers()
  },
  methods: {
    async loadOverview() {
      try {
        const { data } = await axios.get('/api/partner/overview', { withCredentials: true })
        this.stats = data.stats || this.stats
        this.adReports = data.ad_reports ? { ...this.adReports, ...data.ad_reports } : this.adReports
        this.offers.data = data.recent_offers || this.offers.data
      } catch (error) {
        console.error('Failed to load partner overview', error)
      }
    },
    async loadOffers(page = 1) {
      try {
        const { data } = await axios.get('/api/partner/offers', {
          params: { page, per_page: 10 },
          withCredentials: true,
        })
        this.offers = data.offers || this.offers
      } catch (error) {
        console.error('Failed to load offers', error)
      }
    },
    onImageChange(event) {
      const file = event.target.files[0]
      this.form.image = file || null
    },
    resetForm() {
      this.form = {
        title: '',
        description: '',
        miles_required: null,
        value: null,
        quantity_available: null,
        starts_at: '',
        expires_at: '',
        image: null,
      }
      this.formStatus = 'Draft'
    },
    async submitOffer() {
      this.submitting = true
      const body = new FormData()
      Object.entries(this.form).forEach(([key, value]) => {
        if (value !== null && value !== '') {
          body.append(key, value)
        }
      })
      try {
        await axios.post('/api/partner/offers', body, {
          headers: { 'Content-Type': 'multipart/form-data' },
          withCredentials: true,
        })
        this.formStatus = 'Submitted'
        this.resetForm()
        this.loadOverview()
        this.loadOffers()
        alert('Offer submitted for review.')
      } catch (error) {
        console.error('Failed to submit offer', error)
        alert(error.response?.data?.message || 'Failed to submit offer.')
      } finally {
        this.submitting = false
      }
    },
    statusClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': key === 'active',
        'bg-yellow-100 text-yellow-800': key === 'pending',
        'bg-gray-100 text-gray-800': key === 'inactive',
      }
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatDate(date) {
      if (!date) return '—'
      const d = new Date(date)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
    },
    formatChannel(value) {
      if (!value) return 'Channel'
      return value.charAt(0).toUpperCase() + value.slice(1)
    },
  },
}
</script>
