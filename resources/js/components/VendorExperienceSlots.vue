<template>
  <VendorLayout pageTitle="Slots" pageDescription="Manage experience availability">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
        <div class="text-sm font-semibold text-gray-900">Create Slot</div>
        <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-4">
          <div>
            <label class="text-xs text-gray-500">Experience</label>
            <select v-model="form.experience_id" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">Select experience</option>
              <option v-for="exp in experiences" :key="exp.id" :value="exp.id">{{ exp.title }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Start</label>
            <input v-model="form.start_at" type="datetime-local" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">End</label>
            <input v-model="form.end_at" type="datetime-local" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Capacity</label>
            <input v-model.number="form.capacity_total" type="number" min="1" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Price override</label>
            <input v-model.number="form.price_override" type="number" min="0" step="0.01" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Status</label>
            <select v-model="form.status" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="open">Open</option>
              <option value="closed">Closed</option>
            </select>
          </div>
        </div>
        <div class="mt-4 flex items-center gap-2">
          <button @click="createSlot" class="rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green" :disabled="saving">
            {{ saving ? 'Saving...' : 'Add Slot' }}
          </button>
          <span v-if="error" class="text-xs text-red-600">{{ error }}</span>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Existing Slots</div>
        <div v-if="loading" class="p-4 text-sm text-gray-500">Loading slots...</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Experience</th>
                <th class="py-3 px-4">Start</th>
                <th class="py-3 px-4">End</th>
                <th class="py-3 px-4">Capacity</th>
                <th class="py-3 px-4">Booked</th>
                <th class="py-3 px-4">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="s in slots" :key="s.id" class="border-b last:border-b-0">
                <td class="py-3 px-4 text-gray-700">{{ s.experience_title }}</td>
                <td class="py-3 px-4 text-gray-600">{{ s.start_at }}</td>
                <td class="py-3 px-4 text-gray-600">{{ s.end_at }}</td>
                <td class="py-3 px-4 text-gray-600">{{ s.capacity_total }}</td>
                <td class="py-3 px-4 text-gray-600">{{ s.capacity_booked }}</td>
                <td class="py-3 px-4">
                  <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="s.status === 'open' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600'">
                    {{ s.status }}
                  </span>
                </td>
              </tr>
              <tr v-if="!slots.length">
                <td colspan="6" class="py-6 px-4 text-center text-gray-500">No slots yet.</td>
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
  name: 'VendorExperienceSlots',
  components: { VendorLayout },
  data() {
    return {
      experiences: [],
      slots: [],
      loading: false,
      saving: false,
      error: '',
      form: {
        experience_id: '',
        start_at: '',
        end_at: '',
        capacity_total: 1,
        price_override: '',
        status: 'open',
      },
    }
  },
  mounted() {
    this.fetchExperiences()
    this.fetchSlots()
  },
  methods: {
    async fetchExperiences() {
      try {
        const res = await fetch('/api/vendor/experiences', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) return
        const data = await res.json()
        this.experiences = data.experiences || []
      } catch (e) {}
    },
    async fetchSlots() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/slots', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load slots')
        const data = await res.json()
        this.slots = data.slots || []
      } catch (e) {
        this.error = e?.message || 'Failed to load slots'
      } finally {
        this.loading = false
      }
    },
    async createSlot() {
      this.error = ''
      if (!this.form.experience_id) {
        this.error = 'Select an experience.'
        return
      }
      this.saving = true
      try {
        const res = await fetch(`/api/vendor/experiences/${this.form.experience_id}/slots`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify({
            start_at: this.form.start_at,
            end_at: this.form.end_at,
            capacity_total: this.form.capacity_total,
            price_override: this.form.price_override || null,
            status: this.form.status,
          })
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err.message || 'Failed to save')
        }
        this.form.start_at = ''
        this.form.end_at = ''
        this.form.capacity_total = 1
        this.form.price_override = ''
        await this.fetchSlots()
      } catch (e) {
        this.error = e?.message || 'Failed to save'
      } finally {
        this.saving = false
      }
    }
  }
}
</script>
