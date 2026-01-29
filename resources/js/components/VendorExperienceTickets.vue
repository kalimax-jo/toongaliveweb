<template>
  <VendorLayout pageTitle="Tickets (QR)" pageDescription="Manage booking tickets">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="px-4 py-3 border-b text-xs font-semibold text-gray-600">Tickets</div>
      <div v-if="loading" class="p-4 text-sm text-gray-500">Loading tickets...</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full text-xs">
          <thead class="text-gray-500 border-b bg-gray-50">
            <tr class="text-left">
              <th class="py-3 px-4">Ticket</th>
              <th class="py-3 px-4">Experience</th>
              <th class="py-3 px-4">Booking Ref</th>
              <th class="py-3 px-4">Status</th>
              <th class="py-3 px-4">Validated At</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="t in tickets" :key="t.id" class="border-b last:border-b-0">
              <td class="py-3 px-4 text-gray-700">{{ t.qr_token }}</td>
              <td class="py-3 px-4 text-gray-700">{{ t.experience_title }}</td>
              <td class="py-3 px-4 text-gray-600">{{ t.booking_ref }}</td>
              <td class="py-3 px-4">
                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold" :class="statusClass(t.status)">{{ t.status }}</span>
              </td>
              <td class="py-3 px-4 text-gray-600">{{ t.validated_at || '—' }}</td>
            </tr>
            <tr v-if="!tickets.length">
              <td colspan="5" class="py-6 px-4 text-center text-gray-500">No tickets yet.</td>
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
  name: 'VendorExperienceTickets',
  components: { VendorLayout },
  data() {
    return {
      loading: false,
      tickets: [],
    }
  },
  mounted() {
    this.fetchTickets()
  },
  methods: {
    statusClass(status) {
      switch (status) {
        case 'valid':
          return 'bg-emerald-100 text-emerald-700'
        case 'used':
          return 'bg-gray-100 text-gray-600'
        case 'void':
          return 'bg-red-100 text-red-700'
        default:
          return 'bg-gray-100 text-gray-600'
      }
    },
    async fetchTickets() {
      this.loading = true
      try {
        const res = await fetch('/api/vendor/experience/tickets', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed')
        const data = await res.json()
        this.tickets = data.tickets || []
      } catch (e) {
        // ignore
      } finally {
        this.loading = false
      }
    }
  }
}
</script>
