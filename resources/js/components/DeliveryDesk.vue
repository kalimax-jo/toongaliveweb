<template>
  <div class="space-y-6">
    <div
      v-if="pendingAlertVisible"
      class="fixed top-4 left-1/2 z-50 w-[min(92vw,560px)] -translate-x-1/2 rounded-2xl border border-rose-500/60 bg-rose-600/95 px-4 py-3 text-white shadow-2xl"
    >
      <div class="flex items-start justify-between gap-4">
        <div>
          <p class="text-xs font-semibold uppercase tracking-wider text-rose-100">Alert</p>
          <p class="mt-1 text-sm font-semibold">
            Pending: {{ pendingCounts.pending }}, Picked up: {{ pendingCounts.pickedUp }}
          </p>
          <p class="mt-1 text-xs text-rose-100">
            Please follow up on pending deliveries until they are marked delivered.
          </p>
        </div>
        <button
          class="rounded-lg border border-rose-200/40 px-3 py-1 text-xs font-semibold text-rose-100 hover:bg-rose-500/30"
          type="button"
          @click="pendingAlertVisible = false"
        >
          Close
        </button>
      </div>
    </div>
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
      <div class="rounded-2xl border border-admin-forest/30 bg-white p-4 shadow-sm transition-shadow hover:shadow-md">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Pending requests</p>
        <p class="mt-2 text-3xl font-bold text-admin-forest">{{ summary.pending }}</p>
        <p class="text-xs text-gray-400 mt-1">Awaiting approval</p>
      </div>
      <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm transition-shadow hover:shadow-md">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Approved</p>
        <p class="mt-2 text-3xl font-bold text-emerald-700">{{ summary.approved }}</p>
        <p class="text-xs text-emerald-600 mt-1">Ready for dispatch</p>
      </div>
      <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm transition-shadow hover:shadow-md">
        <p class="text-xs font-semibold uppercase tracking-wider text-rose-700">Rejected</p>
        <p class="mt-2 text-3xl font-bold text-rose-700">{{ summary.rejected }}</p>
        <p class="text-xs text-rose-600 mt-1">Needs attention</p>
      </div>
      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 shadow-sm transition-shadow hover:shadow-md">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Assigned</p>
        <p class="mt-2 text-3xl font-bold text-slate-700">{{ summary.assigned }}</p>
        <p class="text-xs text-slate-500 mt-1">Drivers dispatched</p>
      </div>
      <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm transition-shadow hover:shadow-md">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Unassigned</p>
        <p class="mt-2 text-3xl font-bold text-amber-700">{{ summary.unassigned }}</p>
        <p class="text-xs text-amber-600 mt-1">Needs driver</p>
      </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="grid gap-4 lg:grid-cols-6">
        <div class="lg:col-span-2">
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Search</label>
          <div class="mt-2 flex flex-col gap-2 sm:flex-row">
            <input
              v-model="filters.search"
              type="search"
              placeholder="Order number, customer name..."
              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
              @keyup.enter="fetchOrders"
            />
            <button
              class="w-full rounded-xl bg-admin-forest px-4 py-2 text-sm font-semibold text-white hover:bg-admin-black sm:w-auto"
              @click="fetchOrders"
            >
              Go
            </button>
          </div>
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Request status</label>
          <select v-model="filters.request_status" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" @change="fetchOrders">
            <option value="all">All</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pickup status</label>
          <select v-model="filters.pickup_status" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" @change="fetchOrders">
            <option value="all">All</option>
            <option value="awaiting_pickup">Pending</option>
            <option value="picked_up">Picked up</option>
            <option value="delivered">Delivered</option>
          </select>
        </div>
        <div>
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Rows</label>
          <select v-model.number="filters.limit" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" @change="fetchOrders">
            <option :value="50">50</option>
            <option :value="100">100</option>
            <option :value="200">200</option>
          </select>
        </div>
      </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
        <div>
          <h3 class="text-sm font-semibold text-slate-900">Driver bonus settings</h3>
          <p class="text-xs text-slate-500">Defaults applied to all deliveries.</p>
        </div>
        <button
          class="text-xs font-semibold text-admin-forest hover:text-admin-black"
          @click="loadBonusSettings"
          type="button"
          :disabled="bonusLoading"
        >
          Refresh
        </button>
      </div>
      <div v-if="bonusLoading" class="py-6 text-center text-slate-400">Loading bonus settings...</div>
      <div v-else class="grid gap-4 pt-4 md:grid-cols-2 lg:grid-cols-5">
        <label class="block">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Base pay per delivery</span>
          <input
            v-model.number="bonusSettings.delivery_pay_base_amount"
            type="number"
            min="0"
            step="0.01"
            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
          />
        </label>
        <label class="block">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bonus amount</span>
          <input
            v-model.number="bonusSettings.delivery_bonus_base_amount"
            type="number"
            min="0"
            step="0.01"
            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
          />
        </label>
        <label class="block">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Max time (minutes)</span>
          <input
            v-model.number="bonusSettings.delivery_bonus_max_minutes"
            type="number"
            min="0"
            step="1"
            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
          />
        </label>
        <label class="block">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Deduction interval (minutes)</span>
          <input
            v-model.number="bonusSettings.delivery_bonus_deduct_interval_minutes"
            type="number"
            min="1"
            step="1"
            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
          />
        </label>
        <label class="block">
          <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Deduction amount</span>
          <input
            v-model.number="bonusSettings.delivery_bonus_deduct_amount"
            type="number"
            min="0"
            step="0.01"
            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
          />
        </label>
      </div>
      <div class="mt-4 flex flex-wrap items-center justify-end gap-3">
        <button
          class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50"
          type="button"
          @click="loadBonusSettings"
          :disabled="bonusLoading"
        >
          Reset
        </button>
        <button
          class="rounded-xl bg-admin-forest px-4 py-2 text-sm font-semibold text-white hover:bg-admin-black"
          type="button"
          @click="saveBonusSettings"
          :disabled="bonusSaving"
        >
          {{ bonusSaving ? 'Saving...' : 'Save settings' }}
        </button>
      </div>
    </section>

    <section class="grid gap-6 2xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
      <div class="min-w-0 rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Delivery requests</h3>
            <p class="text-xs text-slate-500">Track delivery status and assignments.</p>
          </div>
          <button class="text-xs font-semibold text-admin-forest hover:text-admin-black" @click="refreshAll">
            Refresh
          </button>
        </div>
        <div class="border-b border-slate-100 px-4 py-4">
          <div class="grid gap-3 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-6">
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Order</span>
              <input
                v-model="tableFilters.order"
                type="search"
                placeholder="# or order number"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
              />
            </label>
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Customer</span>
              <input
                v-model="tableFilters.customer"
                type="search"
                placeholder="Name, phone, email"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
              />
            </label>
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Request</span>
              <select
                v-model="filters.request_status"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
                @change="fetchOrders"
              >
                <option value="all">All</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
              </select>
            </label>
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Follow-up driver</span>
              <input
                v-model="tableFilters.driver"
                type="search"
                placeholder="Driver name or phone"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
              />
            </label>
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Delivery status</span>
              <select
                v-model="filters.pickup_status"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
                @change="fetchOrders"
              >
                <option value="all">All</option>
                <option value="awaiting_pickup">Pending</option>
                <option value="picked_up">Picked up</option>
                <option value="delivered">Delivered</option>
              </select>
            </label>
            <div class="flex items-end">
              <button
                class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50"
                type="button"
                @click="resetTableFilters"
              >
                Reset filters
              </button>
            </div>
          </div>
        </div>

        <div v-if="loadingOrders" class="p-10 text-center text-slate-400">Loading deliveries...</div>
        <div v-else class="max-h-[520px] overflow-auto">
          <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
              <tr>
                <th class="px-4 py-3 sticky top-0 bg-slate-50">Order</th>
                <th class="px-4 py-3 sticky top-0 bg-slate-50 hidden md:table-cell">Customer</th>
                <th class="px-4 py-3 sticky top-0 bg-slate-50 hidden md:table-cell">Request</th>
                <th class="px-4 py-3 sticky top-0 bg-slate-50 hidden md:table-cell">Follow-up driver</th>
                <th class="px-4 py-3 sticky top-0 bg-slate-50">Delivery status</th>
                <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Earnings</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="order in filteredOrders" :key="order.id" class="hover:bg-slate-50">
                <td class="px-4 py-3">
                  <div class="text-sm font-semibold text-slate-900">{{ order.order_number || `#${order.id}` }}</div>
                  <div class="text-xs text-slate-500">{{ formatDate(order.delivery_requested_at || order.created_at) }}</div>
                  <div class="mt-2 space-y-1 text-xs text-slate-500 md:hidden">
                    <div>Customer: {{ order.customer?.name || 'Customer' }}</div>
                    <div>Request: {{ formatRequestStatus(order.delivery_request_status) }}</div>
                    <div>Driver: {{ order.confirmed_driver?.name || order.driver?.name || 'Unassigned' }}</div>
                  </div>
                </td>
                <td class="px-4 py-3 hidden md:table-cell">
                  <div class="text-sm text-slate-700">{{ order.customer?.name || 'Customer' }}</div>
                  <div class="text-xs text-slate-500">{{ order.customer?.phone || order.customer?.email || 'No contact' }}</div>
                </td>
                <td class="px-4 py-3 hidden md:table-cell">
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold" :class="requestStatusClass(order.delivery_request_status)">
                    {{ formatRequestStatus(order.delivery_request_status) }}
                  </span>
                </td>
                <td class="px-4 py-3 hidden md:table-cell">
                  <div class="text-sm text-slate-700">{{ order.confirmed_driver?.name || order.driver?.name || 'Unassigned' }}</div>
                  <div class="text-xs text-slate-500">{{ order.confirmed_driver?.phone || order.driver?.phone || '' }}</div>
                </td>
                <td class="px-4 py-3">
                  <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold" :class="pickupStatusClass(order.pickup_status)">
                    {{ order.pickup_status_label || 'Pending' }}
                  </span>
                </td>
                <td class="px-4 py-3 text-right">
                  <div class="text-sm font-semibold text-slate-700 tabular-nums">
                    {{ formatMoney(orderEarnings(order)) }}
                  </div>
                  <div class="text-xs text-slate-500" v-if="order.delivery_bonus_final || order.delivery_pay_final">
                    Bonus {{ formatMoney(order.delivery_bonus_final || 0) }} - Pay {{ formatMoney(order.delivery_pay_final || 0) }}
                  </div>
                </td>
              </tr>
              <tr v-if="filteredOrders.length === 0">
                <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-400">
                  No delivery requests found.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Reconciliation report</h3>
            <p class="text-xs text-slate-500">Delivered orders, drivers, and earnings for a period.</p>
          </div>
          <button
            class="text-xs font-semibold text-admin-forest hover:text-admin-black"
            type="button"
            @click="loadReconciliation"
            :disabled="reconLoading"
          >
            Refresh
          </button>
        </div>
        <div class="grid gap-3 pt-4">
          <div class="flex flex-wrap gap-2">
            <button
              class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50"
              type="button"
              @click="setPresetRange('week')"
            >
              This week
            </button>
            <button
              class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50"
              type="button"
              @click="setPresetRange('month')"
            >
              This month
            </button>
          </div>
          <label class="block">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Start date</span>
            <input
              v-model="reconFilters.start_date"
              type="date"
              class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
            />
          </label>
          <label class="block">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">End date</span>
            <input
              v-model="reconFilters.end_date"
              type="date"
              class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
            />
          </label>
          <div class="grid gap-2 sm:grid-cols-2">
            <button
              class="rounded-xl bg-admin-forest px-4 py-2 text-sm font-semibold text-white hover:bg-admin-black"
              type="button"
              @click="loadReconciliation"
              :disabled="reconLoading"
            >
              {{ reconLoading ? 'Loading...' : 'Load report' }}
            </button>
            <button
              class="rounded-xl border border-admin-forest px-4 py-2 text-sm font-semibold text-admin-forest hover:bg-admin-forest/10"
              type="button"
              @click="exportReconciliation"
              :disabled="reconExporting"
            >
              {{ reconExporting ? 'Generating PDF...' : 'Generate PDF' }}
            </button>
          </div>
        </div>
        <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50 px-4 py-3">
          <p class="text-xs uppercase tracking-wider text-slate-500">Summary</p>
          <div class="mt-2 grid grid-cols-2 gap-3 text-sm text-slate-700">
            <div>Total deliveries: <span class="font-semibold text-slate-900">{{ recon.summary.deliveries }}</span></div>
            <div>Total pay: <span class="font-semibold text-slate-900">{{ formatMoney(recon.summary.pay_total) }}</span></div>
            <div>Total bonus: <span class="font-semibold text-slate-900">{{ formatMoney(recon.summary.bonus_total) }}</span></div>
            <div>Total earned: <span class="font-semibold text-slate-900">{{ formatMoney(recon.summary.total_earned) }}</span></div>
          </div>
        </div>
        <div class="mt-4">
          <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Saved reports</p>
          <div v-if="reconReports.length === 0" class="mt-2 text-xs text-slate-400">No saved reports yet.</div>
          <div v-else class="mt-2 space-y-2">
            <div
              v-for="report in reconReports"
              :key="report.id"
              class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-100 bg-white px-3 py-2 text-xs text-slate-600"
            >
              <div>
                <div class="font-semibold text-slate-900">{{ report.period_label || 'Custom range' }}</div>
                <div class="text-slate-500">Deliveries {{ report.deliveries_count }} - Earned {{ formatMoney(report.total_earned) }}</div>
              </div>
              <a
                class="rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold text-admin-forest hover:bg-admin-forest/10"
                :href="report.download_url"
              >
                Download PDF
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
        <div>
          <h3 class="text-sm font-semibold text-slate-900">Drivers summary</h3>
          <p class="text-xs text-slate-500">Total earnings per driver for the selected period.</p>
        </div>
      </div>
      <div v-if="reconLoading" class="py-6 text-center text-slate-400">Loading report...</div>
      <div v-else class="max-h-[420px] overflow-auto">
        <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Search drivers</label>
          <input
            v-model="reconDriversSearch"
            type="search"
            placeholder="Driver name, phone, email"
            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30 sm:w-64"
          />
        </div>
        <table class="min-w-full divide-y divide-slate-100 text-sm">
          <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
            <tr>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Driver</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Deliveries</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Delivery pay</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Bonus</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Total earned</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="row in filteredReconDrivers" :key="row.driver.id">
              <td class="px-4 py-3">
                <div class="text-sm font-semibold text-slate-900">{{ row.driver.name }}</div>
                <div class="text-xs text-slate-500">{{ row.driver.phone || row.driver.email || '' }}</div>
              </td>
              <td class="px-4 py-3 text-sm text-slate-700">{{ row.deliveries }}</td>
              <td class="px-4 py-3 text-right text-sm text-slate-700 tabular-nums">{{ formatMoney(row.pay_total) }}</td>
              <td class="px-4 py-3 text-right text-sm text-slate-700 tabular-nums">{{ formatMoney(row.bonus_total) }}</td>
              <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900 tabular-nums">{{ formatMoney(row.total_earned) }}</td>
            </tr>
            <tr v-if="filteredReconDrivers.length === 0">
              <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-400">
                No driver earnings yet.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3">
        <div>
          <h3 class="text-sm font-semibold text-slate-900">Delivered orders</h3>
          <p class="text-xs text-slate-500">All delivered orders and destinations for the selected period.</p>
        </div>
      </div>
      <div v-if="reconLoading" class="py-6 text-center text-slate-400">Loading report...</div>
      <div v-else class="max-h-[520px] overflow-auto">
        <div class="mb-3 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
          <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Search deliveries</label>
          <input
            v-model="reconDeliveriesSearch"
            type="search"
            placeholder="Order, driver, destination"
            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30 sm:w-64"
          />
        </div>
        <table class="min-w-full divide-y divide-slate-100 text-sm">
          <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
            <tr>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Order</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Delivered</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Destination</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Driver</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Pay</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Bonus</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Total earned</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-for="delivery in filteredReconDeliveries" :key="delivery.id">
              <td class="px-4 py-3 text-sm text-slate-700">
                <div class="font-semibold text-slate-900">{{ delivery.order_number || `#${delivery.id}` }}</div>
                <div class="text-xs text-slate-500">Order total {{ formatMoney(delivery.total_amount) }}</div>
              </td>
              <td class="px-4 py-3 text-sm text-slate-700">{{ formatDateTime(delivery.delivered_at) }}</td>
              <td class="px-4 py-3 text-sm text-slate-700">{{ delivery.destination || 'N/A' }}</td>
              <td class="px-4 py-3 text-sm text-slate-700">{{ delivery.driver?.name || 'Unknown' }}</td>
              <td class="px-4 py-3 text-right text-sm text-slate-700 tabular-nums">{{ formatMoney(delivery.delivery_pay_final) }}</td>
              <td class="px-4 py-3 text-right text-sm text-slate-700 tabular-nums">{{ formatMoney(delivery.delivery_bonus_final) }}</td>
              <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900 tabular-nums">
                {{ formatMoney(delivery.delivery_pay_final + delivery.delivery_bonus_final) }}
              </td>
            </tr>
            <tr v-if="filteredReconDeliveries.length === 0">
              <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-400">
                No delivered orders in this period.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'DeliveryDesk',
  props: {
    apiBase: { type: String, required: true },
    settingsBase: { type: String, required: true },
  },
  data() {
    return {
      orders: [],
      summary: { pending: 0, approved: 0, rejected: 0, assigned: 0, unassigned: 0 },
      filters: {
        search: '',
        request_status: 'all',
        pickup_status: 'all',
        limit: 200,
      },
      loadingOrders: false,
      pendingAlertInterval: null,
      pendingAlertVisible: false,
      bonusLoading: false,
      bonusSaving: false,
      bonusSettings: {
        delivery_pay_base_amount: 0,
        delivery_bonus_base_amount: 0,
        delivery_bonus_max_minutes: 0,
        delivery_bonus_deduct_interval_minutes: 10,
        delivery_bonus_deduct_amount: 0,
      },
      reconLoading: false,
      reconExporting: false,
      recon: {
        deliveries: [],
        drivers: [],
        summary: { deliveries: 0, bonus_total: 0, pay_total: 0, total_earned: 0 },
      },
      reconFilters: {
        start_date: '',
        end_date: '',
      },
      reconReports: [],
      reconDriversSearch: '',
      reconDeliveriesSearch: '',
      tableFilters: {
        order: '',
        customer: '',
        driver: '',
      },
    }
  },
  computed: {
    pendingCounts() {
      let pending = 0
      let pickedUp = 0
      this.orders.forEach((order) => {
        const status = String(order.pickup_status || '').toLowerCase()
        if (status === 'delivered') return
        if (status === 'picked_up') {
          pickedUp += 1
        } else {
          pending += 1
        }
      })
      return { pending, pickedUp }
    },
    filteredOrders() {
      const orderQuery = this.tableFilters.order.trim().toLowerCase()
      const customerQuery = this.tableFilters.customer.trim().toLowerCase()
      const driverQuery = this.tableFilters.driver.trim().toLowerCase()

      return this.orders.filter((order) => {
        const orderLabel = String(order.order_number || order.id || '').toLowerCase()
        const customerName = String(order.customer?.name || '').toLowerCase()
        const customerPhone = String(order.customer?.phone || '').toLowerCase()
        const customerEmail = String(order.customer?.email || '').toLowerCase()
        const driverName = String(order.confirmed_driver?.name || order.driver?.name || '').toLowerCase()
        const driverPhone = String(order.confirmed_driver?.phone || order.driver?.phone || '').toLowerCase()

        const orderMatch = !orderQuery || orderLabel.includes(orderQuery)
        const customerMatch =
          !customerQuery ||
          customerName.includes(customerQuery) ||
          customerPhone.includes(customerQuery) ||
          customerEmail.includes(customerQuery)
        const driverMatch =
          !driverQuery || driverName.includes(driverQuery) || driverPhone.includes(driverQuery)

        return orderMatch && customerMatch && driverMatch
      })
    },
    filteredReconDrivers() {
      const query = this.reconDriversSearch.trim().toLowerCase()
      if (!query) return this.recon.drivers
      return this.recon.drivers.filter((row) => {
        const name = row.driver?.name || ''
        const phone = row.driver?.phone || ''
        const email = row.driver?.email || ''
        return (
          name.toLowerCase().includes(query) ||
          phone.toLowerCase().includes(query) ||
          email.toLowerCase().includes(query)
        )
      })
    },
    filteredReconDeliveries() {
      const query = this.reconDeliveriesSearch.trim().toLowerCase()
      if (!query) return this.recon.deliveries
      return this.recon.deliveries.filter((delivery) => {
        const order = String(delivery.order_number || delivery.id || '')
        const destination = delivery.destination || ''
        const driver = delivery.driver?.name || ''
        return (
          order.toLowerCase().includes(query) ||
          destination.toLowerCase().includes(query) ||
          driver.toLowerCase().includes(query)
        )
      })
    },
  },
  mounted() {
    this.fetchOrders()
    this.startPendingAlert()
    this.loadBonusSettings()
    this.loadReconciliation()
    this.loadReconciliationHistory()
  },
  beforeUnmount() {
    this.stopPendingAlert()
  },
  methods: {
    async refreshAll() {
      await this.fetchOrders()
    },
    resetTableFilters() {
      this.tableFilters = {
        order: '',
        customer: '',
        driver: '',
      }
      this.filters.request_status = 'all'
      this.filters.pickup_status = 'all'
      this.fetchOrders()
    },
    async fetchOrders() {
      this.loadingOrders = true
      try {
        const { data } = await axios.get(this.apiBase, {
          params: { ...this.filters },
          withCredentials: true,
        })
        this.orders = data.orders || []
        this.summary = data.summary || this.summary
        this.checkPendingAlert()
      } catch (error) {
        console.error('Failed to load deliveries', error)
        this.orders = []
        if (window.AppToast) window.AppToast('Failed to load deliveries.', 'error')
      } finally {
        this.loadingOrders = false
      }
    },
    async loadBonusSettings() {
      this.bonusLoading = true
      try {
        const { data } = await axios.get(this.settingsBase, { withCredentials: true })
        this.bonusSettings = {
          delivery_pay_base_amount: Number(data?.delivery_pay_base_amount ?? 0),
          delivery_bonus_base_amount: Number(data?.delivery_bonus_base_amount ?? 0),
          delivery_bonus_max_minutes: Number(data?.delivery_bonus_max_minutes ?? 0),
          delivery_bonus_deduct_interval_minutes: Number(data?.delivery_bonus_deduct_interval_minutes ?? 10),
          delivery_bonus_deduct_amount: Number(data?.delivery_bonus_deduct_amount ?? 0),
        }
      } catch (error) {
        console.error('Failed to load bonus settings', error)
        if (window.AppToast) window.AppToast('Failed to load bonus settings.', 'error')
      } finally {
        this.bonusLoading = false
      }
    },
    async saveBonusSettings() {
      this.bonusSaving = true
      try {
        await axios.post(this.settingsBase, this.bonusSettings, { withCredentials: true })
        if (window.AppToast) window.AppToast('Delivery settings saved.', 'success')
      } catch (error) {
        console.error('Failed to save bonus settings', error)
        if (window.AppToast) window.AppToast('Failed to save bonus settings.', 'error')
      } finally {
        this.bonusSaving = false
      }
    },
    async loadReconciliation() {
      this.reconLoading = true
      try {
        const { data } = await axios.get(`${this.apiBase}/reconciliation`, {
          params: { ...this.reconFilters },
          withCredentials: true,
        })
        this.recon = {
          deliveries: data?.deliveries || [],
          drivers: data?.drivers || [],
          summary: data?.summary || { deliveries: 0, bonus_total: 0, pay_total: 0, total_earned: 0 },
        }
      } catch (error) {
        console.error('Failed to load reconciliation report', error)
        if (window.AppToast) window.AppToast('Failed to load reconciliation report.', 'error')
      } finally {
        this.reconLoading = false
      }
    },
    async exportReconciliation() {
      this.reconExporting = true
      try {
        const { data } = await axios.post(
          `${this.apiBase}/reconciliation/export`,
          { ...this.reconFilters },
          { withCredentials: true }
        )
        if (window.AppToast) window.AppToast('Reconciliation PDF saved.', 'success')
        if (data?.report) {
          this.reconReports = [data.report, ...this.reconReports.filter((r) => r.id !== data.report.id)]
        }
      } catch (error) {
        console.error('Failed to export reconciliation report', error)
        if (window.AppToast) window.AppToast('Failed to generate reconciliation PDF.', 'error')
      } finally {
        this.reconExporting = false
      }
    },
    async loadReconciliationHistory() {
      try {
        const { data } = await axios.get(`${this.apiBase}/reconciliation/history`, { withCredentials: true })
        this.reconReports = data?.reports || []
      } catch (error) {
        console.error('Failed to load reconciliation history', error)
      }
    },
    setPresetRange(type) {
      const now = new Date()
      let start
      let end
      if (type === 'week') {
        const day = now.getDay()
        const diff = (day === 0 ? 6 : day - 1)
        start = new Date(now)
        start.setDate(now.getDate() - diff)
        end = new Date(start)
        end.setDate(start.getDate() + 6)
      } else {
        start = new Date(now.getFullYear(), now.getMonth(), 1)
        end = new Date(now.getFullYear(), now.getMonth() + 1, 0)
      }
      this.reconFilters.start_date = start.toISOString().slice(0, 10)
      this.reconFilters.end_date = end.toISOString().slice(0, 10)
    },
    startPendingAlert() {
      if (this.pendingAlertInterval) return
      this.pendingAlertInterval = setInterval(() => {
        this.checkPendingAlert()
      }, 180000)
    },
    stopPendingAlert() {
      if (this.pendingAlertInterval) {
        clearInterval(this.pendingAlertInterval)
        this.pendingAlertInterval = null
      }
    },
    hasPendingDeliveries() {
      return this.orders.some((order) => {
        const status = String(order.pickup_status || '').toLowerCase()
        return status !== 'delivered'
      })
    },
    checkPendingAlert() {
      if (!this.hasPendingDeliveries()) {
        this.pendingAlertVisible = false
        return
      }
      this.pendingAlertVisible = true
      this.playBeep()
    },
    playBeep() {
      return
    },
    requestStatusClass(status) {
      switch (String(status || 'pending')) {
        case 'approved':
          return 'bg-emerald-100 text-emerald-700'
        case 'rejected':
          return 'bg-rose-100 text-rose-700'
        default:
          return 'bg-amber-100 text-amber-700'
      }
    },
    pickupStatusClass(status) {
      switch (String(status || 'awaiting_pickup')) {
        case 'picked_up':
          return 'bg-blue-100 text-blue-700'
        case 'delivered':
          return 'bg-emerald-100 text-emerald-700'
        default:
          return 'bg-slate-100 text-slate-700'
      }
    },
    formatRequestStatus(status) {
      const value = String(status || 'pending')
      return value.charAt(0).toUpperCase() + value.slice(1)
    },
    formatDate(value) {
      if (!value) return 'Unknown'
      const date = new Date(value)
      return isNaN(date.getTime()) ? 'Unknown' : date.toLocaleDateString()
    },
    formatDateTime(value) {
      if (!value) return 'Unknown'
      const date = new Date(value)
      return isNaN(date.getTime()) ? 'Unknown' : date.toLocaleString()
    },
    formatMoney(value) {
      const amount = Number(value || 0)
      return `RWF ${amount.toLocaleString(undefined, { maximumFractionDigits: 0 })}`
    },
    orderEarnings(order) {
      const bonus = Number(order?.delivery_bonus_final || 0)
      const pay = Number(order?.delivery_pay_final || 0)
      return bonus + pay
    },
  },
}
</script>







