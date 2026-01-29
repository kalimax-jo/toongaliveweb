<template>
  <VendorLayout pageTitle="Categories & Tags" pageDescription="Browse occasions and curated days">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Occasions</div>
        <div class="p-4">
          <div v-if="loading" class="text-sm text-gray-500">Loading...</div>
          <div v-else-if="!occasions.length" class="text-sm text-gray-500">No occasions yet.</div>
          <ul v-else class="space-y-2 text-sm">
            <li v-for="o in occasions" :key="o.code" class="flex items-center justify-between">
              <span class="text-gray-700">{{ o.label }}</span>
              <span class="text-[10px] text-gray-400">{{ o.code }}</span>
            </li>
          </ul>
        </div>
      </div>
      <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Curated Days</div>
        <div class="p-4">
          <div v-if="loading" class="text-sm text-gray-500">Loading...</div>
          <div v-else-if="!curatedDays.length" class="text-sm text-gray-500">No curated days yet.</div>
          <ul v-else class="space-y-2 text-sm">
            <li v-for="c in curatedDays" :key="c.code" class="flex items-center justify-between">
              <span class="text-gray-700">{{ c.label }}</span>
              <span class="text-[10px] text-gray-400">{{ c.code }}</span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorExperienceCategories',
  components: { VendorLayout },
  data() {
    return {
      loading: false,
      occasions: [],
      curatedDays: [],
    }
  },
  mounted() {
    this.fetchCategories()
  },
  methods: {
    async fetchCategories() {
      this.loading = true
      try {
        const res = await fetch('/api/experience/categories', { headers: { Accept: 'application/json' } })
        if (!res.ok) throw new Error('Failed to load')
        const data = await res.json()
        this.occasions = data.occasions || []
        this.curatedDays = data.curated_days || []
      } catch (e) {
        // ignore
      } finally {
        this.loading = false
      }
    }
  }
}
</script>
