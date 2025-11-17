<template>
  <SalesLayout pageTitle="Raised Tickets" pageDescription="Track vendor, partner, and client requests in one place">
    <div class="space-y-8">
      <section class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 flex-1">
          <article
            v-for="card in statCards"
            :key="card.label"
            class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex items-start justify-between"
          >
            <div>
              <p class="text-xs uppercase tracking-wide text-slate-500">{{ card.label }}</p>
              <p class="mt-2 text-3xl font-semibold text-slate-900">{{ formatNumber(card.value) }}</p>
              <p class="text-xs text-slate-500 mt-1">{{ card.helper }}</p>
            </div>
            <div :class="['p-3 rounded-xl', card.accent]">
              <component :is="card.icon" class="w-6 h-6" />
            </div>
          </article>
        </div>
        <button
          @click="openCreateModal"
          class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 text-white px-5 py-3 text-sm font-semibold shadow hover:bg-indigo-500"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6" />
          </svg>
          New Ticket
        </button>
      </section>

      <section class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm space-y-4">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
          <div class="relative flex-1">
            <input
              v-model="filters.search"
              @keyup.enter="applyFilters"
              type="search"
              placeholder="Search subject, requester name or email"
              class="w-full rounded-2xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
            />
            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
            </svg>
          </div>
          <div class="flex flex-wrap gap-2">
            <select v-model="filters.status" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" @change="applyFilters">
              <option value="all">Status: All</option>
              <option value="open">Open</option>
              <option value="in_progress">In progress</option>
              <option value="resolved">Resolved</option>
              <option value="closed">Closed</option>
            </select>
            <select v-model="filters.priority" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" @change="applyFilters">
              <option value="all">Priority: All</option>
              <option value="low">Low</option>
              <option value="normal">Normal</option>
              <option value="high">High</option>
              <option value="urgent">Urgent</option>
            </select>
            <select v-model="filters.requester_type" class="rounded-2xl border border-slate-200 px-3 py-2 text-sm" @change="applyFilters">
              <option value="all">Requester: All</option>
              <option value="vendor">Vendor</option>
              <option value="partner">Partner</option>
              <option value="client">Client</option>
              <option value="other">Other</option>
            </select>
            <button
              @click="resetFilters"
              class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50"
            >
              Reset
            </button>
          </div>
        </div>
      </section>

      <section class="bg-white border border-slate-200 rounded-2xl shadow-sm">
        <div class="p-5 border-b border-slate-100 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <p class="text-sm font-semibold text-slate-900">Ticket queue</p>
            <p class="text-xs text-slate-500">Page {{ pagination.page }} of {{ pagination.lastPage }}</p>
          </div>
          <p class="text-xs text-slate-500">{{ formatNumber(pagination.total) }} total tickets</p>
        </div>
        <div v-if="loading" class="p-10 text-center text-slate-500 text-sm">Loading tickets…</div>
        <div v-else class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
              <tr>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Ticket</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Requester</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Priority</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Status</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Created</th>
                <th class="px-4 py-3 text-left font-semibold text-slate-500 uppercase text-xs">Conversation</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="ticket in tickets" :key="ticket.id" class="hover:bg-slate-50 transition-colors">
                <td class="px-4 py-3">
                  <p class="font-semibold text-slate-900">{{ ticket.subject }}</p>
                  <p class="text-xs text-slate-500 truncate max-w-xs">{{ ticket.description }}</p>
                </td>
                <td class="px-4 py-3 text-slate-600">
                  <p class="font-medium text-slate-900">{{ ticket.requester_name || 'Unknown' }}</p>
                  <p class="text-xs">{{ requesterLabel(ticket) }}</p>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold" :class="priorityBadgeClass(ticket.priority)">
                    {{ priorityLabel(ticket.priority) }}
                  </span>
                </td>
                <td class="px-4 py-3">
                  <select
                    v-model="ticket.status"
                    class="rounded-xl border border-slate-200 px-2 py-1 text-xs font-semibold"
                    @change="updateTicketStatus(ticket)"
                  >
                    <option value="open">Open</option>
                    <option value="in_progress">In progress</option>
                    <option value="resolved">Resolved</option>
                    <option value="closed">Closed</option>
                  </select>
                </td>
                <td class="px-4 py-3 text-slate-600">{{ formatDate(ticket.created_at) }}</td>
                <td class="px-4 py-3">
                  <button
                    class="px-3 py-1.5 rounded-full border border-slate-200 text-xs font-semibold text-slate-600 hover:border-indigo-300 hover:text-indigo-600 flex items-center gap-2"
                    @click="openTicketDetails(ticket)"
                  >
                    <span class="text-slate-400">{{ ticket.ticket_number || ('#' + ticket.id) }}</span>
                    View thread
                  </button>
                </td>
              </tr>
              <tr v-if="!tickets.length">
                <td colspan="6" class="px-4 py-10 text-center text-slate-500">No tickets found for this view.</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="p-4 border-t border-slate-100 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
          <div class="text-xs text-slate-500">
            Showing {{ tickets.length }} of {{ formatNumber(pagination.total) }} tickets
          </div>
          <div class="flex gap-2">
            <button
              @click="changePage(pagination.page - 1)"
              :disabled="pagination.page === 1"
              class="px-3 py-1.5 rounded-lg border text-sm font-medium"
              :class="pagination.page === 1 ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'border-slate-200 text-slate-700 hover:bg-slate-50'"
            >
              Prev
            </button>
            <button
              @click="changePage(pagination.page + 1)"
              :disabled="pagination.page === pagination.lastPage"
              class="px-3 py-1.5 rounded-lg border text-sm font-medium"
              :class="pagination.page === pagination.lastPage ? 'bg-slate-100 text-slate-400 cursor-not-allowed' : 'border-slate-200 text-slate-700 hover:bg-slate-50'"
            >
              Next
            </button>
          </div>
        </div>
      </section>
    </div>

    <transition name="fade">
      <div
        v-if="showCreateModal"
        class="fixed inset-0 z-50 bg-black/40 px-4 py-6 overflow-y-auto"
      >
        <div class="w-full max-w-2xl mx-auto rounded-2xl bg-white shadow-2xl flex flex-col">
          <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 sticky top-0 bg-white rounded-t-2xl">
            <div>
              <p class="text-sm uppercase tracking-wide text-slate-500">New ticket</p>
              <h3 class="text-xl font-semibold text-slate-900">Log issue</h3>
            </div>
            <button class="text-slate-400 hover:text-slate-600" @click="closeCreateModal">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="px-6 py-5 space-y-5 overflow-y-auto" style="max-height: 70vh">
            <div v-if="formErrors" class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-700">
              {{ formErrors }}
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Subject
                <input v-model="form.subject" type="text" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" />
              </label>
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Priority
                <select v-model="form.priority" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                  <option value="low">Low</option>
                  <option value="normal">Normal</option>
                  <option value="high">High</option>
                  <option value="urgent">Urgent</option>
                </select>
              </label>
            </div>
            <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
              Description
              <textarea
                v-model="form.description"
                rows="4"
                class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
              ></textarea>
            </label>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Requester type
                <select v-model="form.requester_type" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                  <option value="vendor">Vendor</option>
                  <option value="partner">Partner</option>
                  <option value="client">Client</option>
                  <option value="other">Other</option>
                </select>
              </label>
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Vendor (optional)
                <select v-model="form.vendor_id" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" :disabled="form.requester_type !== 'vendor'">
                  <option value="">Select vendor</option>
                  <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">{{ vendor.business_name }}</option>
                </select>
              </label>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Requester name
                <input v-model="form.requester_name" type="text" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" />
              </label>
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Requester email
                <input v-model="form.requester_email" type="email" class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" />
              </label>
            </div>
          </div>
          <div class="flex items-center justify-between border-t border-slate-100 px-6 py-4">
            <p class="text-xs text-slate-500">Raised tickets created here are tracked by the sales success team.</p>
            <div class="flex gap-2">
              <button class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50" @click="closeCreateModal">
                Cancel
              </button>
              <button
                class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold shadow hover:bg-indigo-500 disabled:opacity-60"
                :disabled="submitting || !isFormValid"
                @click="submitTicket"
              >
                {{ submitting ? 'Saving…' : 'Create ticket' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <transition name="slide-fade">
      <div
        v-if="selectedTicket"
        class="fixed inset-0 z-40 bg-black/40 px-4 py-6 overflow-y-auto"
      >
        <div class="w-full max-w-3xl mx-auto rounded-2xl bg-white shadow-2xl flex flex-col">
          <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 sticky top-0 bg-white rounded-t-2xl">
            <div>
              <p class="text-xs uppercase tracking-wide text-slate-500">Ticket thread</p>
              <h3 class="text-xl font-semibold text-slate-900">{{ selectedTicket.subject }}</h3>
              <p class="text-xs text-slate-500 mt-1">
                {{ requesterLabel(selectedTicket) }} • {{ priorityLabel(selectedTicket.priority) }} priority
              </p>
            </div>
            <button class="text-slate-400 hover:text-slate-600" @click="closeTicketDetails">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          <div class="px-6 py-5 space-y-5 overflow-y-auto" style="max-height: 60vh">
            <div class="flex items-center gap-3 text-sm">
              <label class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                Status
                <select v-model="detailStatus" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold" @change="detailStatusChanged">
                  <option value="open">Open</option>
                  <option value="in_progress">In progress</option>
                  <option value="resolved">Resolved</option>
                  <option value="closed">Closed</option>
                </select>
              </label>
              <span class="text-xs text-slate-400">Created {{ formatDate(selectedTicket.created_at) }}</span>
            </div>
            <div class="space-y-4">
              <article
                v-for="comment in comments"
                :key="comment.id"
                class="rounded-2xl border border-slate-200 p-4"
              >
                <div class="flex items-center justify-between text-xs text-slate-500">
                  <div class="font-semibold text-slate-900">
                    {{ comment.author_name || comment.author?.name || 'Sales' }}
                    <span class="text-slate-400">• {{ comment.author_role || 'sales' }}</span>
                  </div>
                  <span>{{ formatDateTime(comment.created_at) }}</span>
                </div>
                <p class="text-sm text-slate-700 mt-2 whitespace-pre-line">{{ comment.body }}</p>
                <div v-if="comment.screenshot_url" class="mt-3">
                  <a :href="comment.screenshot_url" target="_blank" class="inline-flex flex-col gap-2">
                    <img :src="comment.screenshot_url" alt="Attachment" class="max-h-40 rounded-xl border border-slate-200 object-cover" />
                    <span class="text-xs text-indigo-600">Open attachment</span>
                  </a>
                </div>
              </article>
              <p v-if="!comments.length" class="text-sm text-slate-500 text-center py-4">
                No conversation yet. Add the first update below.
              </p>
            </div>
          </div>
          <div class="flex flex-col gap-3 border-t border-slate-100 px-6 py-4">
            <textarea
              v-model="newComment"
              rows="3"
              class="rounded-2xl border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
              placeholder="Add an update or note..."
            ></textarea>
            <div class="flex flex-wrap items-center gap-3">
              <button
                type="button"
                class="px-3 py-1.5 rounded-full border border-slate-200 text-xs font-semibold text-slate-600 hover:border-indigo-300 hover:text-indigo-600"
                @click="$refs.ticketFileInput?.click()"
              >
                Attach screenshot
              </button>
              <input ref="ticketFileInput" type="file" accept="image/*" class="hidden" @change="onCommentFileChange">
              <div v-if="commentPreview" class="flex items-center gap-2 text-xs text-slate-500">
                <img :src="commentPreview" alt="Preview" class="h-12 w-12 rounded-lg object-cover border border-slate-200">
                <button type="button" class="text-rose-600" @click="removeCommentAttachment">Remove</button>
              </div>
            </div>
            <div class="flex items-center justify-between">
              <p class="text-xs text-slate-500">Comments are visible to the sales team.</p>
              <div class="flex gap-2">
                <button
                  class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                  @click="closeTicketDetails"
                >
                  Close
                </button>
                <button
                  class="px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold shadow hover:bg-indigo-500 disabled:opacity-60"
                  :disabled="commentSubmitting || !newComment.trim()"
                  @click="submitComment"
                >
                  {{ commentSubmitting ? 'Sending…' : 'Send update' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import { ClipboardDocumentListIcon, ExclamationTriangleIcon, CheckCircleIcon, BoltIcon } from '@heroicons/vue/24/outline'
import SalesLayout from './SalesLayout.vue'

const defaultSummary = () => ({
  total: 0,
  open: 0,
  in_progress: 0,
  resolved: 0,
  urgent: 0,
})

export default {
  name: 'SalesTicketsBoard',
  components: { SalesLayout, ClipboardDocumentListIcon, ExclamationTriangleIcon, CheckCircleIcon, BoltIcon },
  data() {
    return {
      tickets: [],
      loading: false,
      filters: { status: 'all', priority: 'all', requester_type: 'all', search: '' },
      pagination: { page: 1, perPage: 15, lastPage: 1, total: 0 },
      summary: defaultSummary(),
      showCreateModal: false,
      form: {
        subject: '',
        description: '',
        priority: 'normal',
        requester_type: 'vendor',
        requester_name: '',
        requester_email: '',
        vendor_id: '',
      },
      submitting: false,
      formErrors: '',
      vendors: [],
      selectedTicket: null,
      comments: [],
      commentsLoading: false,
      newComment: '',
      commentSubmitting: false,
      detailStatus: 'open',
      commentFile: null,
      commentPreview: '',
    }
  },
  computed: {
    statCards() {
      return [
        {
          label: 'Open tickets',
          value: this.summary.open,
          helper: 'Unassigned or awaiting review',
          icon: ClipboardDocumentListIcon,
          accent: 'bg-amber-50 text-amber-600',
        },
        {
          label: 'In progress',
          value: this.summary.in_progress,
          helper: 'Assigned to sales reps',
          icon: BoltIcon,
          accent: 'bg-indigo-50 text-indigo-600',
        },
        {
          label: 'Resolved',
          value: this.summary.resolved,
          helper: 'Closed in the last cycle',
          icon: CheckCircleIcon,
          accent: 'bg-emerald-50 text-emerald-600',
        },
        {
          label: 'Urgent',
          value: this.summary.urgent,
          helper: 'Need immediate action',
          icon: ExclamationTriangleIcon,
          accent: 'bg-rose-50 text-rose-600',
        },
      ]
    },
    isFormValid() {
      return Boolean(this.form.subject.trim() && this.form.description.trim())
    },
  },
  watch: {
    'form.requester_type'(value) {
      if (value !== 'vendor') {
        this.form.vendor_id = ''
      }
    },
  },
  mounted() {
    this.fetchTickets()
    this.loadVendors()
  },
  methods: {
    async fetchTickets() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/tickets', {
          params: {
            page: this.pagination.page,
            per_page: this.pagination.perPage,
            status: this.filters.status !== 'all' ? this.filters.status : undefined,
            priority: this.filters.priority !== 'all' ? this.filters.priority : undefined,
            requester_type: this.filters.requester_type !== 'all' ? this.filters.requester_type : undefined,
            search: this.filters.search || undefined,
          },
          withCredentials: true,
        })
        const payload = data.tickets || {}
        this.tickets = payload.data || []
        this.pagination.lastPage = payload.last_page || 1
        this.pagination.total = payload.total || this.tickets.length
        this.summary = data.summary || defaultSummary()
      } catch (error) {
        console.error('Failed to load tickets', error)
        this.tickets = []
        this.summary = defaultSummary()
      } finally {
        this.loading = false
      }
    },
    openTicketDetails(ticket) {
      this.selectedTicket = { ...ticket }
      this.detailStatus = ticket.status
      this.newComment = ''
      this.comments = []
      this.loadComments(ticket.id)
    },
    closeTicketDetails() {
      if (this.commentSubmitting) return
      this.selectedTicket = null
      this.comments = []
      this.newComment = ''
      this.commentFile = null
      this.commentPreview = ''
    },
    async loadComments(ticketId) {
      this.commentsLoading = true
      try {
        const { data } = await axios.get(`/api/sales/tickets/${ticketId}/comments`, { withCredentials: true })
        this.comments = data.comments || []
      } catch (error) {
        console.error('Failed to load comments', error)
        this.comments = []
      } finally {
        this.commentsLoading = false
      }
    },
    async submitComment() {
      if (!this.selectedTicket || !this.newComment.trim()) return
      this.commentSubmitting = true
      try {
        const formData = new FormData()
        formData.append('body', this.newComment.trim())
        if (this.commentFile) {
          formData.append('screenshot', this.commentFile)
        }
        await axios.post(
          `/api/sales/tickets/${this.selectedTicket.id}/comments`,
          formData,
          {
            withCredentials: true,
            headers: { 'Content-Type': 'multipart/form-data' },
          }
        )
        this.newComment = ''
        this.commentFile = null
        this.commentPreview = ''
        await this.loadComments(this.selectedTicket.id)
      } catch (error) {
        console.error('Failed to add comment', error)
      } finally {
        this.commentSubmitting = false
      }
    },
    async detailStatusChanged() {
      if (!this.selectedTicket) return
      try {
        await axios.put(`/api/sales/tickets/${this.selectedTicket.id}`, { status: this.detailStatus }, { withCredentials: true })
        this.selectedTicket.status = this.detailStatus
        this.fetchTickets()
      } catch (error) {
        console.error('Failed to change status', error)
      }
    },
    async loadVendors() {
      try {
        const { data } = await axios.get('/api/sales/vendors-simple', { params: { limit: 200 }, withCredentials: true })
        this.vendors = data.vendors || []
      } catch (error) {
        console.error('Failed to load vendors', error)
        this.vendors = []
      }
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchTickets()
    },
    applyFilters() {
      this.pagination.page = 1
      this.fetchTickets()
    },
    resetFilters() {
      this.filters = { status: 'all', priority: 'all', requester_type: 'all', search: '' }
      this.applyFilters()
    },
    openCreateModal() {
      this.showCreateModal = true
      this.formErrors = ''
    },
    closeCreateModal() {
      if (this.submitting) return
      this.showCreateModal = false
      this.resetForm()
    },
    resetForm() {
      this.form = {
        subject: '',
        description: '',
        priority: 'normal',
        requester_type: 'vendor',
        requester_name: '',
        requester_email: '',
        vendor_id: '',
      }
      this.formErrors = ''
    },
    async submitTicket() {
      if (!this.isFormValid || this.submitting) return
      this.submitting = true
      this.formErrors = ''
      try {
        const payload = {
          subject: this.form.subject.trim(),
          description: this.form.description.trim(),
          priority: this.form.priority,
          requester_type: this.form.requester_type,
          requester_name: this.form.requester_name || undefined,
          requester_email: this.form.requester_email || undefined,
          vendor_id: this.form.requester_type === 'vendor' && this.form.vendor_id ? this.form.vendor_id : undefined,
        }
        await axios.post('/api/sales/tickets', payload, { withCredentials: true })
        this.closeCreateModal()
        this.fetchTickets()
      } catch (error) {
        console.error('Failed to create ticket', error)
        this.formErrors = error?.response?.data?.message || 'Unable to create ticket.'
      } finally {
        this.submitting = false
      }
    },
    async updateTicketStatus(ticket) {
      try {
        await axios.put(`/api/sales/tickets/${ticket.id}`, { status: ticket.status }, { withCredentials: true })
        this.fetchTickets()
        if (this.selectedTicket && this.selectedTicket.id === ticket.id) {
          this.detailStatus = ticket.status
          this.selectedTicket.status = ticket.status
        }
      } catch (error) {
        console.error('Failed to update ticket', error)
        this.fetchTickets()
      }
    },
    requesterLabel(ticket) {
      const type = (ticket.requester_type || '').toLowerCase()
      const email = ticket.requester_email ? ` • ${ticket.requester_email}` : ''
      if (type === 'vendor') return `Vendor${email}`
      if (type === 'partner') return `Partner${email}`
      if (type === 'client') return `Client${email}`
      return `Other${email}`
    },
    priorityLabel(priority) {
      const map = { low: 'Low', normal: 'Normal', high: 'High', urgent: 'Urgent' }
      return map[String(priority || '').toLowerCase()] || 'Normal'
    },
    priorityBadgeClass(priority) {
      const key = String(priority || '').toLowerCase()
      if (key === 'urgent') return 'bg-rose-100 text-rose-700'
      if (key === 'high') return 'bg-amber-100 text-amber-700'
      if (key === 'low') return 'bg-slate-100 text-slate-600'
      return 'bg-indigo-100 text-indigo-700'
    },
    formatNumber(value) {
      return Number(value || 0).toLocaleString()
    },
    formatDate(value) {
      if (!value) return '—'
      const d = new Date(value)
      return Number.isNaN(d.getTime()) ? '—' : d.toLocaleDateString()
    },
    formatDateTime(value) {
      if (!value) return '—'
      const d = new Date(value)
      if (Number.isNaN(d.getTime())) return '—'
      return d.toLocaleString()
    },
    onCommentFileChange(event) {
      const file = event.target.files[0]
      if (!file) {
        this.commentFile = null
        this.commentPreview = ''
        return
      }
      this.commentFile = file
      this.commentPreview = URL.createObjectURL(file)
    },
    removeCommentAttachment() {
      this.commentFile = null
      if (this.commentPreview) {
        URL.revokeObjectURL(this.commentPreview)
      }
      this.commentPreview = ''
      if (this.$refs.ticketFileInput) {
        this.$refs.ticketFileInput.value = ''
      }
    },
  },
}
</script>
