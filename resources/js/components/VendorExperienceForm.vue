<template>
  <VendorLayout :pageTitle="pageTitle" pageDescription="Create or edit an experience listing">
    <div class="max-w-4xl space-y-6">
      <div v-if="loading" class="text-sm text-gray-500">Loading...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm space-y-6">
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
              <a href="/vendor/experience/vibes" class="text-[11px] text-admin-forest hover:underline">Manage</a>
            </div>
            <select v-model="form.vibe_ids" multiple class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option v-for="v in meta.categories.vibes" :key="v.id" :value="v.id">{{ v.name }}</option>
            </select>
            <div v-if="!meta.categories.vibes.length" class="mt-1 text-[11px] text-gray-400">No vibes found.</div>
          </div>
          <div>
            <div class="flex items-center justify-between">
              <label class="text-xs text-gray-500">Occasions (optional)</label>
              <a href="/vendor/experience/categories" class="text-[11px] text-admin-forest hover:underline">Manage</a>
            </div>
            <select v-model="form.occasion_codes" multiple class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option v-for="o in meta.categories.occasions" :key="o.code" :value="o.code">{{ o.label }}</option>
            </select>
            <div v-if="!meta.categories.occasions.length" class="mt-1 text-[11px] text-gray-400">No occasions found.</div>
          </div>
          <div>
            <div class="flex items-center justify-between">
              <label class="text-xs text-gray-500">Curated Days (optional)</label>
              <a href="/vendor/experience/categories" class="text-[11px] text-admin-forest hover:underline">Manage</a>
            </div>
            <select v-model="form.curated_day_codes" multiple class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option v-for="c in meta.categories.curated_days" :key="c.code" :value="c.code">{{ c.label }}</option>
            </select>
            <div v-if="!meta.categories.curated_days.length" class="mt-1 text-[11px] text-gray-400">No curated days found.</div>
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
          <a href="/vendor/experiences" class="text-xs text-gray-500 hover:underline">Cancel</a>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorExperienceForm',
  components: { VendorLayout },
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
      meta: { categories: { vibes: [], occasions: [], curated_days: [] }, policies: [], types: [] },
      form: {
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
        booking_mode: 'slot',
        can_have_cashback: false,
        cashback_percentage: '',
        can_have_miles: false,
        vibe_ids: [],
        occasion_codes: [],
        curated_day_codes: [],
        policy_id: '',
      },
      galleryInput: '',
      bookingModeLocked: false,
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
    this.fetchMeta()
    if (this.isEdit) {
      this.fetchExperience()
    } else {
      this.loading = false
    }
  },
  methods: {
    async fetchMeta() {
      try {
        const [typesRes, vibesRes, categoriesRes, policiesRes] = await Promise.all([
          fetch('/api/experience/types', { headers: { Accept: 'application/json' } }),
          fetch('/api/experience/vibes', { headers: { Accept: 'application/json' } }),
          fetch('/api/experience/categories', { headers: { Accept: 'application/json' } }),
          fetch('/api/vendor/experience/policies', { headers: { Accept: 'application/json' }, credentials: 'same-origin' }),
        ])
        const typesData = await typesRes.json()
        const vibesData = await vibesRes.json()
        const categoriesData = await categoriesRes.json()
        const policiesData = await policiesRes.json()

        this.meta.types = typesData.types || []
        this.meta.categories.vibes = vibesData.vibes || []
        this.meta.categories.occasions = categoriesData.occasions || []
        this.meta.categories.curated_days = categoriesData.curated_days || []
        this.meta.policies = policiesData.policies || []
      } catch (e) {
        // ignore
      }
    },
    async fetchExperience() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch(`/api/vendor/experiences/${this.experienceId}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Experience not found')
        const data = await res.json()
        const exp = data.experience
        this.form = {
          type_id: exp.type_id || '',
          title: exp.title || '',
          description: exp.description || '',
          base_price: exp.base_price || '',
          currency: exp.currency || 'RWF',
          location_name: exp.location_name || '',
          address: exp.address || '',
          lat: exp.lat || '',
          lng: exp.lng || '',
          cover_media_url: exp.cover_media_url || '',
          booking_mode: exp.booking_mode || 'slot',
          can_have_cashback: !!exp.can_have_cashback,
          cashback_percentage: exp.cashback_percentage || '',
          can_have_miles: !!exp.can_have_miles,
          vibe_ids: (data.vibes || []).map((v) => v.id),
          occasion_codes: (data.tags || []).filter((t) => t.type === 'occasion').map((t) => t.code),
          curated_day_codes: (data.tags || []).filter((t) => t.type === 'curated_day').map((t) => t.code),
          policy_id: exp.policy_id || '',
        }
        this.bookingModeLocked = !!exp.booking_mode_locked
        try {
          const gallery = exp.gallery_media_json ? JSON.parse(exp.gallery_media_json) : []
          this.galleryInput = Array.isArray(gallery) ? gallery.join('\n') : ''
        } catch (e) {
          this.galleryInput = ''
        }
      } catch (e) {
        this.error = e?.message || 'Failed to load experience'
      } finally {
        this.loading = false
      }
    },
    async save() {
      const payload = {
        ...this.form,
        gallery_media_json: this.galleryInput
          .split('\n')
          .map((u) => u.trim())
          .filter(Boolean),
        policy_id: this.form.policy_id || null,
      }
      const url = this.isEdit ? `/api/vendor/experiences/${this.experienceId}` : '/api/vendor/experiences'
      const method = this.isEdit ? 'PUT' : 'POST'

      const res = await fetch(url, {
        method,
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json'
        },
        credentials: 'same-origin',
        body: JSON.stringify(payload)
      })

      if (res.ok) {
        window.location.href = '/vendor/experiences'
        return
      }

      let err = 'Failed to save experience'
      try {
        const data = await res.json()
        err = data.message || err
      } catch (e) {}
      this.error = err
    }
  }
}
</script>
