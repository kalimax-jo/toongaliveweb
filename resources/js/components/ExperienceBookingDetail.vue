<template>
  <AdminLayout pageTitle="Booking Detail" pageDescription="Full booking record" activePage="Bookings">
    <div class="space-y-6">
      <div v-if="loading" class="text-sm text-gray-500">Loading booking...</div>
      <div v-else-if="error" class="text-sm text-red-600">{{ error }}</div>

      <div v-else>
        <div class="flex flex-wrap items-center gap-3">
          <h2 class="text-lg font-semibold text-gray-900">{{ booking.booking_ref }}</h2>
          <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-700">{{ booking.status }}</span>
          <a :href="`/admin/experience/bookings/${booking.id}/pdf`" class="inline-flex items-center gap-1 rounded border border-gray-200 px-2 py-1 text-xs text-gray-700 hover:border-admin-forest hover:text-admin-forest">Download PDF</a>
          <a href="/admin/experience/bookings" class="text-xs text-admin-forest hover:underline">Back to bookings</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Experience</div>
            <div class="text-sm font-semibold text-gray-800">{{ booking.experience_title }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Mode: {{ booking.experience_booking_mode || 'slot' }}</div>
          </div>
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Customer</div>
            <div class="text-sm font-semibold text-gray-800">{{ booking.user_name || '—' }}</div>
            <div class="text-[11px] text-gray-500 mt-1">{{ booking.user_email || '' }} {{ booking.user_phone ? `• ${booking.user_phone}` : '' }}</div>
          </div>
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Vendor</div>
            <div class="text-sm font-semibold text-gray-800">{{ booking.vendor_name }}</div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Slot</div>
            <div class="text-sm text-gray-800">{{ formatDateTime(booking.slot_start_at) }} → {{ formatDateTime(booking.slot_end_at) }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Slot status: {{ booking.slot_status || '—' }}</div>
          </div>
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Guests</div>
            <div class="text-sm text-gray-800">{{ booking.guests_count }}</div>
          </div>
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Total</div>
            <div class="text-sm text-gray-800">{{ formatCurrency(booking.total) }}</div>
            <div class="text-[11px] text-gray-500 mt-1">Subtotal: {{ formatCurrency(booking.subtotal) }}</div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Table Assignment</div>
            <div v-if="table" class="mt-2 text-sm text-gray-800">
              <div class="font-semibold">{{ table.table_code }} — {{ table.table_name }}</div>
              <div class="text-[11px] text-gray-500 mt-1">Zone: {{ table.zone || '—' }} • Venue: {{ table.venue_name || '—' }}</div>
              <div class="text-[11px] text-gray-500">Guests: {{ table.guests_count }} • Status: {{ table.status }}</div>
            </div>
            <div v-else class="text-sm text-gray-400 mt-2">No table assigned.</div>
          </div>
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Payment</div>
            <div v-if="payment" class="mt-2 text-sm text-gray-800">
              <div class="font-semibold">{{ payment.provider }} • {{ payment.status }}</div>
              <div class="text-[11px] text-gray-500 mt-1">Amount: {{ formatCurrency(payment.amount) }} • Ref: {{ payment.provider_reference }}</div>
            </div>
            <div v-else class="text-sm text-gray-400 mt-2">No payment record.</div>
          </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
          <div class="text-xs text-gray-500">Add-ons</div>
          <div v-if="addons.length" class="mt-2 overflow-x-auto">
            <table class="min-w-full text-xs">
              <thead class="text-gray-500 border-b">
                <tr>
                  <th class="py-2 pr-3 text-left">Add-on</th>
                  <th class="py-2 pr-3 text-right">Qty</th>
                  <th class="py-2 pr-3 text-right">Unit</th>
                  <th class="py-2 pr-3 text-right">Total</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="a in addons" :key="a.id" class="border-b last:border-b-0">
                  <td class="py-2 pr-3">{{ a.addon_name }}</td>
                  <td class="py-2 pr-3 text-right">{{ a.qty }}</td>
                  <td class="py-2 pr-3 text-right">{{ formatCurrency(a.unit_price) }}</td>
                  <td class="py-2 pr-3 text-right">{{ formatCurrency(a.line_total) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
          <div v-else class="text-sm text-gray-400 mt-2">No add-ons.</div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Ticket</div>
            <div v-if="ticket" class="mt-2 text-sm text-gray-800">
              <div class="font-semibold">{{ ticket.status }}</div>
              <div class="text-[11px] text-gray-500 mt-1">Token: {{ ticket.qr_token }}</div>
              <div class="text-[11px] text-gray-500">Validated by: {{ ticket.validated_by_name || '—' }}</div>
            </div>
            <div v-else class="text-sm text-gray-400 mt-2">No ticket.</div>
          </div>
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Slot Hold</div>
            <div v-if="slotHold" class="mt-2 text-sm text-gray-800">
              <div class="font-semibold">{{ slotHold.status }}</div>
              <div class="text-[11px] text-gray-500 mt-1">Expires: {{ formatDateTime(slotHold.expires_at) }}</div>
            </div>
            <div v-else class="text-sm text-gray-400 mt-2">No slot hold.</div>
          </div>
          <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="text-xs text-gray-500">Table Hold</div>
            <div v-if="tableHold" class="mt-2 text-sm text-gray-800">
              <div class="font-semibold">{{ tableHold.status }}</div>
              <div class="text-[11px] text-gray-500 mt-1">Expires: {{ formatDateTime(tableHold.expires_at) }}</div>
            </div>
            <div v-else class="text-sm text-gray-400 mt-2">No table hold.</div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ExperienceBookingDetail',
  components: { AdminLayout },
  props: {
    bookingId: {
      type: [String, Number],
      default: ''
    }
  },
  data() {
    return {
      loading: true,
      error: null,
      booking: {},
      addons: [],
      payment: null,
      ticket: null,
      table: null,
      slotHold: null,
      tableHold: null
    }
  },
  mounted() {
    this.fetchBooking()
  },
  methods: {
    async fetchBooking() {
      this.loading = true
      this.error = null
      try {
        const res = await fetch(`/api/admin/experience-bookings/${this.bookingId}`, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        if (!res.ok) throw new Error('Failed to load booking')
        const data = await res.json()
        this.booking = data.booking
        this.addons = data.addons || []
        this.payment = data.payment || null
        this.ticket = data.ticket || null
        this.table = data.table || null
        this.slotHold = data.slot_hold || null
        this.tableHold = data.table_hold || null
      } catch (err) {
        this.error = err?.message || 'Failed to load booking'
      } finally {
        this.loading = false
      }
    },
    formatCurrency(value) {
      const num = Number(value || 0)
      try {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: 'RWF', maximumFractionDigits: 0 }).format(num)
      } catch (_) {
        return `RWF ${num.toLocaleString()}`
      }
    },
    formatDateTime(value) {
      if (!value) return '—'
      return new Date(value).toLocaleString()
    }
  }
}
</script>
