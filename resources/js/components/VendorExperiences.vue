<template>
  <VendorLayout pageTitle="Experiences" pageDescription="Create and manage your experiences">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
        <div class="flex items-center justify-between">
          <div>
            <div class="text-sm font-semibold text-gray-900">{{ editingId ? 'Edit Experience' : 'Create Experience' }}</div>
            <div class="text-xs text-gray-500">Experience stays pending until admin approval.</div>
          </div>
          <button
            v-if="editingId"
            type="button"
            class="text-xs font-semibold text-gray-600 hover:text-gray-800"
            @click="resetForm"
          >
            Cancel edit
          </button>
        </div>

        <div class="mt-4 grid grid-cols-1 lg:grid-cols-2 gap-4">
          <div>
            <label class="text-xs font-semibold text-gray-600">Title</label>
            <input v-model="form.title" type="text" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Type</label>
            <select v-model="form.type_id" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">Select type</option>
              <option v-for="t in types" :key="t.id" :value="t.id">{{ t.name }}</option>
            </select>
          </div>
          <div class="lg:col-span-2">
            <label class="text-xs font-semibold text-gray-600">Description</label>
            <textarea v-model="form.description" rows="3" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm"></textarea>
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Base price</label>
            <input v-model.number="form.base_price" type="number" min="0" step="0.01" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Currency</label>
            <input v-model="form.currency" type="text" maxlength="3" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Location name</label>
            <input v-model="form.location_name" type="text" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Address</label>
            <input v-model="form.address" type="text" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Latitude</label>
            <input v-model.number="form.lat" type="number" step="0.0000001" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Longitude</label>
            <input v-model.number="form.lng" type="number" step="0.0000001" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Cover image URL</label>
            <input v-model="form.cover_media_url" type="text" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Gallery URLs (one per line)</label>
            <textarea v-model="galleryInput" rows="3" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm"></textarea>
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Booking mode</label>
            <select v-model="form.booking_mode" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="slot">Slot</option>
              <option value="table">Table</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Policy</label>
            <select v-model="form.policy_id" class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">No policy</option>
              <option v-for="p in policies" :key="p.id" :value="p.id">{{ p.name }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Vibes</label>
            <select v-model="form.vibe_ids" multiple class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm h-28">
              <option v-for="v in vibes" :key="v.id" :value="v.id">{{ v.name }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Occasions</label>
            <select v-model="form.occasion_codes" multiple class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm h-28">
              <option v-for="o in occasions" :key="o.code" :value="o.code">{{ o.label }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs font-semibold text-gray-600">Curated days</label>
            <select v-model="form.curated_day_codes" multiple class="mt-1 w-full rounded-lg border border-gray-200 px-3 py-2 text-sm h-28">
              <option v-for="c in curatedDays" :key="c.code" :value="c.code">{{ c.label }}</option>
            </select>
          </div>
          <div class="flex items-center gap-3">
            <label class="inline-flex items-center gap-2 text-xs text-gray-600">
              <input type="checkbox" v-model="form.can_have_cashback" /> Cashback
            </label>
            <input v-model.number="form.cashback_percentage" type="number" min="0" max="100" step="0.01" class="w-24 rounded-lg border border-gray-200 px-2 py-1 text-xs" placeholder="%" />
          </div>
          <div class="flex items-center gap-3">
            <label class="inline-flex items-center gap-2 text-xs text-gray-600">
              <input type="checkbox" v-model="form.can_have_miles" /> Miles
            </label>
          </div>
        </div>

        <div class="mt-4 flex items-center gap-2">
          <button
            type="button"
            class="inline-flex items-center rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green"
            @click="submitForm"
            :disabled="saving"
          >
            {{ saving ? 'Saving...' : (editingId ? 'Update Experience' : 'Create Experience') }}
          </button>
          <span v-if="formError" class="text-xs text-red-600">{{ formError }}</span>
          <span v-if="formSuccess" class="text-xs text-emerald-600">{{ formSuccess }}</span>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Your Experiences</div>
        <div v-if="loading" class="p-4 text-sm text-gray-500">Loading experiences...</div>
        <div v-else-if="error" class="p-4 text-sm text-red-600">{{ error }}</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Title</th>
                <th class="py-3 px-4">Type</th>
                <th class="py-3 px-4">Location</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Price</th>
                <th class="py-3 px-4 text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="exp in experiences" :key="exp.id" class="border-b last:border-b-0">
                <td class="py-3 px-4 font-semibold text-gray-800">{{ exp.title }}</td>
                <td class="py-3 px-4 text-gray-600">{{ exp.type_name || '—' }}</td>
                <td class="py-3 px-4 text-gray-600">{{ exp.location_name || '—' }}</td>
                <td class="py-3 px-4">
                  <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold"
                    :class="statusClass(exp.status)"
                  >{{ exp.status }}</span>
                </td>
                <td class="py-3 px-4 text-right">{{ formatCurrency(exp.base_price, exp.currency) }}</td>
                <td class="py-3 px-4 text-right">
                  <button class="text-xs text-admin-forest font-semibold hover:underline" @click="startEdit(exp.id)">Edit</button>
                </td>
              </tr>
              <tr v-if="!experiences.length">
                <td colspan="6" class="py-6 px-4 text-center text-gray-500">No experiences yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
export default {
  name: 'VendorExperiences',
  data() {
    return {
      experiences: [],
      loading: false,
      error: '',
      saving: false,
      formError: '',
      formSuccess: '',
      editingId: null,
      types: [],
      vibes: [],
      occasions: [],
      curatedDays: [],
      policies: [],
      galleryInput: '',
      form: {
        type_id: '',
        title: '',
        description: '',
        base_price: 0,
        currency: 'RWF',
        location_name: '',
        address: '',
        lat: null,
        lng: null,
        cover_media_url: '',
        booking_mode: 'slot',
        can_have_cashback: false,
        cashback_percentage: null,
        can_have_miles: false,
        vibe_ids: [],
        occasion_codes: [],
        curated_day_codes: [],
        policy_id: '',
      },
    }
  },
  mounted() {
    this.fetchMeta()
    this.fetchExperiences()
  },
  methods: {
    statusClass(status) {
      switch (status) {
        case 'published':
          return 'bg-emerald-100 text-emerald-700'
        case 'pending_approval':
          return 'bg-amber-100 text-amber-700'
        case 'paused':
          return 'bg-gray-100 text-gray-600'
        case 'rejected':
          return 'bg-red-100 text-red-700'
        default:
          return 'bg-gray-100 text-gray-600'
      }
    },
    formatCurrency(amount, currency) {
      if (amount === null || amount === undefined) return '—'
      return `${currency || 'RWF'} ${Number(amount).toLocaleString()}`
    },
    normalizeGallery() {
      const urls = this.galleryInput
        .split('\n')
        .map((u) => u.trim())
        .filter(Boolean)
      return urls.length ? urls : []
    },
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

        this.types = typesData.types || []
        this.vibes = vibesData.vibes || []
        this.occasions = categoriesData.occasions || []
        this.curatedDays = categoriesData.curated_days || []
        this.policies = policiesData.policies || []
      } catch (e) {
        // ignore
      }
    },
    async fetchExperiences() {
      this.loading = true
      this.error = ''
      try {
        const res = await fetch('/api/vendor/experiences', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load experiences')
        const data = await res.json()
        this.experiences = data.experiences || []
      } catch (e) {
        this.error = e?.message || 'Failed to load experiences'
      } finally {
        this.loading = false
      }
    },
    async submitForm() {
      this.saving = true
      this.formError = ''
      this.formSuccess = ''
      try {
        const payload = {
          ...this.form,
          gallery_media_json: this.normalizeGallery(),
          policy_id: this.form.policy_id || null,
        }
        const url = this.editingId ? `/api/vendor/experiences/${this.editingId}` : '/api/vendor/experiences'
        const method = this.editingId ? 'PUT' : 'POST'
        const res = await fetch(url, {
          method,
          headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
          },
          credentials: 'same-origin',
          body: JSON.stringify(payload),
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err.message || 'Save failed')
        }
        this.formSuccess = this.editingId ? 'Experience updated.' : 'Experience created.'
        this.resetForm()
        this.fetchExperiences()
      } catch (e) {
        this.formError = e?.message || 'Save failed'
      } finally {
        this.saving = false
      }
    },
    async startEdit(id) {
      this.formError = ''
      this.formSuccess = ''
      try {
        const res = await fetch(`/api/vendor/experiences/${id}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load experience')
        const data = await res.json()
        const exp = data.experience
        this.editingId = exp.id
        this.form = {
          type_id: exp.type_id || '',
          title: exp.title || '',
          description: exp.description || '',
          base_price: exp.base_price || 0,
          currency: exp.currency || 'RWF',
          location_name: exp.location_name || '',
          address: exp.address || '',
          lat: exp.lat,
          lng: exp.lng,
          cover_media_url: exp.cover_media_url || '',
          booking_mode: exp.booking_mode || 'slot',
          can_have_cashback: !!exp.can_have_cashback,
          cashback_percentage: exp.cashback_percentage || null,
          can_have_miles: !!exp.can_have_miles,
          vibe_ids: (data.vibes || []).map((v) => v.id),
          occasion_codes: (data.tags || []).filter((t) => t.type === 'occasion').map((t) => t.code),
          curated_day_codes: (data.tags || []).filter((t) => t.type === 'curated_day').map((t) => t.code),
          policy_id: exp.policy_id || '',
        }
        try {
          const gallery = exp.gallery_media_json ? JSON.parse(exp.gallery_media_json) : []
          this.galleryInput = Array.isArray(gallery) ? gallery.join('\n') : ''
        } catch (e) {
          this.galleryInput = ''
        }
        if (exp.cover_media_url && !this.galleryInput) this.galleryInput = ''
      } catch (e) {
        this.formError = e?.message || 'Failed to load experience'
      }
    },
    resetForm() {
      this.editingId = null
      this.formSuccess = ''
      this.formError = ''
      this.galleryInput = ''
      this.form = {
        type_id: '',
        title: '',
        description: '',
        base_price: 0,
        currency: 'RWF',
        location_name: '',
        address: '',
        lat: null,
        lng: null,
        cover_media_url: '',
        booking_mode: 'slot',
        can_have_cashback: false,
        cashback_percentage: null,
        can_have_miles: false,
        vibe_ids: [],
        occasion_codes: [],
        curated_day_codes: [],
        policy_id: '',
      }
    },
  },
}
</script>
