<template>
  <VendorLayout pageTitle="Slot Inventory" pageDescription="Assign tables to slots">
    <div class="space-y-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
        <div class="text-sm font-semibold text-gray-900">Assign Table to Slot</div>
        <div class="mt-3 grid grid-cols-1 md:grid-cols-4 gap-4">
          <div>
            <label class="text-xs text-gray-500">Experience</label>
            <select v-model="filters.experience_id" @change="applySlotFilter" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">All</option>
              <option v-for="e in experiences" :key="e.id" :value="e.id">{{ e.title }}</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Slot</label>
            <select v-model="form.slot_id" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">Select slot</option>
              <option v-for="s in filteredSlots" :key="s.id" :value="s.id">
                {{ s.experience_title }} - {{ s.start_at }}
              </option>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500">Table</label>
            <select v-model="form.table_id" class="w-full mt-1 rounded-lg border border-gray-200 px-3 py-2 text-sm">
              <option value="">Select table</option>
              <option v-for="t in tables" :key="t.id" :value="t.id">{{ t.table_code }}</option>
            </select>
          </div>
          <div class="flex items-center gap-2">
            <label class="inline-flex items-center gap-2 text-xs text-gray-600">
              <input type="checkbox" v-model="form.available" /> Available
            </label>
          </div>
        </div>
        <div class="mt-4 flex items-center gap-2">
          <button @click="assign" class="rounded-lg bg-admin-forest px-4 py-2 text-xs font-semibold text-white hover:bg-admin-green" :disabled="saving">
            {{ saving ? 'Saving...' : 'Add Inventory' }}
          </button>
          <span v-if="error" class="text-xs text-red-600">{{ error }}</span>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Inventory</div>
        <div v-if="loading" class="p-4 text-sm text-gray-500">Loading inventory...</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full text-xs">
            <thead class="text-gray-500 border-b bg-gray-50">
              <tr class="text-left">
                <th class="py-3 px-4">Experience</th>
                <th class="py-3 px-4">Slot</th>
                <th class="py-3 px-4">Table</th>
                <th class="py-3 px-4">Available</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="i in items" :key="i.id" class="border-b last:border-b-0">
                <td class="py-3 px-4 text-gray-700">{{ i.experience_title }}</td>
                <td class="py-3 px-4 text-gray-600">{{ i.start_at }}</td>
                <td class="py-3 px-4 text-gray-600">{{ i.table_code }}</td>
                <td class="py-3 px-4">
                  <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="i.available ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600'">
                    {{ i.available ? 'Yes' : 'No' }}
                  </span>
                </td>
              </tr>
              <tr v-if="!items.length">
                <td colspan="4" class="py-6 px-4 text-center text-gray-500">No inventory yet.</td>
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
  name: 'VendorExperienceSlotInventory',
  components: { VendorLayout },
  data() {
    return {
      items: [],
      experiences: [],
      slots: [],
      tables: [],
      filteredSlots: [],
      loading: false,
      saving: false,
      error: '',
      filters: { experience_id: '' },
      form: {
        slot_id: '',
        table_id: '',
        available: true,
      }
    }
  },
  mounted() {
    this.fetchInventory()
  },
  methods: {
    applySlotFilter() {
      const expId = this.filters.experience_id
      if (!expId) {
        this.filteredSlots = [...this.slots]
        return
      }
      this.filteredSlots = this.slots.filter((s) => String(s.experience_id || '') === String(expId))
    },
    async fetchInventory() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/slot-inventory', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed')
        const data = await res.json()
        this.items = data.items || []
        this.experiences = data.experiences || []
        this.slots = data.slots || []
        this.tables = data.tables || []
        this.filteredSlots = [...this.slots]
      } catch (e) {
        this.error = e?.message || 'Failed to load inventory'
      } finally {
        this.loading = false
      }
    },
    async assign() {
      this.error = ''
      this.saving = true
      try {
        const res = await fetch('/api/vendor/experience/slot-inventory', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
          credentials: 'same-origin',
          body: JSON.stringify(this.form)
        })
        if (!res.ok) {
          const err = await res.json().catch(() => ({}))
          throw new Error(err.message || 'Failed to save')
        }
        this.form.slot_id = ''
        this.form.table_id = ''
        this.form.available = true
        await this.fetchInventory()
      } catch (e) {
        this.error = e?.message || 'Failed to save'
      } finally {
        this.saving = false
      }
    }
  }
}
</script>
