<template>
  <VendorLayout pageTitle="Policies" pageDescription="Review available cancellation policies">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Policies</div>
      <div v-if="loading" class="p-4 text-sm text-gray-500">Loading policies...</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Name</th>
              <th class="py-3 px-4">Cancel Before (hrs)</th>
              <th class="py-3 px-4">Refund %</th>
              <th class="py-3 px-4">Voucher Instead</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in policies" :key="p.id" class="border-b last:border-b-0">
              <td class="py-3 px-4 text-gray-700">{{ p.name }}</td>
              <td class="py-3 px-4 text-gray-600">{{ p.cancel_before_hours }}</td>
              <td class="py-3 px-4 text-gray-600">{{ p.refund_percent }}%</td>
              <td class="py-3 px-4 text-gray-600">{{ p.voucher_instead ? 'Yes' : 'No' }}</td>
            </tr>
            <tr v-if="!policies.length">
              <td colspan="4" class="py-6 px-4 text-center text-gray-500">No policies found.</td>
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
  name: 'VendorExperiencePolicies',
  components: { VendorLayout },
  data() {
    return {
      loading: false,
      policies: [],
    }
  },
  mounted() {
    this.fetchPolicies()
  },
  methods: {
    async fetchPolicies() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/policies', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed')
        const data = await res.json()
        this.policies = data.policies || []
      } catch (e) {
        // ignore
      } finally {
        this.loading = false
      }
    }
  }
}
</script>
