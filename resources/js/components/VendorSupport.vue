<template>
  <VendorLayout pageTitle="Support Center" pageDescription="Raise issues and follow up on ongoing tickets">
    <template #headerActions>
      <div class="flex items-center gap-3 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-2 text-amber-700 shadow-sm">
        <span class="inline-flex items-center justify-center rounded-2xl bg-amber-100 p-2 text-amber-600">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M7 8h10M5 12h14M7 16h6M6 20h0c-1.657 0-3-1.343-3-3V7c0-1.657 1.343-3 3-3h12c1.657 0 3 1.343 3 3v10c0 1.657-1.343 3-3 3H13l-2.5 2.5a.5.5 0 01-.85-.35V20" />
          </svg>
        </span>
        <div>
          <p class="text-[10px] uppercase tracking-[0.4em] text-amber-500">Prosper</p>
          <p class="text-sm font-semibold leading-tight">Support desk</p>
        </div>
      </div>
    </template>

    <div class="space-y-6">
      <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <article
          v-for="card in summaryCards"
          :key="card.label"
          class="rounded-2xl border border-amber-100 bg-gradient-to-br from-amber-50 to-white p-5 shadow-sm transition-shadow duration-200 hover:shadow-lg"
        >
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs font-semibold uppercase tracking-[0.35em] text-amber-600">{{ card.label }}</p>
              <p class="mt-3 text-3xl font-semibold text-gray-900">{{ card.value }}</p>
            </div>
            <span class="inline-flex items-center justify-center rounded-2xl bg-white px-3 py-2 text-xs font-semibold text-amber-600 shadow-sm">
              {{ card.helper }}
            </span>
          </div>
          <p class="mt-4 text-sm text-gray-500">{{ card.description }}</p>
        </article>
      </section>

      <section class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <header class="px-6 py-5 border-b border-gray-100 flex items-center gap-3">
          <span class="inline-flex items-center justify-center rounded-xl bg-amber-100 p-2 text-amber-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 6v6l3 3M5 5a7 7 0 0114 0v4a7 7 0 010 14H5a7 7 0 010-14V5z" />
            </svg>
          </span>
          <div>
            <h3 class="text-xl font-semibold text-gray-900">Raise a ticket</h3>
            <p class="text-sm text-gray-500">Describe your issue and our support team will review it.</p>
          </div>
        </header>
        <div class="px-6 py-5 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="text-xs font-semibold uppercase tracking-[0.35em] text-gray-500">Subject</label>
              <input
                v-model="form.subject"
                type="text"
                class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                placeholder="Short summary"
              />
            </div>
            <div>
              <label class="text-xs font-semibold uppercase tracking-[0.35em] text-gray-500">Priority</label>
              <select
                v-model="form.priority"
                class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
              >
                <option value="normal">Normal</option>
                <option value="urgent">Urgent</option>
                <option value="low">Low</option>
              </select>
            </div>
          </div>
          <div>
            <label class="text-xs font-semibold uppercase tracking-[0.35em] text-gray-500">Details</label>
            <textarea
              v-model="form.description"
              rows="4"
              class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
              placeholder="Explain the issue, include order numbers or product links"
            ></textarea>
          </div>
          <div class="flex justify-end">
            <button
              class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-amber-500 to-orange-400 px-6 py-2 text-sm font-semibold text-white shadow-sm hover:shadow transition disabled:opacity-50"
              :disabled="submitting"
              @click="submitTicket"
            >
              <span v-if="!submitting">Submit ticket</span>
              <span v-else>Submitting...</span>
            </button>
          </div>
        </div>
      </section>

      <section class="rounded-2xl border border-gray-100 bg-white shadow-sm">
        <header class="px-6 py-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
          <div>
            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-gray-500">Your tickets</p>
            <h3 class="text-xl font-semibold text-gray-900">Latest updates</h3>
          </div>
          <div class="flex items-center gap-2 text-sm text-gray-600">
            <span class="hidden sm:inline-flex">Showing {{ filteredTickets.length }} tickets</span>
            <button class="text-xs font-semibold text-amber-600 hover:text-amber-700" @click="fetchTickets">Refresh</button>
          </div>
        </header>
        <div class="px-6 py-4 border-b border-gray-100 flex flex-wrap gap-3 items-center">
          <div class="flex flex-wrap gap-2">
            <button
              v-for="filter in ticketFilters"
              :key="filter.key"
              class="rounded-full px-3 py-1 text-xs font-semibold border transition"
              :class="ticketFilter === filter.key ? 'bg-amber-500 text-white border-amber-500 shadow-sm' : 'border-gray-200 text-gray-600 hover:border-amber-500 hover:text-amber-600'"
              @click="ticketFilter = filter.key"
            >
              {{ filter.label }}
            </button>
          </div>
          <div class="relative ml-auto">
            <input
              v-model="searchQuery"
              type="text"
              class="rounded-full border border-gray-200 bg-gray-50 px-4 py-2 text-sm text-gray-700 focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
              placeholder="Search subject or ticket #"
            />
            <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M21 21l-4.35-4.35M11 5a6 6 0 100 12 6 6 0 000-12z" />
            </svg>
          </div>
        </div>
        <div v-if="loading" class="p-10 text-center text-gray-500">Loading tickets...</div>
        <div v-else>
          <div v-if="!filteredTickets.length" class="px-6 py-10 text-center text-gray-500">
            No tickets match that filter. Use the form above to raise a new ticket.
          </div>
          <div v-else class="relative">
            <span class="absolute left-11 top-6 bottom-6 hidden md:block w-px bg-gradient-to-b from-amber-100 via-gray-100 to-transparent"></span>
            <div
              v-for="ticket in filteredTickets"
              :key="ticket.id"
              class="relative border-b border-gray-100 px-6 py-5 space-y-3 md:pl-16"
            >
              <span class="absolute left-6 top-8 hidden md:flex h-3 w-3 rounded-full border-4 border-white bg-amber-400 shadow"></span>
              <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                  <div class="flex flex-wrap items-center gap-2">
                    <p class="text-sm font-semibold text-gray-900">{{ ticket.subject }}</p>
                    <span class="inline-flex items-center rounded-full border border-gray-200 px-2 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-gray-500">
                      {{ ticket.priority || 'normal' }} priority
                    </span>
                    <span
                      v-if="ticketHasUnread(ticket)"
                      class="inline-flex items-center gap-1 rounded-full bg-rose-50 px-2 py-0.5 text-[11px] font-semibold text-rose-600"
                    >
                      <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                      New reply
                    </span>
                  </div>
                  <p class="text-xs text-gray-500">Ticket {{ ticket.ticket_number }} • opened {{ formatDate(ticket.created_at) }}</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border" :class="ticketStatusClass(ticket.status)">
                  {{ ticket.status_label }}
                </span>
              </div>
              <p class="text-sm text-gray-600">{{ ticket.preview }}</p>
              <div class="space-y-3" v-if="ticket.showComments">
                <div class="space-y-3 border border-gray-100 rounded-2xl p-4 bg-gray-50">
                  <div
                    v-for="comment in ticket.comments"
                    :key="comment.id"
                    class="rounded-xl border border-gray-100 bg-white p-3 text-sm text-gray-700"
                  >
                    <div class="mb-2 flex items-center justify-between text-xs text-gray-500">
                      <span class="font-semibold text-gray-700">{{ comment.author_name }} ({{ comment.author_role }})</span>
                      <span>{{ formatDateTime(comment.created_at) }}</span>
                    </div>
                    <p>{{ comment.body }}</p>
                  </div>
                  <div v-if="!ticket.comments.length" class="text-xs text-gray-500">No replies yet.</div>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                  <textarea
                    v-model="ticket.reply"
                    rows="2"
                    class="flex-1 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-amber-500 focus:ring-2 focus:ring-amber-200"
                    placeholder="Type your reply"
                  ></textarea>
                  <button
                    class="rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-amber-600 disabled:opacity-50"
                    :disabled="ticket.replySending"
                    @click="sendReply(ticket)"
                  >
                    {{ ticket.replySending ? 'Sending...' : 'Send reply' }}
                  </button>
                </div>
              </div>
              <div class="flex flex-wrap items-center justify-between gap-3">
                <button
                  class="inline-flex items-center gap-2 rounded-full border border-amber-200 px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.35em] text-amber-600 hover:bg-amber-50"
                  @click="ticket.showComments = !ticket.showComments"
                >
                  <svg
                    class="h-3 w-3"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    :class="ticket.showComments ? 'rotate-180 transition-transform' : 'transition-transform'"
                  >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9l6 6 6-6" />
                  </svg>
                  {{ ticket.showComments ? 'Hide conversation' : 'Show conversation' }}
                </button>
                <div class="text-[11px] text-gray-500">
                  Last updated {{ formatDateTime(ticket.comments?.slice(-1)[0]?.created_at || ticket.created_at) }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </VendorLayout>
</template>

<script>
import axios from 'axios'
import VendorLayout from './VendorLayout.vue'

export default {
  name: 'VendorSupport',
  components: { VendorLayout },
  data() {
    return {
      loading: true,
      submitting: false,
      summary: {
        open: 0,
        in_progress: 0,
        resolved: 0,
        total: 0,
      },
      tickets: [],
      form: {
        subject: '',
        priority: 'normal',
        description: '',
      },
      ticketFilter: 'all',
      searchQuery: '',
      lastSeenSupportCommentId: typeof window !== 'undefined'
        ? Number(window.localStorage?.getItem('vendorSupportLastSeenComment') || 0)
        : 0,
    }
  },
  computed: {
    summaryCards() {
      return [
        { label: 'Open tickets', value: this.summary.open, helper: 'Awaiting response', description: 'Items that still need attention.' },
        { label: 'In progress', value: this.summary.in_progress, helper: 'Assigned to support', description: 'Actively being handled by Toonga.' },
        { label: 'Resolved', value: this.summary.resolved, helper: 'Closed conversations', description: 'Marked as solved or closed.' },
        { label: 'Total raised', value: this.summary.total, helper: 'All time', description: 'Tickets submitted by your team.' },
      ]
    },
    ticketFilters() {
      return [
        { key: 'all', label: 'All' },
        { key: 'open', label: 'Open' },
        { key: 'in_progress', label: 'In progress' },
        { key: 'resolved', label: 'Resolved' },
      ]
    },
    filteredTickets() {
      const filter = this.ticketFilter
      const query = this.searchQuery.trim().toLowerCase()
      return this.tickets.filter((ticket) => {
        const matchesFilter =
          filter === 'all' ||
          String(ticket.status || '').toLowerCase() === filter ||
          (filter === 'resolved' && ['resolved', 'closed'].includes(String(ticket.status || '').toLowerCase()))
        const matchesQuery =
          !query ||
          String(ticket.subject || '').toLowerCase().includes(query) ||
          String(ticket.ticket_number || '').toLowerCase().includes(query)
        return matchesFilter && matchesQuery
      })
    },
  },
  mounted() {
    this.fetchTickets()
  },
  methods: {
    async fetchTickets() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/vendor/support/tickets', { withCredentials: true })
        this.summary = data.summary || this.summary
        this.tickets = Array.isArray(data.tickets?.data || data.tickets)
          ? (data.tickets.data || data.tickets).map((ticket) => ({
              ...ticket,
              showComments: false,
              reply: '',
              replySending: false,
            }))
          : []
        this.lastSeenSupportCommentId = this.getStoredLastSeenId()
        this.$nextTick(() => {
          this.notifySupportViewed()
        })
      } catch (error) {
        console.error('Failed to load tickets', error)
        this.tickets = []
      } finally {
        this.loading = false
      }
    },
    async submitTicket() {
      if (!this.form.subject.trim() || !this.form.description.trim()) {
        alert('Subject and description are required.')
        return
      }
      this.submitting = true
      try {
        await axios.post('/api/vendor/support/tickets', this.form, { withCredentials: true })
        this.form.subject = ''
        this.form.description = ''
        this.form.priority = 'normal'
        this.fetchTickets()
      } catch (error) {
        console.error('Failed to submit ticket', error)
        alert(error.response?.data?.message || 'Failed to submit ticket')
      } finally {
        this.submitting = false
      }
    },
    async sendReply(ticket) {
      if (!ticket.reply.trim()) return
      ticket.replySending = true
      try {
        await axios.post(`/api/vendor/support/tickets/${ticket.id}/comments`, { body: ticket.reply }, { withCredentials: true })
        ticket.reply = ''
        this.fetchTickets()
      } catch (error) {
        console.error('Failed to send reply', error)
        alert(error.response?.data?.message || 'Failed to send reply')
      } finally {
        ticket.replySending = false
      }
    },
    formatDate(value) {
      if (!value) return '--'
      const parsed = new Date(value)
      return Number.isNaN(parsed.getTime()) ? '--' : parsed.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    },
    formatDateTime(value) {
      if (!value) return '--'
      const parsed = new Date(value)
      return Number.isNaN(parsed.getTime()) ? '--' : parsed.toLocaleString('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' })
    },
    ticketStatusClass(status) {
      const key = String(status || '').toLowerCase()
      return {
        'border-green-200 bg-green-50 text-green-700': key === 'resolved' || key === 'closed',
        'border-amber-200 bg-amber-50 text-amber-700': key === 'in_progress' || key === 'pending',
        'border-gray-200 bg-gray-50 text-gray-600': !key || key === 'open',
      }
    },
    notifySupportViewed() {
      if (typeof window === 'undefined') return
      const latest = this.latestSupportCommentId()
      this.lastSeenSupportCommentId = latest
      window.dispatchEvent(
        new CustomEvent('vendor-support-viewed', {
          detail: { latestSupportCommentId: latest },
        })
      )
    },
    latestSupportCommentId() {
      return this.tickets.reduce((maxId, ticket) => {
        const comments = Array.isArray(ticket?.comments) ? ticket.comments : []
        comments.forEach((comment) => {
          const role = String(comment?.author_role || '').toLowerCase()
          const idNum = Number(comment?.id) || 0
          if (role && role !== 'vendor' && idNum > maxId) {
            maxId = idNum
          }
        })
        return maxId
      }, 0)
    },
    ticketHasUnread(ticket) {
      const lastSeen = this.lastSeenSupportCommentId || 0
      return this.ticketLatestSupportCommentId(ticket) > lastSeen
    },
    ticketLatestSupportCommentId(ticket) {
      const comments = Array.isArray(ticket?.comments) ? ticket.comments : []
      return comments.reduce((maxId, comment) => {
        const role = String(comment?.author_role || '').toLowerCase()
        const idNum = Number(comment?.id) || 0
        if (role && role !== 'vendor' && idNum > maxId) {
          maxId = idNum
        }
        return maxId
      }, 0)
    },
    getStoredLastSeenId() {
      if (typeof window === 'undefined') return 0
      return Number(window.localStorage?.getItem('vendorSupportLastSeenComment') || 0)
    },
  },
}
</script>
