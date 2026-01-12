
<template>
  <AdminLayout
    page-title="Ticket Management"
    page-description="Create and manage nightlife tickets and seating"
    active-page="Ticket Management"
    @page-changed="() => {}"
  >
    <div class="space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="text-xl font-semibold text-gray-900">Tickets</h2>
          <p class="text-sm text-gray-600">Manage GA and seat-map tickets. Seats live inside the ticket modal.</p>
        </div>
        <div class="flex gap-2">
          <button @click="openTicketModal()" class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-admin-green to-admin-forest px-4 py-2 text-sm font-semibold text-white shadow-sm hover:from-admin-forest hover:to-admin-black">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Create Ticket
          </button>
          <button @click="loadTickets()" class="inline-flex items-center gap-2 rounded-xl border border-admin-forest/30 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582M20 20v-5h-.581M5.5 9A7.5 7.5 0 0118 9m.5 6a7.5 7.5 0 01-12.5 0" /></svg>
            Refresh
          </button>
        </div>
      </div>
      <div class="flex flex-wrap items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3">
        <div class="relative w-full sm:w-72">
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10 18a8 8 0 100-16 8 8 0 000 16z" /></svg>
          </div>
          <input v-model="filters.search" type="search" placeholder="Search tickets..." class="w-full rounded-xl border border-gray-200 bg-gray-50 pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green focus:bg-white transition" />
        </div>
        <div class="flex items-center gap-2">
          <label class="text-xs text-gray-500">Seat mode</label>
          <select v-model="filters.seat_mode" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green">
            <option value="">All</option>
            <option value="ga">General Admission</option>
            <option value="seatmap">Seat Map</option>
          </select>
        </div>
        <div class="flex items-center gap-2">
          <label class="text-xs text-gray-500">Status</label>
          <select v-model="filters.status" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-admin-green">
            <option value="">All</option>
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="archived">Archived</option>
          </select>
        </div>
        <button v-if="filters.search || filters.seat_mode || filters.status" @click="clearFilters" class="text-xs text-admin-green hover:text-admin-forest underline">Clear filters</button>
      </div>
      <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:p-6">
          <div v-if="loading" class="text-center py-6">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-admin-green mx-auto"></div>
            <p class="mt-2 text-gray-500">Loading tickets...</p>
          </div>
          <div v-else>
            <div v-if="tickets.data && tickets.data.length" class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Ticket</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mode</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Price / Qty</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Event</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="ticket in tickets.data" :key="ticket.id">
                    <td class="px-4 py-3">
                      <div class="text-sm font-semibold text-gray-900">{{ ticket.ticket_name || ticket.name || `Ticket #${ticket.id}` }}</div>
                      <div class="text-xs text-gray-500">{{ ticket.description }}</div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900">
                      <span class="uppercase text-xs font-semibold px-2 py-1 rounded-full ring-1" :class="ticket.seat_mode === 'seatmap' ? 'bg-admin-forest/10 text-admin-forest ring-admin-forest/20' : 'bg-admin-green/10 text-admin-green ring-admin-green/20'">
                        {{ ticket.seat_mode || 'ga' }}
                      </span>
                      <div class="text-[11px] text-gray-500 mt-1">{{ ticket.ticket_class || 'N/A' }}</div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 space-y-1">
                      <div>{{ (ticket.currency || 'RWF').toUpperCase() }} {{ formatCurrency(ticket.price || 0) }}</div>
                      <div class="text-xs text-gray-500">Qty: {{ ticket.quantity_available ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 space-y-1">
                      <div>{{ ticket.event_date || 'N/A' }}</div>
                      <div class="text-xs text-gray-500">{{ ticket.event_start_time || 'N/A' }} - {{ ticket.event_end_time || 'N/A' }}</div>
                      <div class="text-xs text-gray-500">{{ ticket.venue_name || 'N/A' }}</div>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900">
                      <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-3">
                          <span :class="statusChipClass(ticket.status || 'draft')" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                            {{ statusLabel(ticket.status || 'draft') }}
                          </span>
                          <select
                            class="rounded border border-gray-200 px-2 py-1 text-xs font-medium text-gray-700 focus:outline-none focus:ring-2 focus:ring-admin-green"
                            :value="ticket.status || 'draft'"
                            @change="changeTicketStatus(ticket, $event.target.value)"
                          >
                            <option v-for="status in statusOptions" :key="status" :value="status">{{ statusLabel(status) }}</option>
                          </select>
                        </div>
                        <div class="text-xs text-gray-500">{{ ticket.is_refundable ? 'Refundable' : 'Non-refundable' }}</div>
                      </div>
                    </td>
                    <td class="px-4 py-3 text-right space-x-3 text-sm">
                      <button @click="editTicket(ticket)" class="text-admin-green hover:text-admin-forest">Edit</button>
                      <button @click="deleteTicket(ticket)" class="text-red-600 hover:text-red-800">Delete</button>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-else class="py-8 text-center text-gray-500">
              <p>No tickets found. Create one to get started.</p>
            </div>

            <div v-if="tickets.last_page" class="mt-4 flex items-center justify-between">
              <div class="text-sm text-gray-600">Page {{ tickets.current_page }} of {{ tickets.last_page }}</div>
              <div class="space-x-2">
                <button :disabled="tickets.current_page <= 1" @click="fetchTicketsPage(tickets.current_page - 1)" class="rounded-md bg-gray-200 px-3 py-1.5 text-sm font-medium text-gray-700 disabled:opacity-50">Prev</button>
                <button :disabled="tickets.current_page >= tickets.last_page" @click="fetchTicketsPage(tickets.current_page + 1)" class="rounded-md bg-gray-200 px-3 py-1.5 text-sm font-medium text-gray-700 disabled:opacity-50">Next</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <transition name="fade">
      <div v-if="ticketModal.open" class="fixed inset-0 z-50 flex items-center justify-center px-4 py-6">
        <div class="absolute inset-0 bg-black/60" @click="closeTicketModal"></div>
          <div class="relative w-full max-w-6xl max-h-[calc(100vh-48px)] overflow-hidden rounded-3xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
              <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ ticketForm.id ? 'Update Ticket' : 'Create Ticket' }}</h3>
                <p class="text-sm text-gray-500">GA or Seat Map; seats managed below when Seat Map is chosen.</p>
              </div>
              <button @click="closeTicketModal" class="rounded-full p-2 text-gray-500 hover:bg-gray-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
              </button>
            </div>
            <div v-if="hasTicketErrors" class="border-b border-red-100 bg-red-50 px-6 py-3 text-xs text-red-700">
              <p class="font-semibold">Please fix the following:</p>
              <ul class="list-disc pl-4 space-y-1">
                <li v-for="(messages, field) in ticketModal.errors" :key="field">{{ messages[0] }}</li>
              </ul>
            </div>

            <div class="max-h-[calc(100vh-160px)] overflow-y-auto px-6 py-4 space-y-4">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-xs uppercase text-gray-500">Ticket Name</label>
                <input v-model="ticketForm.ticket_name" class="w-full rounded border border-gray-200 px-3 py-2" />
                <p v-if="fieldError('ticket_name')" class="mt-1 text-[11px] text-red-600">{{ fieldError('ticket_name') }}</p>
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Seat Mode</label>
                <select v-model="ticketForm.seat_mode" class="w-full rounded border border-gray-200 px-3 py-2">
                  <option value="ga">General Admission</option>
                  <option value="seatmap">Seat Map</option>
                </select>
              </div>
              <div v-if="ticketForm.seat_mode !== 'seatmap'">
                <label class="text-xs uppercase text-gray-500">Price *</label>
                <input v-model="ticketForm.price" type="number" step="0.01" class="w-full rounded border border-gray-200 px-3 py-2" />
                <p v-if="fieldError('price')" class="mt-1 text-[11px] text-red-600">{{ fieldError('price') }}</p>
              </div>
              <div v-else class="text-xs text-gray-600">
                <label class="text-xs uppercase text-gray-500 block">Price</label>
                <p class="mt-1">Seat map mode: price per seat, base price not required.</p>
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Currency</label>
                <input v-model="ticketForm.currency" class="w-full rounded border border-gray-200 px-3 py-2" />
                <p v-if="fieldError('currency')" class="mt-1 text-[11px] text-red-600">{{ fieldError('currency') }}</p>
              </div>
              <div v-if="ticketForm.seat_mode !== 'seatmap'">
                <label class="text-xs uppercase text-gray-500">Quantity</label>
                <input v-model="ticketForm.quantity_available" type="number" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div v-if="ticketForm.seat_mode !== 'seatmap'">
                <label class="text-xs uppercase text-gray-500">Ticket Class</label>
                <input v-model="ticketForm.ticket_class" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Fee</label>
                <input v-model="ticketForm.fee" type="number" step="0.01" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Max per user</label>
                <input v-model="ticketForm.max_per_user" type="number" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
            </div>

            <div>
              <label class="text-xs uppercase text-gray-500">Description</label>
              <textarea v-model="ticketForm.description" rows="2" class="w-full rounded border border-gray-200 px-3 py-2"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-xs uppercase text-gray-500">Event Date</label>
                <input v-model="ticketForm.event_date" type="date" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div class="grid grid-cols-2 gap-2">
                <div>
                  <label class="text-xs uppercase text-gray-500">Start Time</label>
                  <input v-model="ticketForm.event_start_time" type="time" class="w-full rounded border border-gray-200 px-3 py-2" />
                </div>
                <div>
                  <label class="text-xs uppercase text-gray-500">End Time</label>
                  <input v-model="ticketForm.event_end_time" type="time" class="w-full rounded border border-gray-200 px-3 py-2" />
                </div>
              </div>
              <div class="grid grid-cols-2 gap-2">
                <div>
                  <label class="text-xs uppercase text-gray-500">Entry Start</label>
                  <input v-model="ticketForm.entry_start_time" type="time" class="w-full rounded border border-gray-200 px-3 py-2" />
                </div>
                <div>
                  <label class="text-xs uppercase text-gray-500">Entry End</label>
                  <input v-model="ticketForm.entry_end_time" type="time" class="w-full rounded border border-gray-200 px-3 py-2" />
                </div>
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Venue Name</label>
                <input v-model="ticketForm.venue_name" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Address</label>
                <input v-model="ticketForm.address" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div class="grid grid-cols-2 gap-2">
                <div>
                  <label class="text-xs uppercase text-gray-500">Latitude</label>
                  <input v-model="ticketForm.latitude" type="number" step="0.000001" class="w-full rounded border border-gray-200 px-3 py-2" />
                </div>
                <div>
                  <label class="text-xs uppercase text-gray-500">Longitude</label>
                  <input v-model="ticketForm.longitude" type="number" step="0.000001" class="w-full rounded border border-gray-200 px-3 py-2" />
                </div>
              </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-xs uppercase text-gray-500">Table Number</label>
                <input v-model="ticketForm.table_number" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Number of Seats</label>
                <input v-model="ticketForm.number_of_seats" type="number" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div v-if="ticketForm.seat_mode !== 'seatmap'">
                <label class="text-xs uppercase text-gray-500">Table Zone</label>
                <input v-model="ticketForm.table_zone" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div v-if="ticketForm.seat_mode !== 'seatmap'">
                <label class="text-xs uppercase text-gray-500">Perks (comma separated)</label>
                <input v-model="ticketForm.perks" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Ticket Image URL</label>
                <input v-model="ticketForm.ticket_image" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Event Banner URL</label>
                <input v-model="ticketForm.event_banner" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Event Video URL</label>
                <input v-model="ticketForm.event_video_url" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
              <div>
                <label class="text-xs uppercase text-gray-500">Status</label>
                <input v-model="ticketForm.status" class="w-full rounded border border-gray-200 px-3 py-2" />
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="flex items-center gap-3">
                <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" v-model="ticketForm.is_vip_table" class="rounded border-gray-300" />VIP Table</label>
                <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" v-model="ticketForm.includes_bottles" class="rounded border-gray-300" />Includes bottles</label>
                <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" v-model="ticketForm.is_refundable" class="rounded border-gray-300" />Refundable</label>
              </div>
              <div class="flex items-center gap-3">
                <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" v-model="ticketForm.notify_event_update" class="rounded border-gray-300" />Notify updates</label>
                <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" v-model="ticketForm.notify_cancellation" class="rounded border-gray-300" />Notify cancellation</label>
                <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" v-model="ticketForm.notify_reminder_sent" class="rounded border-gray-300" />Send reminders</label>
              </div>
            </div>

            <div>
              <label class="text-xs uppercase text-gray-500">Refund Policy</label>
              <textarea v-model="ticketForm.refund_policy" rows="2" class="w-full rounded border border-gray-200 px-3 py-2"></textarea>
            </div>

            <div v-if="ticketForm.seat_mode === 'seatmap'" class="rounded-xl border border-dashed border-indigo-200 bg-indigo-50 p-3">
              <div class="flex flex-wrap items-center gap-3 mb-2">
                <div>
                  <p class="text-xs uppercase text-gray-600">Seat map import (CSV)</p>
                  <p class="text-[11px] text-gray-600">Columns: seat_label, seat_class, seat_price, zone, row</p>
                </div>
                <div class="flex flex-wrap gap-2">
                  <input ref="seatFile" type="file" accept=".csv" class="hidden" @change="handleSeatFileChange" />
                  <button type="button" @click="$refs.seatFile.click()" class="rounded border border-gray-300 bg-white px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-50">Choose CSV</button>
                  <a href="/examples/seat_import_example.csv" download class="rounded border border-gray-300 bg-white px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-50">Download sample</a>
                  <button type="button" @click="uploadSeats" :disabled="!seatImport.file || seatImport.uploading || (!selectedTicket && !ticketForm.id)" class="rounded bg-indigo-600 px-3 py-1 text-xs font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">Import seats</button>
                </div>
              </div>
              <div v-if="seatImport.preview.length" class="mb-2 rounded border border-gray-200 bg-white">
                <div class="px-3 py-2 text-xs font-semibold text-gray-700">Preview first {{ seatImport.preview.length }} rows</div>
                <table class="min-w-full text-[11px]"><thead class="bg-gray-50"><tr><th class="px-2 py-1 text-left">Seat</th><th class="px-2 py-1 text-left">Class</th><th class="px-2 py-1 text-left">Price</th><th class="px-2 py-1 text-left">Zone</th><th class="px-2 py-1 text-left">Row</th></tr></thead><tbody><tr v-for="(row, idx) in seatImport.preview" :key="idx" class="odd:bg-gray-50"><td class="px-2 py-1">{{ row[0] }}</td><td class="px-2 py-1">{{ row[1] }}</td><td class="px-2 py-1">{{ row[2] }}</td><td class="px-2 py-1">{{ row[3] }}</td><td class="px-2 py-1">{{ row[4] }}</td></tr></tbody></table>
              </div>
              <div v-if="seatImport.errors" class="text-xs text-red-600 mb-2">{{ seatImport.errors }}</div>

              <div class="mt-3 rounded border border-gray-200 bg-white p-3 text-xs text-gray-700 space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                  <div class="text-sm font-semibold text-gray-900">Add seats manually</div>
                  <span class="text-[11px] text-gray-500">Comma-separated labels (e.g. A1,A2,A3)</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-5 gap-2">
                  <input v-model="seatForm.labels" placeholder="e.g. A1,A2,A3" class="rounded border border-gray-200 px-2 py-1" />
                  <input v-model="seatForm.seat_class" placeholder="vip / premium / standard" class="rounded border border-gray-200 px-2 py-1" />
                  <input v-model="seatForm.seat_price" placeholder="150000" class="rounded border border-gray-200 px-2 py-1" />
                  <input v-model="seatForm.zone" placeholder="Front / Main / Balcony" class="rounded border border-gray-200 px-2 py-1" />
                  <input v-model="seatForm.row" placeholder="A / B / C" class="rounded border border-gray-200 px-2 py-1" />
                </div>
                <div class="flex gap-2">
                  <button type="button" @click="addSeatsManual" class="rounded bg-indigo-600 px-3 py-1 text-xs font-semibold text-white hover:bg-indigo-700">Add seats</button>
                  <button type="button" @click="refreshSeatList" class="rounded border border-gray-200 px-3 py-1 text-xs font-semibold text-gray-700 hover:bg-gray-100" :disabled="!selectedTicket">Refresh seats</button>
                </div>
                <div v-if="seatLoading" class="text-gray-500">Loading seats...</div>
                <div v-else class="max-h-48 overflow-y-auto rounded border border-gray-200">
                  <table class="min-w-full text-[11px]"><thead class="bg-gray-50"><tr><th class="px-2 py-1 text-left">Seat</th><th class="px-2 py-1 text-left">Class</th><th class="px-2 py-1 text-left">Price</th><th class="px-2 py-1 text-left">Zone</th><th class="px-2 py-1 text-left">Row</th><th class="px-2 py-1 text-left">State</th><th class="px-2 py-1 text-right">Actions</th></tr></thead><tbody>
                      <tr><td class="px-2 py-1"><input v-model="seatInline.seat_label" placeholder="Seat label" class="w-full rounded border border-gray-200 px-2 py-1" /></td><td class="px-2 py-1"><input v-model="seatInline.seat_class" placeholder="Class" class="w-full rounded border border-gray-200 px-2 py-1" /></td><td class="px-2 py-1"><input v-model="seatInline.seat_price" placeholder="Price" class="w-full rounded border border-gray-200 px-2 py-1" /></td><td class="px-2 py-1"><input v-model="seatInline.zone" placeholder="Zone" class="w-full rounded border border-gray-200 px-2 py-1" /></td><td class="px-2 py-1"><input v-model="seatInline.row" placeholder="Row" class="w-full rounded border border-gray-200 px-2 py-1" /></td><td class="px-2 py-1 text-gray-500">-</td><td class="px-2 py-1 text-right"><button type="button" @click="addSeatInline" class="rounded border border-indigo-300 bg-indigo-50 px-3 py-1 text-[11px] font-semibold text-indigo-700 hover:bg-indigo-100">Add</button></td></tr>
                      <tr v-if="!seatDisplayList.length"><td colspan="7" class="px-2 py-3 text-center text-gray-500">No seats yet. Add manually or import a CSV.</td></tr>
                      <tr v-else v-for="seat in seatDisplayList" :key="seat.id || seat._localId || seat.seat_label" class="odd:bg-gray-50">
                        <td class="px-2 py-1">{{ seat.seat_label }}</td><td class="px-2 py-1">{{ seat.seat_class || '-' }}</td><td class="px-2 py-1">{{ seat.seat_price != null ? `${(ticketForm.currency || 'RWF').toUpperCase()} ${formatCurrency(seat.seat_price)}` : '-' }}</td><td class="px-2 py-1">{{ seat.zone || '-' }}</td><td class="px-2 py-1">{{ seat.row || '-' }}</td>
                        <td class="px-2 py-1"><span v-if="seat.is_sold" class="text-red-600 font-semibold">Sold</span><span v-else-if="seat.is_reserved" class="text-amber-600 font-semibold">Reserved</span><span v-else class="text-green-600 font-semibold">Available</span></td>
                        <td class="px-2 py-1 text-right"><div class="flex justify-end gap-2"><template v-if="seatActionsEnabled"><button v-if="!seat.is_sold && !seat.is_reserved" type="button" @click="reserveSeat(seat)" class="text-amber-600 hover:text-amber-800">Hold</button><button v-if="seat.is_reserved && !seat.is_sold" type="button" @click="releaseSeat(seat)" class="text-gray-600 hover:text-gray-800">Release</button><button v-if="!seat.is_sold" type="button" @click="markSeatSold(seat)" class="text-green-600 hover:text-green-800">Mark as sold</button><button type="button" @click="deleteSeat(seat)" class="text-red-600 hover:text-red-800">Delete</button></template><template v-else><button type="button" @click="removeLocalSeat(seat)" class="text-red-600 hover:text-red-800">Delete</button></template></div></td>
                      </tr>
                    </tbody></table>
                </div>
              </div>
            </div>
          </div>

          <div class="sticky bottom-0 flex items-center justify-end gap-3 border-t border-gray-100 px-6 py-4 bg-white">
            <button @click="closeTicketModal" class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">Cancel</button>
            <button @click="saveTicket" :disabled="ticketModal.saving" class="rounded-lg bg-indigo-600 px-6 py-2 text-sm font-semibold text-white hover:bg-indigo-700 disabled:opacity-50">{{ ticketModal.saving ? 'Saving...' : 'Save Ticket' }}</button>
          </div>
        </div>
      </div>
    </transition>
  </AdminLayout>
