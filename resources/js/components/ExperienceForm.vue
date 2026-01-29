<template>
  <AdminLayout :pageTitle="pageTitle" pageDescription="Create or edit an experience listing" activePage="Experiences">
    <div class="max-w-4xl space-y-6">
      <div v-if="loading" class="text-sm text-gray-500">Loading...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-xs text-gray-500">Vendor</label>
            <select v-model="form.vendor_id" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">Select vendor</option>
              <option v-for="v in meta.vendors" :key="v.id" :value="v.id">{{ v.business_name }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Status</label>
            <select v-model="form.status" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="draft">Draft</option>
              <option value="pending_approval">Pending Approval</option>
              <option value="published">Published</option>
              <option value="paused">Paused</option>
            </select>
          </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-xs text-gray-500">Booking Mode</label>
            <select v-model="form.booking_mode" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" :disabled="bookingModeLocked">
              <option value="slot">Slot-based (default)</option>
              <option value="table">Table-based</option>
            </select>
            <div v-if="bookingModeLocked" class="mt-1 text-[11px] text-gray-400">Booking mode locked because paid bookings exist.</div>
          </div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
          <div class="text-xs font-semibold text-gray-600 uppercase tracking-wide">Rewards &amp; Cashback</div>
          <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-4">
            <label class="flex items-center gap-2 text-sm text-gray-700">
              <input v-model="form.can_have_cashback" type="checkbox" class="rounded border-gray-300 text-admin-forest focus:ring-admin-forest/40" />
              Enable cashback
            </label>
            <div>
              <label class="text-xs text-gray-500">Cashback %</label>
              <input v-model="form.cashback_percentage" type="number" step="0.01" min="0" max="100" :disabled="!form.can_have_cashback" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm disabled:bg-gray-100" />
            </div>
            <label class="flex items-center gap-2 text-sm text-gray-700">
              <input v-model="form.can_have_miles" type="checkbox" class="rounded border-gray-300 text-admin-forest focus:ring-admin-forest/40" />
              Enable miles
            </label>
          </div>
          <div class="mt-2 text-[11px] text-gray-400">
            If both cashback and miles are enabled, customers earn both on payment.
          </div>
        </div>

        <div>
          <label class="text-xs text-gray-500">Title</label>
          <input v-model="form.title" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
        </div>

        <div>
          <label class="text-xs text-gray-500">Description</label>
          <textarea v-model="form.description" rows="4" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm"></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="text-xs text-gray-500">Base Price</label>
            <input v-model="form.base_price" type="number" step="0.01" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Currency</label>
            <input v-model="form.currency" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Location Name</label>
            <input v-model="form.location_name" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
        </div>

        <div>
          <label class="text-xs text-gray-500">Address</label>
          <input v-model="form.address" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-xs text-gray-500">Latitude</label>
            <input v-model="form.lat" type="number" step="0.000001" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Longitude</label>
            <input v-model="form.lng" type="number" step="0.000001" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-xs text-gray-500">Cover Image URL</label>
            <input v-model="form.cover_media_url" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Gallery (one URL per line)</label>
            <textarea v-model="galleryInput" rows="3" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm"></textarea>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="text-xs text-gray-500">Experience Type (required)</label>
            <select v-model="form.type_id" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">Select type</option>
              <option v-for="t in meta.types" :key="t.id" :value="t.id">{{ t.name }}</option>
            </select>
          </div>
          <div>
            <div class="flex items-center justify-between">
              <label class="text-xs text-gray-500">Vibes (optional)</label>
              <a href="/admin/experience/vibes" class="text-[11px] text-admin-forest hover:underline">Manage</a>
            </div>
            <select v-model="form.vibe_ids" multiple class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option v-for="v in meta.categories.vibes" :key="v.id" :value="v.id">{{ v.name }}</option>
            </select>
            <div v-if="!meta.categories.vibes.length" class="mt-1 text-[11px] text-gray-400">No vibes found. Add them in Experience → Vibes.</div>
          </div>
          <div>
            <div class="flex items-center justify-between">
              <label class="text-xs text-gray-500">Occasions (optional)</label>
              <a href="/admin/experience/categories-tags" class="text-[11px] text-admin-forest hover:underline">Manage</a>
            </div>
            <select v-model="form.occasion_codes" multiple class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option v-for="o in meta.categories.occasions" :key="o.code" :value="o.code">{{ o.label }}</option>
            </select>
            <div v-if="!meta.categories.occasions.length" class="mt-1 text-[11px] text-gray-400">No occasions found. Add them in Experience → Categories &amp; Tags.</div>
          </div>
          <div>
            <div class="flex items-center justify-between">
              <label class="text-xs text-gray-500">Curated Days (optional)</label>
              <a href="/admin/experience/categories-tags" class="text-[11px] text-admin-forest hover:underline">Manage</a>
            </div>
            <select v-model="form.curated_day_codes" multiple class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option v-for="c in meta.categories.curated_days" :key="c.code" :value="c.code">{{ c.label }}</option>
            </select>
            <div v-if="!meta.categories.curated_days.length" class="mt-1 text-[11px] text-gray-400">No curated days found. Add them in Experience → Categories &amp; Tags.</div>
          </div>
        </div>

        <div>
          <label class="text-xs text-gray-500">Policy</label>
          <select v-model="form.policy_id" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
            <option value="">No policy</option>
            <option v-for="p in meta.policies" :key="p.id" :value="p.id">{{ p.name }}</option>
          </select>
        </div>

        <div class="flex items-center gap-3">
          <button @click="save" class="rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green">
            {{ isEdit ? 'Save Changes' : 'Create Experience' }}
          </button>
          <a href="/admin/experience/experiences" class="text-xs text-gray-500 hover:underline">Cancel</a>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ExperienceForm',
  components: { AdminLayout },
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
      meta: { vendors: [], categories: { vibes: [], occasions: [], curated_days: [] }, policies: [] },
      form: {
        vendor_id: '',
        type_id: '',
        title: '',
        description: '',
        base_price: '',
        currency: 'RWF',
        location_name: '',
        address: '',
        lat: '',
        lng: '',
        cover_media_url: '',
        status: 'draft',
        booking_mode: 'slot',
        can_have_cashback: false,
        cashback_percentage: '',
        can_have_miles: false,
        vibe_ids: [],
        occasion_codes: [],
        curated_day_codes: [],
        policy_id: ''
      },
      galleryInput: '',
      bookingModeLocked: false
    }
  },
  computed: {
    isEdit() {
      return !!this.experienceId
    },
    pageTitle() {
      return this.isEdit ? 'Edit Experience' : 'Create Experience'
    }
  },
  mounted() {
    this.loadMeta()
  },
  methods: {
    async loadMeta() {
      try {
        const res = await fetch('/api/admin/experiences/meta', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        this.meta = await res.json()
        if (this.isEdit) {
          await this.loadExperience()
        }
      } catch (err) {
        this.error = 'Failed to load form data'
      } finally {
        this.loading = false
      }
    },
    async loadExperience() {
      const res = await fetch(`/api/admin/experiences/${this.experienceId}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      if (!res.ok) throw new Error('Failed to load experience')
      const data = await res.json()
      const exp = data.experience
      this.form.vendor_id = exp.vendor_id
      this.form.type_id = exp.type_id
      this.form.title = exp.title
      this.form.description = exp.description
      this.form.base_price = exp.base_price
      this.form.currency = exp.currency
      this.form.location_name = exp.location_name
      this.form.address = exp.address
      this.form.lat = exp.lat
      this.form.lng = exp.lng
      this.form.cover_media_url = exp.cover_media_url
      this.form.status = exp.status
      this.form.booking_mode = exp.booking_mode || 'slot'
      this.form.can_have_cashback = !!exp.can_have_cashback
      this.form.cashback_percentage = exp.cashback_percentage ?? ''
      this.form.can_have_miles = !!exp.can_have_miles
      this.form.policy_id = data.policy?.id || ''
      this.bookingModeLocked = !!data.booking_mode_locked

      const gallery = exp.gallery_media_json || []
      this.galleryInput = Array.isArray(gallery) ? gallery.join('\n') : ''

      this.form.vibe_ids = (data.vibes || []).map(v => v.id)
      this.form.occasion_codes = data.tags.filter(t => t.type === 'occasion').map(t => t.code)
      this.form.curated_day_codes = data.tags.filter(t => t.type === 'curated_day').map(t => t.code)
    },
    async save() {
      try {
      const payload = {
        ...this.form,
        gallery_media_json: this.galleryInput
          .split('\n')
          .map(l => l.trim())
          .filter(Boolean)
      }
        const url = this.isEdit ? `/api/admin/experiences/${this.experienceId}` : '/api/admin/experiences'
        const method = this.isEdit ? 'PUT' : 'POST'
        const res = await fetch(url, {
          method,
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify(payload)
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err?.message || 'Failed to save experience')
        }
        window.location.href = '/admin/experience/experiences'
      } catch (err) {
        window.AppToast?.(err?.message || 'Failed to save', 'error')
      }
    }
  }
}
</script>
