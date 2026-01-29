<template>
  <AdminLayout pageTitle="Experiences" pageDescription="Manage experience listings" activePage="Experiences">
    <div class="space-y-6">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex-1 min-w-0">
          <div class="relative">
            <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
            <input
              v-model="filters.q"
              @input="debouncedFetch"
              type="text"
              placeholder="Search by title, vendor, location"
              class="w-full rounded-lg border border-gray-200 bg-white pl-9 pr-4 py-2.5 text-sm text-gray-700 focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
            />
          </div>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
          <a href="/admin/experience/experiences/create" class="inline-flex items-center gap-2 rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green">
            <Plus class="h-4 w-4" />
            Create Experience
          </a>
          <select v-model="filters.status" @change="fetchExperiences" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700">
            <option value="">All Statuses</option>
            <option value="draft">Draft</option>
            <option value="pending_approval">Pending Approval</option>
            <option value="published">Published</option>
            <option value="paused">Paused</option>
            <option value="rejected">Rejected</option>
            <option value="archived">Archived</option>
          </select>
          <select v-model="filters.type_id" @change="fetchExperiences" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700">
            <option value="">All Types</option>
            <option v-for="t in filterOptions.types" :key="t.id" :value="t.id">{{ t.name }}</option>
          </select>
          <select v-model="filters.vendor_id" @change="fetchExperiences" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700">
            <option value="">All Vendors</option>
            <option v-for="vendor in filterOptions.vendors" :key="vendor.id" :value="vendor.id">{{ vendor.business_name }}</option>
          </select>
          <select v-model="filters.location" @change="fetchExperiences" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700">
            <option value="">All Locations</option>
            <option v-for="loc in filterOptions.locations" :key="loc" :value="loc">{{ loc }}</option>
          </select>
          <select v-model="filters.vibe_id" @change="fetchExperiences" class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700">
            <option value="">All Vibes</option>
            <option v-for="vibe in filterOptions.vibes" :key="vibe.id" :value="vibe.id">{{ vibe.name }}</option>
          </select>
          <label class="inline-flex items-center gap-2 text-xs text-gray-600">
            <input type="checkbox" v-model="filters.low_rating" @change="fetchExperiences" />
            <Star class="h-3.5 w-3.5 text-amber-500" />
            Low rating (&lt;3)
          </label>
        </div>
      </div>

      <div class="flex items-center gap-2 flex-wrap text-xs text-gray-500">
        <div class="relative">
          <Calendar class="absolute left-2 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400" />
          <input v-model="filters.created_from" @change="fetchExperiences" type="date" class="rounded border border-gray-200 pl-7 pr-2 py-1" />
        </div>
        <div class="relative">
          <Calendar class="absolute left-2 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400" />
          <input v-model="filters.created_to" @change="fetchExperiences" type="date" class="rounded border border-gray-200 pl-7 pr-2 py-1" />
        </div>
        <button @click="resetFilters" class="inline-flex items-center gap-1 text-admin-forest hover:underline">
          <RotateCcw class="h-3.5 w-3.5" />
          Reset Filters
        </button>
      </div>

      <div v-if="loading" class="text-sm text-gray-500">Loading experiences...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Image</th>
                <th class="py-3 px-4">Title</th>
                <th class="py-3 px-4">Vendor</th>
                <th class="py-3 px-4 text-right">Base Price</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Bookings (30d)</th>
                <th class="py-3 px-4 text-right">Revenue (30d)</th>
                <th class="py-3 px-4 text-right">Rating</th>
                <th class="py-3 px-4 text-right">Cancellation rate</th>
                <th class="py-3 px-4 text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="exp in experiences" :key="exp.id" class="border-b last:border-b-0">
                <td class="py-3 px-4">
                  <div class="h-12 w-12 rounded-lg bg-gray-100 overflow-hidden">
                    <img v-if="exp.cover_media_url" :src="exp.cover_media_url" alt="" class="h-12 w-12 object-cover" />
                  </div>
                </td>
                <td class="py-3 px-4">
                  <a :href="`/admin/experience/experiences/${exp.id}`" class="font-semibold text-gray-800 hover:text-admin-forest">{{ exp.title }}</a>
                  <div class="flex flex-wrap gap-1 mt-1">
                    <span v-if="exp.flags.trending" class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-700 text-[10px]">
                      <Flame class="h-3 w-3" />
                      Trending
                    </span>
                    <span v-if="exp.flags.high_cancellation" class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-red-100 text-red-700 text-[10px]">
                      <AlertTriangle class="h-3 w-3" />
                      High cancel
                    </span>
                    <span v-if="exp.flags.low_rating" class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-red-100 text-red-700 text-[10px]">
                      <Star class="h-3 w-3" />
                      Low rating
                    </span>
                    <span v-if="exp.flags.almost_sold_out" class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px]">
                      <CircleDot class="h-3 w-3" />
                      Almost full
                    </span>
                  </div>
                </td>
                <td class="py-3 px-4 text-gray-600">{{ exp.vendor_name }}</td>
                <td class="py-3 px-4 text-right">{{ formatCurrency(exp.base_price, exp.currency) }}</td>
                <td class="py-3 px-4">
                  <span :class="statusBadge(exp.status)" class="px-2 py-1 rounded-full text-[10px] font-semibold">
                    {{ statusLabel(exp.status) }}
                  </span>
                </td>
                <td class="py-3 px-4 text-right">{{ exp.bookings_30d }}</td>
                <td class="py-3 px-4 text-right">{{ formatCurrency(exp.revenue_30d, exp.currency) }}</td>
                <td class="py-3 px-4 text-right">{{ exp.avg_rating ? exp.avg_rating.toFixed(2) : '—' }}</td>
                <td class="py-3 px-4 text-right">{{ exp.cancellation_rate }}%</td>
                <td class="py-3 px-4 text-right">
                  <div class="inline-flex items-center gap-2">
                    <a :href="`/admin/experience/experiences/${exp.id}`" class="inline-flex items-center gap-1 text-admin-forest hover:underline">
                      <Eye class="h-3.5 w-3.5" />
                      View
                    </a>
                    <a :href="`/admin/experience/experiences/${exp.id}/edit`" class="inline-flex items-center gap-1 text-admin-forest hover:underline">
                      <Pencil class="h-3.5 w-3.5" />
                      Edit
                    </a>
                    <button class="inline-flex items-center gap-1 text-admin-forest hover:underline" @click="toggleFeature(exp)">
                      <Star v-if="!exp.is_featured" class="h-3.5 w-3.5" />
                      <StarOff v-else class="h-3.5 w-3.5" />
                      {{ exp.is_featured ? 'Unfeature' : 'Feature' }}
                    </button>
                    <button v-if="exp.status === 'pending_approval'" class="inline-flex items-center gap-1 text-emerald-600 hover:underline" @click="approve(exp)">
                      <Check class="h-3.5 w-3.5" />
                      Approve
                    </button>
                    <button v-if="exp.status === 'pending_approval'" class="inline-flex items-center gap-1 text-red-600 hover:underline" @click="reject(exp)">
                      <X class="h-3.5 w-3.5" />
                      Reject
                    </button>
                    <button v-if="exp.status === 'published'" class="inline-flex items-center gap-1 text-amber-600 hover:underline" @click="setStatus(exp, 'paused')">
                      <Pause class="h-3.5 w-3.5" />
                      Pause
                    </button>
                    <button v-if="exp.status === 'paused'" class="inline-flex items-center gap-1 text-emerald-600 hover:underline" @click="setStatus(exp, 'published')">
                      <Play class="h-3.5 w-3.5" />
                      Unpause
                    </button>
                    <button v-if="exp.status !== 'archived'" class="inline-flex items-center gap-1 text-gray-600 hover:underline" @click="archive(exp)">
                      <Archive class="h-3.5 w-3.5" />
                      Archive
                    </button>
                    <button v-if="exp.status === 'draft'" class="inline-flex items-center gap-1 text-red-600 hover:underline" @click="remove(exp)">
                      <Trash2 class="h-3.5 w-3.5" />
                      Delete
                    </button>
                  </div>
                </td>
              </tr>
              <tr v-if="!experiences.length">
                <td colspan="10" class="py-6 text-center text-gray-400">No experiences found</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'
