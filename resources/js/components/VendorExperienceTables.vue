<template>
  <VendorLayout pageTitle="Tables" pageDescription="Manage venue tables">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
        <div class="text-sm font-semibold text-gray-900">Create Table</div>
        <div class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="text-xs text-gray-500">Venue</label>
            <select v-model="form.venue_id" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">No venue</option>
              <option v-for="v in venues" :key="v.id" :value="v.id">{{ v.name }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Code</label>
            <input v-model="form.table_code" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Name</label>
            <input v-model="form.name" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Zone</label>
            <input v-model="form.zone" type="text" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Min Capacity</label>
            <input v-model.number="form.min_capacity" type="number" min="1" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div>
            <label class="text-xs text-gray-500">Max Capacity</label>
            <input v-model.number="form.max_capacity" type="number" min="1" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm" />
          </div>
          <div class="flex items-center gap-2">
            <label class="inline-flex items-center gap-2 text-xs text-gray-600">
              <input type="checkbox" v-model="form.active" /> Active
            </label>
          </div>
        </div>
        <div class="mt-4 flex items-center gap-2">
          <button @click="createTable" class="rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green" :disabled="saving">
            {{ saving ? 'Saving...' : 'Add Table' }}
          </button>
          <span v-if="error" class="text-xs text-red-600">{{ error }}</span>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Tables</div>
        <div v-if="loading" class="p-4 text-sm text-gray-500">Loading tables...</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Code</th>
                <th class="py-3 px-4">Name</th>
                <th class="py-3 px-4">Venue</th>
                <th class="py-3 px-4">Capacity</th>
                <th class="py-3 px-4">Active</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="t in tables" :key="t.id" class="border-b last:border-b-0">
                <td class="py-3 px-4 text-gray-700">{{ t.table_code }}</td>
                <td class="py-3 px-4 text-gray-700">{{ t.name }}</td>
                <td class="py-3 px-4 text-gray-600">{{ t.venue_name || '—' }}</td>
                <td class="py-3 px-4 text-gray-600">{{ t.min_capacity }} - {{ t.max_capacity }}</td>
                <td class="py-3 px-4">
                  <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="t.active ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600'">
                    {{ t.active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
              </tr>
              <tr v-if="!tables.length">
                <td colspan="5" class="py-6 px-4 text-center text-gray-500">No tables yet.</td>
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
  name: 'VendorExperienceTables',
  components: { VendorLayout },
  data() {
    return {
      tables: [],
      venues: [],
      loading: false,
      saving: false,
      error: '',
      form: {
        venue_id: '',
        table_code: '',
        name: '',
        zone: '',
        min_capacity: 1,
        max_capacity: 1,
        active: true,
      },
    }
  },
  mounted() {
    this.fetchTables()
  },
  methods: {
    async fetchTables() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/tables', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed')
        const data = await res.json()
        this.tables = data.tables || []
        this.venues = data.venues || []
      } catch (e) {
        this.error = e?.message || 'Failed to load tables'
      } finally {
        this.loading = false
      }
    },
    async createTable() {
      this.error = ''
      this.saving = true
      try {
        const res = await fetch('/api/vendor/experience/tables', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify(this.form)
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err.message || 'Failed to save')
        }
        this.form = { venue_id: '', table_code: '', name: '', zone: '', min_capacity: 1, max_capacity: 1, active: true }
        await this.fetchTables()
      } catch (e) {
        this.error = e?.message || 'Failed to save'
      } finally {
        this.saving = false
      }
    }
  }
}
</script>
