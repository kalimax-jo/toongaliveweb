<template>
  <AdminLayout pageTitle="Experience Detail" pageDescription="Manage experience data" activePage="Experiences">
    <div class="space-y-6">
      <div v-if="loading" class="text-sm text-gray-500">Loading...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else>
        <div class="flex flex-wrap items-center gap-3">
          <h2 class="text-lg font-semibold text-gray-900">{{ experience.title }}</h2>
          <span class="text-xs px-2 py-1 rounded-full" :class="statusBadge(experience.status)">{{ statusLabel(experience.status) }}</span>
          <button class="inline-flex items-center gap-1 text-xs text-admin-forest hover:underline" @click="toggleFeature">
            <Star v-if="!experience.is_featured" class="h-3.5 w-3.5" />
            <StarOff v-else class="h-3.5 w-3.5" />
            {{ experience.is_featured ? 'Unfeature' : 'Feature' }}
          </button>
          <button v-if="experience.status === 'published'" class="inline-flex items-center gap-1 text-xs text-amber-600 hover:underline" @click="setStatus('paused')">
            <Pause class="h-3.5 w-3.5" />
            Pause
          </button>
          <button v-if="experience.status === 'paused'" class="inline-flex items-center gap-1 text-xs text-emerald-600 hover:underline" @click="setStatus('published')">
            <Play class="h-3.5 w-3.5" />
            Publish
          </button>
          <a :href="`/admin/experience/experiences/${experience.id}/edit`" class="inline-flex items-center gap-1 text-xs text-admin-forest hover:underline">
            <Pencil class="h-3.5 w-3.5" />
            Edit
          </a>
        </div>

        <div class="mt-4 flex gap-2 text-xs">
          <button v-for="tab in tabs" :key="tab" @click="activeTab = tab" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full border" :class="activeTab === tab ? 'border-admin-forest text-admin-forest' : 'border-gray-200 text-gray-500'">
            <component v-if="tabIcon(tab)" :is="tabIcon(tab)" class="h-3.5 w-3.5" />
            {{ tab }}
          </button>
        </div>

        <div class="mt-6 bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
          <div v-if="activeTab === 'General'" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <div class="text-xs text-gray-500">Vendor</div>
              <div class="text-sm text-gray-800">{{ vendor?.business_name || '—' }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Type</div>
              <div class="text-sm text-gray-800">{{ typeName || '—' }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Booking Mode</div>
              <div class="text-sm text-gray-800">{{ experience.booking_mode || 'slot' }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Location</div>
              <div class="text-sm text-gray-800">{{ experience.location_name }}</div>
            </div>
              <div>
                <div class="text-xs text-gray-500">Address</div>
                <div class="text-sm text-gray-800">{{ experience.address }}</div>
              </div>
              <div>
                <div class="text-xs text-gray-500">Base Price</div>
                <div class="text-sm text-gray-800">{{ formatCurrency(experience.base_price, experience.currency) }}</div>
              </div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Description</div>
              <div class="text-sm text-gray-800 whitespace-pre-line">{{ experience.description }}</div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Tags</div>
              <div class="flex flex-wrap gap-2 mt-1">
                <span v-for="tag in tags" :key="`${tag.type}-${tag.code}`" class="text-[11px] bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                  {{ tag.label }}
                </span>
              </div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Vibes</div>
              <div class="flex flex-wrap gap-2 mt-1">
                <span v-for="v in vibes" :key="v.id" class="text-[11px] bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                  {{ v.name }}
                </span>
              </div>
            </div>
            <div>
              <div class="text-xs text-gray-500">Policy</div>
              <div class="text-sm text-gray-800">{{ policy?.name || 'None' }}</div>
            </div>
          </div>

          <div v-else-if="activeTab === 'Slots'" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
              <input v-model="slotForm.start_at" type="datetime-local" class="rounded border border-gray-200 px-2 py-1 text-xs" />
              <input v-model="slotForm.end_at" type="datetime-local" class="rounded border border-gray-200 px-2 py-1 text-xs" />
              <input v-model="slotForm.capacity_total" type="number" class="rounded border border-gray-200 px-2 py-1 text-xs" placeholder="Capacity" />
              <button class="inline-flex items-center gap-1 rounded bg-admin-forest text-white text-xs px-3 py-1.5" @click="addSlot">
                <Plus class="h-3.5 w-3.5" />
                Add Slot
              </button>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full text-xs">
                <thead class="text-gray-500 border-b">
                  <tr>
                    <th class="py-2 pr-3 text-left">Date</th>
                    <th class="py-2 pr-3 text-right">Capacity</th>
                    <th class="py-2 pr-3 text-right">Booked</th>
                    <th class="py-2 pr-3 text-right">Remaining</th>
                    <th class="py-2 pr-3">Status</th>
                    <th class="py-2 text-right">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="slot in slots" :key="slot.id" class="border-b">
                    <td class="py-2 pr-3">{{ formatDateTime(slot.start_at) }}</td>
                    <td class="py-2 pr-3 text-right">{{ slot.capacity_total }}</td>
                    <td class="py-2 pr-3 text-right">{{ slot.capacity_booked }}</td>
                    <td class="py-2 pr-3 text-right">{{ slot.capacity_total - slot.capacity_booked }}</td>
                    <td class="py-2 pr-3">
                      <select v-model="slot.status" class="text-xs border border-gray-200 rounded px-2 py-1">
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                      </select>
                    </td>
                    <td class="py-2 text-right">
                      <button class="inline-flex items-center gap-1 text-admin-forest hover:underline mr-2" @click="saveSlot(slot)">
                        <Save class="h-3.5 w-3.5" />
                        Save
                      </button>
                      <button class="inline-flex items-center gap-1 text-red-600 hover:underline" @click="deleteSlot(slot)">
                        <Trash2 class="h-3.5 w-3.5" />
                        Delete
                      </button>
                    </td>
                  </tr>
                  <tr v-if="!slots.length"><td colspan="6" class="py-3 text-center text-gray-400">No slots</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <div v-else-if="activeTab === 'Add-ons'" class="space-y-4">
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-3">
              <div class="text-xs text-gray-500">Add from existing add-ons</div>
              <div class="mt-2 relative">
                <Search class="absolute left-2 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400" />
                <input
                  v-model="addonSearch"
                  @input="debouncedFetchAddonLibrary"
                  type="text"
                  placeholder="Search add-ons by name"
                  class="w-full rounded border border-gray-200 bg-white pl-7 pr-2 py-1.5 text-xs"
                />
              </div>
              <div v-if="addonLibraryLoading" class="mt-2 text-[11px] text-gray-400">Loading suggestions...</div>
              <div v-else class="mt-2 flex flex-wrap gap-2">
                <button
                  v-for="item in filteredAddonLibrary"
                  :key="`${item.name}-${item.price}-${item.max_qty ?? 'x'}`"
                  type="button"
                  class="inline-flex items-center gap-1 rounded-full border border-gray-200 bg-white px-2 py-1 text-[11px] text-gray-700 hover:border-admin-forest hover:text-admin-forest"
                  @click="applyAddonTemplate(item)"
                >
                  <Package class="h-3 w-3" />
                  {{ item.name }} · {{ formatCurrency(item.price, experience.currency) }}
                </button>
                <span v-if="!filteredAddonLibrary.length && addonSearch" class="text-[11px] text-gray-400">No matches.</span>
              </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
              <input v-model="addonForm.name" type="text" class="rounded border border-gray-200 px-2 py-1 text-xs" placeholder="Name" />
              <input v-model="addonForm.price" type="number" class="rounded border border-gray-200 px-2 py-1 text-xs" placeholder="Price" />
              <input v-model="addonForm.max_qty" type="number" class="rounded border border-gray-200 px-2 py-1 text-xs" placeholder="Max qty" />
              <button class="inline-flex items-center gap-1 rounded bg-admin-forest text-white text-xs px-3 py-1.5" @click="addAddon">
                <Plus class="h-3.5 w-3.5" />
                Add Add-on
              </button>
            </div>
            <div class="overflow-x-auto">
              <table class="min-w-full text-xs">
                <thead class="text-gray-500 border-b">
                  <tr>
                    <th class="py-2 pr-3 text-left">Name</th>
                    <th class="py-2 pr-3 text-right">Price</th>
                    <th class="py-2 pr-3 text-right">Max Qty</th>
                    <th class="py-2 pr-3">Active</th>
                    <th class="py-2 text-right">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="addon in addons" :key="addon.id" class="border-b">
                    <td class="py-2 pr-3">{{ addon.name }}</td>
                    <td class="py-2 pr-3 text-right">{{ formatCurrency(addon.price, experience.currency) }}</td>
                    <td class="py-2 pr-3 text-right">{{ addon.max_qty || '—' }}</td>
                    <td class="py-2 pr-3">
                      <input type="checkbox" v-model="addon.active" />
                    </td>
                    <td class="py-2 text-right">
                      <button class="inline-flex items-center gap-1 text-admin-forest hover:underline mr-2" @click="saveAddon(addon)">
                        <Save class="h-3.5 w-3.5" />
                        Save
                      </button>
                      <button class="inline-flex items-center gap-1 text-red-600 hover:underline" @click="deleteAddon(addon)">
                        <Trash2 class="h-3.5 w-3.5" />
                        Delete
                      </button>
                    </td>
                  </tr>
                  <tr v-if="!addons.length"><td colspan="5" class="py-3 text-center text-gray-400">No add-ons</td></tr>
                </tbody>
              </table>
            </div>
          </div>

          <div v-else-if="activeTab === 'Policy'" class="space-y-4">
            <select v-model="policyId" class="rounded border border-gray-200 px-3 py-2 text-sm">
              <option value="">No policy</option>
              <option v-for="p in policies" :key="p.id" :value="p.id">{{ p.name }}</option>
            </select>
            <button class="inline-flex items-center gap-1 rounded bg-admin-forest text-white text-xs px-3 py-2" @click="savePolicy">
              <Save class="h-3.5 w-3.5" />
              Save Policy
            </button>
          </div>

          <div v-else-if="activeTab === 'Performance'" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border border-gray-200 rounded-lg p-4">
              <div class="text-xs text-gray-500">Total Revenue</div>
              <div class="text-xl font-semibold">{{ formatCurrency(performance.revenue_total, experience.currency) }}</div>
            </div>
            <div class="border border-gray-200 rounded-lg p-4">
              <div class="text-xs text-gray-500">Paid Bookings</div>
              <div class="text-xl font-semibold">{{ performance.paid_bookings_total }}</div>
            </div>
            <div class="border border-gray-200 rounded-lg p-4">
              <div class="text-xs text-gray-500">7-day bookings</div>
              <div class="text-xl font-semibold">{{ performance.bookings_7d }}</div>
            </div>
            <div class="border border-gray-200 rounded-lg p-4">
              <div class="text-xs text-gray-500">Avg Rating</div>
              <div class="text-xl font-semibold">{{ performance.avg_rating ? performance.avg_rating.toFixed(2) : '—' }}</div>
            </div>
            <div class="border border-gray-200 rounded-lg p-4">
              <div class="text-xs text-gray-500">Cancellation Rate</div>
              <div class="text-xl font-semibold">{{ performance.cancellation_rate }}%</div>
            </div>
          </div>

          <div v-else-if="activeTab === 'Recent Bookings'" class="overflow-x-auto">
            <table class="min-w-full text-xs">
              <thead class="text-gray-500 border-b">
                <tr>
                  <th class="py-2 pr-3 text-left">Booking Ref</th>
                  <th class="py-2 pr-3">User</th>
                  <th class="py-2 pr-3">Status</th>
                  <th class="py-2 pr-3 text-right">Total</th>
                  <th class="py-2 pr-3 text-right">Created</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="b in recentBookings" :key="b.id" class="border-b">
                  <td class="py-2 pr-3">{{ b.booking_ref }}</td>
                  <td class="py-2 pr-3">{{ b.user_name || '—' }}</td>
                  <td class="py-2 pr-3">{{ b.status }}</td>
                  <td class="py-2 pr-3 text-right">{{ formatCurrency(b.total, experience.currency) }}</td>
                  <td class="py-2 pr-3 text-right">{{ formatDateTime(b.created_at) }}</td>
                </tr>
                <tr v-if="!recentBookings.length"><td colspan="5" class="py-3 text-center text-gray-400">No bookings</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'
import {
  Activity,
  BarChart3,
  ClipboardList,
  MapPin,
  Package,
  Pause,
  Pencil,
  Search,
  Plus,
  Save,
  Star,
  StarOff,
  TicketCheck,
  Trash2,
  Play
} from 'lucide-vue-next'

export default {
  name: 'ExperienceDetail',
  components: {
    AdminLayout,
    Activity,
    BarChart3,
    ClipboardList,
    MapPin,
    Package,
    Pause,
    Pencil,
    Search,
    Plus,
    Save,
    Star,
    StarOff,
    TicketCheck,
    Trash2,
    Play
  },
  props: {
    experienceId: {
      type: [String, Number],
      default: ''
    }
  },
  data() {
    return {
      loading: true,
      error: null,
      experience: {},
      vendor: null,
      tags: [],
      policy: null,
      slots: [],
      addons: [],
      performance: {},
      recentBookings: [],
      policies: [],
      typeName: '',
      vibes: [],
      policyId: '',
      activeTab: 'General',
      tabs: ['General', 'Slots', 'Add-ons', 'Policy', 'Performance', 'Recent Bookings'],
      slotForm: { start_at: '', end_at: '', capacity_total: 10 },
      addonForm: { name: '', price: '', max_qty: '' },
      addonLibrary: [],
      addonSearch: '',
      addonLibraryLoading: false,
      addonLibraryTimer: null
    }
  },
  computed: {
    filteredAddonLibrary() {
      if (!this.addonSearch) return this.addonLibrary.slice(0, 8)
      const q = this.addonSearch.toLowerCase()
      return this.addonLibrary.filter(item => (item.name || '').toLowerCase().includes(q)).slice(0, 12)
    }
  },
  watch: {
    activeTab(value) {
      if (value === 'Add-ons') {
        this.fetchAddonLibrary()
      }
    }
  },
  mounted() {
    this.load()
  },
  methods: {
    async load() {
      this.loading = true
      try {
        const meta = await fetch('/api/admin/experiences/meta', { headers: { Accept: 'application/json' }, credentials: 'same-origin' }).then(r => r.json())
        this.policies = meta.policies || []
        const res = await fetch(`/api/admin/experiences/${this.experienceId}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load experience')
        const data = await res.json()
        this.experience = data.experience
      this.vendor = data.vendor
      this.tags = data.tags || []
      this.policy = data.policy
      this.vibes = data.vibes || []
        this.typeName = data.type?.name || ''
        this.policyId = data.policy?.id || ''
        this.slots = data.slots || []
        this.addons = data.addons || []
        this.performance = data.performance || {}
        this.recentBookings = data.recent_bookings || []
      } catch (err) {
        this.error = err?.message || 'Failed to load experience'
      } finally {
        this.loading = false
      }
    },
    statusLabel(status) {
      const map = { pending_approval: 'Pending', published: 'Published', paused: 'Paused', draft: 'Draft', rejected: 'Rejected', archived: 'Archived' }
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
    formatDateTime(value) {
      if (!value) return ''
      return new Date(value).toLocaleString()
    },
    tabIcon(tab) {
      const map = {
        General: MapPin,
        Slots: TicketCheck,
        'Add-ons': ClipboardList,
        Policy: ClipboardList,
        Performance: BarChart3,
        'Recent Bookings': Activity
      }
      return map[tab] || null
    },
    async setStatus(status) {
      await fetch(`/api/admin/experiences/${this.experienceId}/status`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ status })
      })
      this.experience.status = status
    },
    async toggleFeature() {
      await fetch(`/api/admin/experiences/${this.experienceId}/feature`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ is_featured: !this.experience.is_featured })
      })
      this.experience.is_featured = !this.experience.is_featured
    },
    async addSlot() {
      if (!this.slotForm.start_at || !this.slotForm.end_at) return
      const res = await fetch(`/api/admin/experiences/${this.experienceId}/slots`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ ...this.slotForm, status: 'open' })
      })
      const data = await res.json()
      this.slots.push({ id: data.id, experience_id: this.experienceId, capacity_booked: 0, price_override: null, status: 'open', ...this.slotForm })
      this.slotForm = { start_at: '', end_at: '', capacity_total: 10 }
    },
    async saveSlot(slot) {
      await fetch(`/api/admin/experience-slots/${slot.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(slot)
      })
    },
    async deleteSlot(slot) {
      if (!window.confirm('Delete this slot?')) return
      await fetch(`/api/admin/experience-slots/${slot.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.slots = this.slots.filter(s => s.id !== slot.id)
    },
    async addAddon() {
      if (!this.addonForm.name || this.addonForm.price === '' || this.addonForm.price === null) return
      const payload = {
        ...this.addonForm,
        price: Number(this.addonForm.price),
        max_qty: this.addonForm.max_qty === '' ? null : Number(this.addonForm.max_qty),
        active: true
      }
      const res = await fetch(`/api/admin/experiences/${this.experienceId}/addons`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })
      if (!res.ok) {
        const err = await res.json().catch(() => ({}))
        window.AppToast?.(err?.error || err?.message || 'Failed to add add-on', 'error')
        return
      }
      const data = await res.json()
      this.addons.push({ id: data.id, experience_id: this.experienceId, active: true, ...this.addonForm })
      this.addonForm = { name: '', price: '', max_qty: '' }
    },
    applyAddonTemplate(item) {
      this.addonForm = {
        name: item.name || '',
        price: item.price ?? '',
        max_qty: item.max_qty ?? ''
      }
    },
    debouncedFetchAddonLibrary() {
      if (this.addonLibraryTimer) clearTimeout(this.addonLibraryTimer)
      this.addonLibraryTimer = setTimeout(() => this.fetchAddonLibrary(), 250)
    },
    async fetchAddonLibrary() {
      this.addonLibraryLoading = true
      try {
        const params = new URLSearchParams()
        if (this.addonSearch) params.append('q', this.addonSearch)
        const res = await fetch(`/api/admin/experience-addons/library?${params.toString()}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        const data = await res.json()
        this.addonLibrary = data.addons || []
      } catch (_) {
        this.addonLibrary = []
      } finally {
        this.addonLibraryLoading = false
      }
    },
    async saveAddon(addon) {
      await fetch(`/api/admin/experience-addons/${addon.id}`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify(addon)
      })
    },
    async deleteAddon(addon) {
      if (!window.confirm('Delete this add-on?')) return
      await fetch(`/api/admin/experience-addons/${addon.id}`, { method: 'DELETE', headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      this.addons = this.addons.filter(a => a.id !== addon.id)
    },
    async savePolicy() {
      await fetch(`/api/admin/experiences/${this.experienceId}/policy`, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({ policy_id: this.policyId || null })
      })
      this.policy = this.policies.find(p => p.id === this.policyId) || null
    }
  }
}
</script>