import {
  AlertTriangle,
  Archive,
  Calendar,
  Check,
  CircleDot,
  Eye,
  Flame,
  Pause,
  Pencil,
  Play,
  Plus,
  RotateCcw,
  Search,
  Star,
  StarOff,
  Trash2,
  X
} from 'lucide-vue-next'

export default {
  name: 'ExperienceManagement',
  components: {
    AdminLayout,
    AlertTriangle,
    Archive,
    Calendar,
    Check,
    CircleDot,
    Eye,
    Flame,
    Pause,
    Pencil,
    Play,
    Plus,
    RotateCcw,
    Search,
    Star,
    StarOff,
    Trash2,
    X
  },
  data() {
    return {
      loading: true,
      error: null,
      experiences: [],
      filterOptions: { vendors: [], locations: [], vibes: [] },
      filters: {
        q: '',
        status: '',
        type_id: '',
        vendor_id: '',
        location: '',
        vibe_id: '',
        low_rating: false,
        created_from: '',
        created_to: ''
      },
      fetchTimer: null
    }
  },
  mounted() {
    this.fetchExperiences()
  },
  methods: {
    debouncedFetch() {
      if (this.fetchTimer) clearTimeout(this.fetchTimer)
      this.fetchTimer = setTimeout(() => this.fetchExperiences(), 400)
    },
    async fetchExperiences() {
      this.loading = true
      this.error = null
      try {
        const params = new URLSearchParams()
        Object.entries(this.filters).forEach(([key, value]) => {
          if (value === '' || value === null || value === false) return
          params.append(key, value)
        })
        const res = await fetch(`/api/admin/experiences?${params.toString()}`, {
          headers: { Accept: 'application/json' },
          credentials: 'same-origin'
        })
        if (!res.ok) throw new Error('Failed to load experiences')
        const data = await res.json()
        this.experiences = data.experiences || []
        this.filterOptions = data.filters || { vendors: [], locations: [], vibes: [] }
      } catch (err) {
        this.error = err?.message || 'Failed to load experiences'
      } finally {
        this.loading = false
      }
    },
    resetFilters() {
      this.filters = {
        q: '',
        status: '',
        type_id: '',
        vendor_id: '',
        location: '',
        vibe_id: '',
        low_rating: false,
        created_from: '',
        created_to: ''
      }
      this.fetchExperiences()
    },
    statusLabel(status) {
      const map = {
        pending_approval: 'Pending',
        published: 'Published',
        paused: 'Paused',
        draft: 'Draft',
        rejected: 'Rejected',
        archived: 'Archived'
      }
      return map[status] || status
    },
    statusBadge(status) {
      const map = {
        pending_approval: 'bg-amber-100 text-amber-700',
        published: 'bg-emerald-100 text-emerald-700',
        paused: 'bg-red-100 text-red-700',
        draft: 'bg-gray-100 text-gray-600',
        rejected: 'bg-red-100 text-red-700',
        archived: 'bg-gray-200 text-gray-600'
      }
      return map[status] || 'bg-gray-100 text-gray-600'
    },
    formatCurrency(value, currency) {
      const num = Number(value || 0)
      try {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: currency || 'RWF', maximumFractionDigits: 0 }).format(num)
      } catch (_) {
        return `${currency || 'RWF'} ${num.toLocaleString()}`
      }
    },
    async setStatus(exp, status) {
      try {
        await fetch(`/api/admin/experiences/${exp.id}/status`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify({ status })
        })
        exp.status = status
      } catch (err) {
        window.AppToast?.('Failed to update status', 'error')
      }
    },
    async approve(exp) {
      try {
        await fetch(`/api/admin/experiences/${exp.id}/approve`, { method: 'POST', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        exp.status = 'published'
      } catch (err) {
        window.AppToast?.('Failed to approve', 'error')
      }
    },
    async reject(exp) {
      const reason = window.prompt('Reason for rejection (optional):', '')
      try {
        await fetch(`/api/admin/experiences/${exp.id}/reject`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify({ reason })
        })
        exp.status = 'rejected'
      } catch (err) {
        window.AppToast?.('Failed to reject', 'error')
      }
    },
    async toggleFeature(exp) {
      try {
        await fetch(`/api/admin/experiences/${exp.id}/feature`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify({ is_featured: !exp.is_featured })
        })
        exp.is_featured = !exp.is_featured
      } catch (err) {
        window.AppToast?.('Failed to update feature flag', 'error')
      }
    }
    ,
    async archive(exp) {
      if (!window.confirm('Archive this experience?')) return
      try {
        await fetch(`/api/admin/experiences/${exp.id}/archive`, { method: 'POST', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        exp.status = 'archived'
      } catch (err) {
        window.AppToast?.('Failed to archive', 'error')
      }
    },
    async remove(exp) {
      if (!window.confirm('Delete this draft experience? This cannot be undone.')) return
      try {
        await fetch(`/api/admin/experiences/${exp.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        this.experiences = this.experiences.filter(e => e.id !== exp.id)
      } catch (err) {
        window.AppToast?.('Failed to delete', 'error')
      }
    }
  }
}
</script>
