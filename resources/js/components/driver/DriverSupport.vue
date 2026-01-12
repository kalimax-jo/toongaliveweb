<template>
  <DriverLayout pageTitle="Support Center" pageDescription="Create tickets and track responses from the coordination team.">
    <section class="mb-6 flex flex-wrap items-center gap-3">
      <label class="text-sm font-semibold text-slate-600">
        Status
        <select
          v-model="statusFilter"
          @change="loadTickets"
          class="ml-2 rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-admin-green focus:border-transparent"
        >
          <option value="all">All</option>
          <option value="open">Open</option>
          <option value="pending">Pending</option>
          <option value="resolved">Resolved</option>
          <option value="closed">Closed</option>
        </select>
      </label>
      <button
        class="inline-flex items-center gap-2 rounded-xl bg-admin-green px-4 py-2 text-sm font-semibold text-white hover:bg-admin-forest"
        @click="showCreateModal = true"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 4v16m8-8H4" />
        </svg>
        New ticket
      </button>
    </section>

    <section class="grid gap-4 lg:grid-cols-3">
      <article class="bg-white rounded-2xl border border-slate-100 shadow-sm lg:col-span-1">
        <header class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-slate-900">Tickets</h3>
            <p class="text-sm text-slate-500">Select a ticket to view the conversation.</p>
          </div>
          <button
            class="inline-flex items-center gap-1 rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold text-slate-600 hover:bg-slate-50"
            @click="loadTickets"
          >
            Refresh
          </button>
        </header>
        <div v-if="loading" class="px-6 py-10 text-center text-slate-500">Loading tickets...</div>
        <div v-else-if="error" class="px-6 py-10 text-center text-rose-500">{{ error }}</div>
        <ul v-else class="divide-y divide-slate-100 max-h-[540px] overflow-y-auto">
          <li
            v-for="ticket in tickets"
            :key="ticket.id"
            class="px-6 py-4 cursor-pointer transition hover:bg-slate-50"
            :class="{ 'bg-admin-forest/10': selectedTicket?.id === ticket.id }"
            @click="selectTicket(ticket)"
          >
            <p class="text-sm font-semibold text-slate-900">{{ ticket.subject }}</p>
            <p class="text-xs text-slate-500">{{ ticket.ticket_number }}</p>
            <p class="text-xs mt-1">
              <span class="font-semibold text-slate-600">Priority:</span>
              <span class="capitalize">{{ ticket.priority }}</span>
            </p>
            <span class="inline-flex mt-2 px-2 py-0.5 rounded-full text-[10px] font-semibold" :class="statusPill(ticket.status)">
              {{ ticket.status }}
            </span>
          </li>
          <li v-if="!tickets.length" class="px-6 py-10 text-center text-slate-500">No tickets yet.</li>
        </ul>
      </article>

      <article class="bg-white rounded-2xl border border-slate-100 shadow-sm lg:col-span-2 min-h-[580px] flex flex-col">
        <div v-if="!selectedTicket" class="flex flex-1 items-center justify-center text-slate-500">
          Select a ticket to view details.
        </div>
        <div v-else class="flex flex-col h-full">
          <header class="px-6 py-4 border-b border-slate-100">
            <p class="text-xs uppercase tracking-[0.35em] text-slate-400">{{ selectedTicket.ticket_number }}</p>
            <h3 class="text-xl font-semibold text-slate-900">{{ selectedTicket.subject }}</h3>
            <p class="text-sm text-slate-500 mt-1">Priority: <span class="capitalize">{{ selectedTicket.priority }}</span></p>
            <p class="text-sm text-slate-600 mt-3 whitespace-pre-line">{{ selectedTicket.description }}</p>
          </header>
          <div class="flex-1 overflow-y-auto px-6 py-4 space-y-4">
            <div
              v-for="comment in selectedTicket.comments"
              :key="comment.id"
              class="rounded-xl border border-slate-100 p-4"
            >
              <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-900">
                  {{ comment.author_name }}
                  <span class="ml-2 text-xs uppercase tracking-wide text-slate-400">{{ comment.author_role }}</span>
                </p>
                <p class="text-xs text-slate-500">{{ formatDate(comment.created_at) }}</p>
              </div>
              <p class="text-sm text-slate-700 mt-2 whitespace-pre-line">{{ comment.body }}</p>
            </div>
            <p v-if="!selectedTicket.comments.length" class="text-sm text-slate-500">No replies yet.</p>
          </div>
          <footer class="border-t border-slate-100 px-6 py-4">
            <textarea
              v-model.trim="replyBody"
              rows="3"
              class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:ring-2 focus:ring-admin-green focus:border-transparent"
              placeholder="Type your reply..."
            ></textarea>
            <div class="mt-3 flex justify-end gap-2">
              <button class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="replyBody = ''">
                Clear
              </button>
              <button
                class="rounded-xl bg-admin-black px-4 py-2 text-sm font-semibold text-white hover:bg-admin-forest disabled:opacity-50"
                :disabled="!replyBody || replying"
                @click="sendReply"
              >
                <span v-if="replying" class="mr-2 h-4 w-4 rounded-full border-2 border-white/50 border-t-transparent inline-block animate-spin"></span>
                Send reply
              </button>
            </div>
          </footer>
        </div>
      </article>
    </section>

    <div v-if="showCreateModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
        <header class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <div>
            <h3 class="text-lg font-semibold text-slate-900">Create support ticket</h3>
            <p class="text-sm text-slate-500">Explain the issue and our support team will respond.</p>
          </div>
          <button class="text-slate-400 hover:text-slate-600" @click="closeCreateModal">✕</button>
        </header>
        <form class="px-6 py-4 space-y-4" @submit.prevent="submitTicket">
          <label class="block text-sm font-semibold text-slate-600">
            Subject
            <input v-model.trim="form.subject" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm" />
          </label>
          <label class="block text-sm font-semibold text-slate-600">
            Priority
            <select v-model="form.priority" required class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm">
              <option value="low">Low</option>
              <option value="normal">Normal</option>
              <option value="high">High</option>
              <option value="urgent">Urgent</option>
            </select>
          </label>
          <label class="block text-sm font-semibold text-slate-600">
            Description
            <textarea
              v-model.trim="form.description"
              rows="4"
              required
              class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm"
            ></textarea>
          </label>
          <div class="flex justify-end gap-2 pt-2">
            <button type="button" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700" @click="closeCreateModal">
              Cancel
            </button>
            <button
              type="submit"
              class="rounded-xl bg-admin-green px-4 py-2 text-sm font-semibold text-white hover:bg-admin-forest disabled:opacity-50"
              :disabled="submitting"
            >
              <span v-if="submitting" class="mr-2 h-4 w-4 rounded-full border-2 border-white/50 border-t-transparent inline-block animate-spin"></span>
              Submit ticket
            </button>
          </div>
        </form>
      </div>
    </div>
  </DriverLayout>
