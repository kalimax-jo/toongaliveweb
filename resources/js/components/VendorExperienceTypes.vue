<template>
  <VendorLayout pageTitle="Experience Types" pageDescription="Browse available types">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Types</div>
      <div v-if="loading" class="p-4 text-sm text-gray-500">Loading types...</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Name</th>
              <th class="py-3 px-4">Code</th>
              <th class="py-3 px-4">Description</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="t in types" :key="t.id" class="border-b last:border-b-0">
              <td class="py-3 px-4 text-gray-700">{{ t.name }}</td>
              <td class="py-3 px-4 text-gray-600">{{ t.code }}</td>
              <td class="py-3 px-4 text-gray-600">{{ t.description || '—' }}</td>
            </tr>
            <tr v-if="!types.length">
              <td colspan="3" class="py-6 px-4 text-center text-gray-500">No types found.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorExperienceTypes',
  components: { VendorLayout },
  data() {
    return {
      loading: false,
      types: [],
    }
  },
  mounted() {
    this.fetchTypes()
  },
  methods: {
    async fetchTypes() {
      this.loading = true
      try {
        const res = await fetch('/api/experience/types', { headers: { Accept: 'application/json' } })
        if (!res.ok) throw new Error('Failed')
        const data = await res.json()
        this.types = data.types || []
      } catch (e) {
        // ignore
      } finally {
        this.loading = false
      }
    }
  }
}
</script>
