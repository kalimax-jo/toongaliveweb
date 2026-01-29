<template>
  <VendorLayout pageTitle="Venues" pageDescription="Manage your venues">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
        <div class="text-sm font-semibold text-gray-900">Create Venue</div>
        <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="text-xs text-gray-500">Name</label>
            <input v-model="form.name" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Address</label>
            <input v-model="form.address" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">City</label>
            <input v-model="form.city" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Latitude</label>
            <input v-model.number="form.lat" type="number" step="0.000001" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Longitude</label>
            <input v-model.number="form.lng" type="number" step="0.000001" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div class="flex items-center gap-2">
            <label class="inline-flex items-center gap-2 text-xs text-gray-600">
              <input type="checkbox" v-model="form.active" /> Active
            </label>
          </div>
        </div>
        <div class="mt-4 flex items-center gap-2">
          <button @click="createVenue" class="rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green" :disabled="saving">
            {{ saving ? 'Saving...' : 'Add Venue' }}
          </button>
          <span v-if="error" class="text-xs text-red-600">{{ error }}</span>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Venues</div>
        <div v-if="loading" class="p-4 text-sm text-gray-500">Loading venues...</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Name</th>
                <th class="py-3 px-4">Address</th>
                <th class="py-3 px-4">City</th>
                <th class="py-3 px-4">Active</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="v in venues" :key="v.id" class="border-b last:border-b-0">
                <td class="py-3 px-4 text-gray-700">{{ v.name }}</td>
                <td class="py-3 px-4 text-gray-600">{{ v.address }}</td>
                <td class="py-3 px-4 text-gray-600">{{ v.city }}</td>
                <td class="py-3 px-4">
                  <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="v.active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600'">
                    {{ v.active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
              </tr>
              <tr v-if="!venues.length">
                <td colspan="4" class="py-6 px-4 text-center text-gray-500">No venues yet.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorExperienceVenues',
  components: { VendorLayout },
  data() {
    return {
      venues: [],
      loading: false,
      saving: false,
      error: '',
      form: {
        name: '',
        address: '',
        city: '',
        lat: null,
        lng: null,
        active: true,
      },
    }
  },
  mounted() {
    this.fetchVenues()
  },
  methods: {
    async fetchVenues() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/venues', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed')
        const data = await res.json()
        this.venues = data.venues || []
      } catch (e) {
        this.error = e?.message || 'Failed to load venues'
      } finally {
        this.loading = false
      }
    },
    async createVenue() {
      this.error = ''
      this.saving = true
      try {
        const res = await fetch('/api/vendor/experience/venues', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify(this.form)
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err.message || 'Failed to save')
        }
        this.form = { name: '', address: '', city: '', lat: null, lng: null, active: true }
        await this.fetchVenues()
      } catch (e) {
        this.error = e?.message || 'Failed to save'
      } finally {
        this.saving = false
      }
    }
  }
}
</script>