</template>

<script>
import axios from 'axios'
import DriverLayout from './DriverLayout.vue'

export default {
  name: 'DriverSupport',
  components: { DriverLayout },
  data() {
    return {
      statusFilter: 'open',
      tickets: [],
      selectedTicket: null,
      loading: true,
      error: '',
      showCreateModal: false,
      submitting: false,
      form: {
        subject: '',
        priority: 'normal',
        description: ''
      },
      replyBody: '',
      replying: false
    }
  },
  mounted() {
    this.loadTickets()
  },
  methods: {
    async loadTickets() {
      this.loading = true
      this.error = ''
      try {
        const { data } = await axios.get('/api/driver/support/tickets', {
          params: { status: this.statusFilter },
          withCredentials: true
        })
        this.tickets = Array.isArray(data?.tickets) ? data.tickets : []
        if (this.tickets.length) {
          this.selectedTicket = this.tickets[0]
        } else {
          this.selectedTicket = null
        }
      } catch (error) {
        console.error('Failed to load tickets', error)
        this.error = error.response?.data?.message || 'Failed to load tickets'
      } finally {
        this.loading = false
      }
    },
    selectTicket(ticket) {
      this.selectedTicket = ticket
      this.replyBody = ''
    },
    closeCreateModal() {
      this.showCreateModal = false
      this.form = { subject: '', priority: 'normal', description: '' }
    },
    async submitTicket() {
      if (!this.form.subject || !this.form.description) return
      this.submitting = true
      try {
        const { data } = await axios.post('/api/driver/support/tickets', this.form, { withCredentials: true })
        this.tickets.unshift(data.ticket)
        this.selectTicket(data.ticket)
        this.closeCreateModal()
      } catch (error) {
        console.error('Failed to create ticket', error)
        alert(error.response?.data?.message || 'Failed to create ticket')
      } finally {
        this.submitting = false
      }
    },
    async sendReply() {
      if (!this.selectedTicket || !this.replyBody) return
      this.replying = true
      try {
        const { data } = await axios.post(
          `/api/driver/support/tickets/${this.selectedTicket.id}/comment`,
          { body: this.replyBody },
          { withCredentials: true }
        )
        this.selectedTicket = data.ticket
        const idx = this.tickets.findIndex((t) => t.id === data.ticket.id)
        if (idx !== -1) {
          this.tickets.splice(idx, 1, data.ticket)
        }
        this.replyBody = ''
      } catch (error) {
        console.error('Failed to send reply', error)
        alert(error.response?.data?.message || 'Failed to send reply')
      } finally {
        this.replying = false
      }
    },
    statusPill(status) {
      switch (status) {
        case 'open':
          return 'bg-admin-forest/10 text-admin-forest'
        case 'pending':
          return 'bg-blue-100 text-blue-700'
        case 'resolved':
          return 'bg-emerald-100 text-emerald-700'
        case 'closed':
          return 'bg-slate-200 text-slate-700'
        default:
          return 'bg-slate-100 text-slate-600'
      }
    },
    formatDate(value) {
      if (!value) return '—'
      const parsed = new Date(value)
      return Number.isNaN(parsed.getTime()) ? '—' : parsed.toLocaleString()
    }
  }
}
</script>
