<template>
  <VendorLayout pageTitle="Add-ons" pageDescription="Manage experience add-ons">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
        <div class="text-sm font-semibold text-gray-900">Create Add-on</div>
        <div class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-4">
          <div class="md:col-span-2">
            <label class="text-xs text-gray-500">Experience</label>
            <select v-model="form.experience_id" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">Select experience</option>
              <option v-for="exp in experiences" :key="exp.id" :value="exp.id">{{ exp.title }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Name</label>
            <input v-model="form.name" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Price</label>
            <input v-model.number="form.price" type="number" min="0" step="0.01" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div class="md:col-span-2">
            <label class="text-xs text-gray-500">Description (optional)</label>
            <input v-model="form.description" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Max qty</label>
            <input v-model.number="form.max_qty" type="number" min="1" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div class="flex items-center gap-2">
            <label class="inline-flex items-center gap-2 text-xs text-gray-600">
              <input type="checkbox" v-model="form.active" /> Active
            </label>
          </div>
        </div>
        <div class="mt-4 flex items-center gap-2">
          <button @click="createAddon" class="rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green" :disabled="saving">
            {{ saving ? 'Saving...' : 'Add Add-on' }}
          </button>
          <span v-if="error" class="text-xs text-red-600">{{ error }}</span>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Existing Add-ons</div>
        <div v-if="loading" class="p-4 text-sm text-gray-500">Loading add-ons...</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Experience</th>
                <th class="py-3 px-4">Name</th>
                <th class="py-3 px-4">Price</th>
                <th class="py-3 px-4">Max Qty</th>
                <th class="py-3 px-4">Active</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="a in addons" :key="a.id" class="border-b last:border-b-0">
                <td class="py-3 px-4 text-gray-700">{{ a.experience_title }}</td>
                <td class="py-3 px-4 text-gray-700">{{ a.name }}</td>
                <td class="py-3 px-4 text-gray-600">{{ formatCurrency(a.price, a.currency || 'RWF') }}</td>
                <td class="py-3 px-4 text-gray-600">{{ a.max_qty || '—' }}</td>
                <td class="py-3 px-4">
                  <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="a.active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600'">
                    {{ a.active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
              </tr>
              <tr v-if="!addons.length">
                <td colspan="5" class="py-6 px-4 text-center text-gray-500">No add-ons yet.</td>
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
  name: 'VendorExperienceAddons',
  components: { VendorLayout },
  data() {
    return {
      experiences: [],
      addons: [],
      loading: false,
      saving: false,
      error: '',
      form: {
        experience_id: '',
        name: '',
        description: '',
        price: 0,
        max_qty: null,
        active: true,
      },
    }
  },
  mounted() {
    this.fetchExperiences()
    this.fetchAddons()
  },
  methods: {
    formatCurrency(amount, currency) {
      if (amount === null || amount === undefined) return '—'
      return `${currency || 'RWF'} ${Number(amount).toLocaleString()}`
    },
    async fetchExperiences() {
      try {
        const res = await fetch('/api/vendor/experiences', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) return
        const data = await res.json()
        this.experiences = data.experiences || []
      } catch (e) {}
    },
    async fetchAddons() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/addons', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load add-ons')
        const data = await res.json()
        this.addons = data.addons || []
      } catch (e) {
        this.error = e?.message || 'Failed to load add-ons'
      } finally {
        this.loading = false
      }
    },
    async createAddon() {
      this.error = ''
      if (!this.form.experience_id) {
        this.error = 'Select an experience.'
        return
      }
      this.saving = true
      try {
        const res = await fetch(`/api/vendor/experiences/${this.form.experience_id}/addons`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify({
            name: this.form.name,
            description: this.form.description || null,
            price: this.form.price,
            max_qty: this.form.max_qty || null,
            active: this.form.active,
          })
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err.message || 'Failed to save')
        }
        this.form.name = ''
        this.form.description = ''
        this.form.price = 0
        this.form.max_qty = null
        this.form.active = true
        await this.fetchAddons()
      } catch (e) {
        this.error = e?.message || 'Failed to save'
      } finally {
        this.saving = false
      }
    }
  }
}
</script>