</template>
<script>
import axios from 'axios'
import AdminLayout from './AdminLayout.vue'

const blankTicket = () => ({
  id: null,
  ticket_name: '',
  ticket_type: 'general',
  ticket_class: 'standard',
  seat_mode: 'ga',
  description: '',
  price: '',
  fee: '',
  currency: 'RWF',
  quantity_available: '',
  max_per_user: '',
  event_date: '',
  event_start_time: '',
  event_end_time: '',
  entry_start_time: '',
  entry_end_time: '',
  venue_name: '',
  address: '',
  latitude: '',
  longitude: '',
  is_vip_table: false,
  table_number: '',
  number_of_seats: '',
  includes_bottles: false,
  table_zone: '',
  perks: '',
  ticket_image: '',
  event_banner: '',
  event_video_url: '',
  notify_event_update: false,
  notify_cancellation: false,
  notify_reminder_sent: false,
  status: 'draft',
  is_refundable: false,
  refund_policy: '',
  reel_id: null,
})

export default {
  name: 'TicketManagement',
  components: { AdminLayout },
  data() {
    return {
      tickets: { data: [], current_page: 1, last_page: 1 },
      loading: false,
      filters: { search: '', seat_mode: '', status: '' },
      ticketModal: { open: false, saving: false, errors: {} },
      ticketForm: blankTicket(),
      selectedTicket: null,
      seatList: [],
      localSeats: [],
      seatLoading: false,
      seatImport: { file: null, preview: [], errors: null, uploading: false },
      seatForm: { labels: '', seat_class: '', seat_price: '', zone: '', row: '' },
      seatInline: { seat_label: '', seat_class: '', seat_price: '', zone: '', row: '' },
      editingTicketId: null,
    }
  },
  computed: {
    seatDisplayList() {
      return this.selectedTicket ? this.seatList : this.localSeats;
    },
    seatActionsEnabled() {
      return !!this.selectedTicket?.id;
    },
    statusOptions() {
      return ['draft', 'published', 'archived'];
    },
    hasTicketErrors() {
      return !!(this.ticketModal.errors && Object.keys(this.ticketModal.errors).length);
    },
  },
  mounted() {
    this.loadTickets()
  },
  methods: {
    fieldError(field) {
      return this.ticketModal.errors?.[field]?.[0] ?? null;
    },
    formatCurrency(amount) {
      const num = Number(amount) || 0
      return num.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 })
    },
    clearFilters() {
      this.filters = { search: '', seat_mode: '', status: '' }
      this.loadTickets()
    },
    async loadTickets(page = 1) {
      this.loading = true
      try {
        const res = await axios.get('/api/admin/tickets', {
          params: {
            page,
            search: this.filters.search || undefined,
            seat_mode: this.filters.seat_mode || undefined,
            status: this.filters.status || undefined,
          },
        })
        this.tickets = res.data?.data ? res.data : (res.data || { data: [] })
      } catch (e) {
        console.error('Failed to load tickets', e)
        this.tickets = { data: [], current_page: 1, last_page: 1 }
      } finally {
        this.loading = false
      }
    },
    fetchTicketsPage(page) {
      this.loadTickets(page)
    },
    openTicketModal(ticket = null) {
      this.ticketModal = { open: true, saving: false, errors: {} }
      if (ticket) {
        this.ticketForm = { ...blankTicket(), ...ticket }
        this.selectedTicket = ticket
        if (this.ticketForm.perks && Array.isArray(this.ticketForm.perks)) {
          this.ticketForm.perks = this.ticketForm.perks.join(', ')
        }
        this.fetchTicketSeats(ticket.id)
      } else {
        this.ticketForm = { ...blankTicket() }
        this.selectedTicket = null
        this.seatList = []
        this.localSeats = []
      }
    },
    closeTicketModal() {
      this.ticketModal = { open: false, saving: false, errors: {} }
      this.ticketForm = { ...blankTicket() }
      this.selectedTicket = null
      this.seatList = []
      this.localSeats = []
    },
    async saveTicket() {
      this.ticketModal.saving = true
      this.ticketModal.errors = {}
      const payload = { ...this.ticketForm }
      payload.price = payload.seat_mode === 'seatmap' ? 0 : (payload.price === '' ? null : Number(payload.price))
      payload.fee = payload.fee === '' ? null : Number(payload.fee)
      payload.quantity_available = payload.seat_mode === 'seatmap' ? null : (payload.quantity_available === '' ? null : Number(payload.quantity_available))
      payload.max_per_user = payload.max_per_user === '' ? null : Number(payload.max_per_user)
      payload.latitude = payload.latitude === '' ? null : Number(payload.latitude)
      payload.longitude = payload.longitude === '' ? null : Number(payload.longitude)
      if (payload.seat_mode === 'seatmap') {
        payload.ticket_class = null
      }
      if (typeof payload.perks === 'string') {
        payload.perks = payload.perks.split(',').map((p) => p.trim()).filter((p) => p);
      }
      try {
        let res
        if (payload.id) {
          res = await axios.put(`/api/admin/tickets/${payload.id}`, payload, { headers: { Accept: 'application/json' } })
        } else {
          res = await axios.post('/api/admin/tickets', payload, { headers: { Accept: 'application/json' } })
        }
        const ticket = res.data?.data || res.data
        if (ticket) {
          this.selectedTicket = ticket
          if (payload.seat_mode === 'seatmap' && this.localSeats.length) {
            await this.persistBufferedSeats(ticket.id)
          }
          await this.loadTickets(this.tickets.current_page || 1)
        }
        this.closeTicketModal()
      } catch (e) {
        if (e.response?.data?.errors) {
          this.ticketModal.errors = e.response.data.errors
        }
        const msg = e.response?.data?.message || e.message || 'Failed to save ticket.'
        console.error('Ticket save failed', e.response?.data || e)
        alert(msg)
      } finally {
        this.ticketModal.saving = false
      }
    },
    async deleteTicket(ticket) {
      const ok = await window.AppConfirm?.(`Delete ticket ${ticket.ticket_name || ticket.id}?`)
      if (!ok) return
      try {
        await axios.delete(`/api/admin/tickets/${ticket.id}`)
        await this.loadTickets(this.tickets.current_page || 1)
      } catch (e) {
        alert(e.response?.data?.message || 'Failed to delete ticket.')
      }
    },
    async changeTicketStatus(ticket, status) {
      if (!ticket?.id) return
      const payload = {
        status,
        ticket_name: ticket.ticket_name || ticket.name || `Ticket #${ticket.id}`,
        price: ticket.price ?? 0,
        currency: ticket.currency || 'RWF',
        seat_mode: ticket.seat_mode || 'ga',
        ticket_class: ticket.ticket_class || 'standard',
        description: ticket.description || ticket.event_description || '',
        quantity_available: ticket.quantity_available ?? null,
        max_per_user: ticket.max_per_user ?? null,
        fee: ticket.fee ?? null,
      }
      try {
        await axios.put(`/api/admin/tickets/${ticket.id}`, payload)
        ticket.status = status
      } catch (e) {
        alert(e.response?.data?.message || 'Failed to update status.')
      }
    },
    statusLabel(status) {
      if (!status) return ''
      return status.replace(/_/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase())
    },
    statusChipClass(status) {
      const map = {
        published: 'bg-green-100 text-green-800',
        archived: 'bg-gray-100 text-gray-700',
        draft: 'bg-yellow-100 text-yellow-800'
      }
      return map[status] ?? 'bg-gray-100 text-gray-700'
    },
    editTicket(ticket) {
      this.openTicketModal(ticket)
      this.editingTicketId = ticket.id
    },
    async fetchTicketSeats(ticketId) {
      this.seatList = []
      if (!ticketId) return
      try {
        const res = await axios.get(`/api/admin/tickets/${ticketId}/seats`)
        this.seatList = res.data?.data || res.data || []
      } catch (e) {
        console.error('Failed to load ticket seats', e)
      }
    },
    handleSeatFileChange(event) {
      const file = event.target.files ? event.target.files[0] : null;
      this.seatImport.file = file || null;
      this.seatImport.errors = null;
      this.seatImport.preview = [];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = () => {
        const text = reader.result ? reader.result.toString() : '';
        const lines = text.split(/\r?\n/).filter((l) => l.trim() !== '').slice(0, 10);
        this.seatImport.preview = lines.map((line) => {
          const parts = line.split(',').map((p) => p.trim());
          while (parts.length < 5) parts.push('');
          return parts.slice(0, 5);
        });
      };
      reader.readAsText(file);
    },
    async uploadSeats() {
      if (!this.seatImport.file) {
        this.seatImport.errors = 'Select a CSV file first.'
        return
      }
      // Local import if ticket not saved yet
      if (!this.selectedTicket?.id && !this.ticketForm.id) {
        this.seatImport.errors = null
        const parseFile = () =>
          new Promise((resolve, reject) => {
            const reader = new FileReader()
            reader.onload = () => {
              try {
                const text = reader.result ? reader.result.toString() : ''
                const lines = text.split(/\r?\n/).filter((l) => l.trim() !== '')
                const rows = lines.map((line) => line.split(',').map((p) => p.trim()))
                // drop header if first row looks like headers
                const body = rows.length && rows[0][0]?.toLowerCase() === 'seat_label' ? rows.slice(1) : rows
                resolve(body)
              } catch (err) {
                reject(err)
              }
            }
            reader.onerror = reject
            reader.readAsText(this.seatImport.file)
          })
        try {
          const rows = await parseFile()
          rows.forEach((parts) => {
            while (parts.length < 5) parts.push('')
            const [label, seatClass, seatPrice, zone, row] = parts
            if (!label) return
            this.localSeats.push({
              _localId: `local-${Date.now()}-${label}-${Math.random()}`,
              seat_label: label,
              seat_class: seatClass || '',
              seat_price: seatPrice === '' ? null : Number(seatPrice),
              zone: zone || '',
              row: row || '',
              is_reserved: false,
              is_sold: false,
            })
          })
          this.seatImport.preview = []
          this.seatImport.file = null
          if (this.$refs.seatFile) this.$refs.seatFile.value = ''
          alert('Seats imported locally. Save the ticket to persist them.')
        } catch (e) {
          this.seatImport.errors = 'Failed to parse CSV for local import.'
        }
        return
      }
      this.seatImport.uploading = true
      this.seatImport.errors = null
      const fd = new FormData()
      fd.append('file', this.seatImport.file)
      try {
        await axios.post(`/api/admin/tickets/${this.selectedTicket?.id || this.ticketForm.id}/seats/import`, fd, {
          headers: { 'Content-Type': 'multipart/form-data' },
        })
        this.seatImport.preview = []
        this.seatImport.file = null
        if (this.$refs.seatFile) this.$refs.seatFile.value = ''
        await this.fetchTicketSeats(this.selectedTicket?.id || this.ticketForm.id)
        alert('Seats imported successfully.')
      } catch (e) {
        const msg = e.response?.data?.message || 'Seat import failed.'
        this.seatImport.errors = msg
      } finally {
        this.seatImport.uploading = false
      }
    },
    async addSeatsManual() {
      const labels = (this.seatForm.labels || '').split(',').map((l) => l.trim()).filter((l) => l);
      if (!labels.length) {
        this.seatImport.errors = 'Add at least one seat label.';
        return;
      }
      this.seatImport.errors = null;
      if (this.selectedTicket?.id) {
        try {
          await axios.post(`/api/admin/tickets/${this.selectedTicket.id}/seats`, {
            seat_labels: labels,
            seat_class: this.seatForm.seat_class || null,
            seat_price: this.seatForm.seat_price === '' ? null : Number(this.seatForm.seat_price),
            zone: this.seatForm.zone || null,
            row: this.seatForm.row || null,
          });
          this.seatForm = { labels: '', seat_class: '', seat_price: '', zone: '', row: '' };
          await this.fetchTicketSeats(this.selectedTicket.id);
          alert('Seats added.');
        } catch (e) {
          const msg = e.response?.data?.message || 'Failed to add seats.';
          this.seatImport.errors = msg;
        }
        return;
      }
      labels.forEach((label) => {
        this.localSeats.push({
          _localId: `local-${Date.now()}-${label}-${Math.random()}`,
          seat_label: label,
          seat_class: this.seatForm.seat_class || '',
          seat_price: this.seatForm.seat_price === '' ? null : Number(this.seatForm.seat_price),
          zone: this.seatForm.zone || '',
          row: this.seatForm.row || '',
          is_reserved: false,
          is_sold: false,
        });
      });
      this.seatForm = { labels: '', seat_class: '', seat_price: '', zone: '', row: '' };
    },
    async addSeatInline() {
      const label = (this.seatInline.seat_label || '').trim();
      if (!label) {
        this.seatImport.errors = 'Add a seat label.';
        return;
      }
      const payload = {
        seat_labels: [label],
        seat_class: this.seatInline.seat_class || null,
        seat_price: this.seatInline.seat_price === '' ? null : Number(this.seatInline.seat_price),
        zone: this.seatInline.zone || null,
        row: this.seatInline.row || null,
      };
      this.seatImport.errors = null;
      if (this.selectedTicket?.id) {
        try {
          await axios.post(`/api/admin/tickets/${this.selectedTicket.id}/seats`, payload);
          this.seatInline = { seat_label: '', seat_class: '', seat_price: '', zone: '', row: '' };
          await this.fetchTicketSeats(this.selectedTicket.id);
        } catch (e) {
          const msg = e.response?.data?.message || 'Failed to add seat.';
          this.seatImport.errors = msg;
        }
        return;
      }
      this.localSeats.push({
        _localId: `local-${Date.now()}-${label}-${Math.random()}`,
        seat_label: label,
        seat_class: this.seatInline.seat_class || '',
        seat_price: this.seatInline.seat_price === '' ? null : Number(this.seatInline.seat_price),
        zone: this.seatInline.zone || '',
        row: this.seatInline.row || '',
        is_reserved: false,
        is_sold: false,
      });
      this.seatInline = { seat_label: '', seat_class: '', seat_price: '', zone: '', row: '' };
    },
    async reserveSeat(seat) {
      if (!this.selectedTicket?.id || !seat?.id) return;
      try {
        await axios.post(`/api/admin/tickets/${this.selectedTicket.id}/seats/${seat.id}/reserve`, { minutes: 15 });
        await this.fetchTicketSeats(this.selectedTicket.id);
      } catch (e) {
        alert(e.response?.data?.message || 'Failed to hold seat.');
      }
    },
    async releaseSeat(seat) {
      if (!this.selectedTicket?.id || !seat?.id) return;
      try {
        await axios.post(`/api/admin/tickets/${this.selectedTicket.id}/seats/${seat.id}/release`);
        await this.fetchTicketSeats(this.selectedTicket.id);
      } catch (e) {
        alert(e.response?.data?.message || 'Failed to release seat.');
      }
    },
    async markSeatSold(seat) {
      if (!this.selectedTicket?.id || !seat?.id) return;
      try {
        await axios.post(`/api/admin/tickets/${this.selectedTicket.id}/seats/${seat.id}/sell`);
        await this.fetchTicketSeats(this.selectedTicket.id);
      } catch (e) {
        alert(e.response?.data?.message || 'Failed to mark seat sold.');
      }
    },
    async deleteSeat(seat) {
      if (!seat?.id || !this.selectedTicket?.id) {
        this.removeLocalSeat(seat);
        return;
      }
      const ok = await window.AppConfirm?.(`Delete seat ${seat.seat_label}?`)
      if (!ok) return;
      try {
        await axios.delete(`/api/admin/tickets/${this.selectedTicket.id}/seats/${seat.id}`);
        await this.fetchTicketSeats(this.selectedTicket.id);
      } catch (e) {
        alert(e.response?.data?.message || 'Failed to delete seat.');
      }
    },
    async refreshSeatList() {
      if (!this.selectedTicket?.id) return;
      this.seatLoading = true;
      await this.fetchTicketSeats(this.selectedTicket.id);
      this.seatLoading = false;
    },
    removeLocalSeat(seat) {
      const id = seat?._localId || seat?.seat_label;
      this.localSeats = this.localSeats.filter((s) => (s._localId || s.seat_label) !== id);
    },
    async persistBufferedSeats(ticketId) {
      if (!ticketId || !this.localSeats.length) return;
      for (const seat of this.localSeats) {
        try {
          await axios.post(`/api/admin/tickets/${ticketId}/seats`, {
            seat_labels: [seat.seat_label],
            seat_class: seat.seat_class || null,
            seat_price: seat.seat_price === '' ? null : Number(seat.seat_price),
            zone: seat.zone || null,
            row: seat.row || null,
          });
        } catch (e) {
          console.error('Buffered seat save failed', seat, e);
        }
      }
      this.localSeats = [];
    },
  },
}
</script>
