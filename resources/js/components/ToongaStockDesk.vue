
<template>
  <div class="space-y-6">
    <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
      <div class="rounded-2xl border border-admin-forest/30 bg-white p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total items</p>
        <p class="mt-2 text-3xl font-bold text-admin-forest">{{ summary.totalItems }}</p>
        <p class="text-xs text-gray-400 mt-1">Unique products</p>
      </div>
      <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Total units</p>
        <p class="mt-2 text-3xl font-bold text-emerald-700">{{ summary.totalUnits }}</p>
        <p class="text-xs text-emerald-600 mt-1">In stock</p>
      </div>
      <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Low stock</p>
        <p class="mt-2 text-3xl font-bold text-amber-700">{{ summary.lowStock }}</p>
        <p class="text-xs text-amber-600 mt-1">Needs refill</p>
      </div>
      <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-600">Stock value</p>
        <p class="mt-2 text-3xl font-bold text-slate-700">{{ formatMoney(summary.totalValue) }}</p>
        <p class="text-xs text-slate-500 mt-1">Current inventory</p>
      </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
          <h2 class="text-sm font-semibold text-slate-900">Toonga stock management</h2>
          <p class="text-xs text-slate-500">Track incoming and outgoing stock for night operations.</p>
        </div>
        <button
          class="text-xs font-semibold text-admin-forest hover:text-admin-black"
          type="button"
          @click="refreshAll"
        >
          Refresh
        </button>
      </div>
    </section>

    <section class="grid gap-6 2xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
      <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Inventory list</h3>
            <p class="text-xs text-slate-500">Products available in Toonga stock.</p>
          </div>
          <button
            class="text-xs font-semibold text-admin-forest hover:text-admin-black"
            type="button"
            @click="fetchItems"
            :disabled="itemsLoading"
          >
            Refresh
          </button>
        </div>
        <div class="border-b border-slate-100 px-4 py-4">
          <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Search</span>
              <input
                v-model="itemFilters.search"
                type="search"
                placeholder="Product name"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
                @keyup.enter="fetchItems"
              />
            </label>
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Category</span>
              <select
                v-model="itemFilters.category"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
                @change="fetchItems"
              >
                <option value="all">All</option>
                <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
              </select>
            </label>
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Stock status</span>
              <select
                v-model="itemFilters.stock"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
                @change="fetchItems"
              >
                <option value="all">All</option>
                <option value="in">In stock</option>
                <option value="low">Low</option>
                <option value="out">Out</option>
              </select>
            </label>
            <label class="block">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Rows</span>
              <select
                v-model.number="itemFilters.limit"
                class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30"
                @change="fetchItems"
              >
                <option :value="50">50</option>
                <option :value="100">100</option>
                <option :value="200">200</option>
              </select>
            </label>
          </div>
        </div>
        <div v-if="itemsLoading" class="p-10 text-center text-slate-400">Loading stock items...</div>
        <div v-else class="max-h-[520px] overflow-auto">
          <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
              <tr>
                <th class="px-4 py-3 sticky top-0 bg-slate-50">Product</th>
                <th class="px-4 py-3 sticky top-0 bg-slate-50">Category</th>
                <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Unit price</th>
                <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Remaining</th>
                <th v-if="isAdmin" class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Action</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-if="items.length === 0">
                <td :colspan="isAdmin ? 5 : 4" class="px-6 py-10 text-center text-slate-400">No items found.</td>
              </tr>
              <tr v-for="item in items" :key="item.id" class="hover:bg-slate-50/60">
                <td class="px-4 py-3">
                  <div class="font-semibold text-slate-900">{{ item.name }}</div>
                  <div class="text-xs text-slate-500">Updated {{ formatDate(item.updated_at) }}</div>
                </td>
                <td class="px-4 py-3 text-slate-600">{{ item.category || '-' }}</td>
                <td class="px-4 py-3 text-right text-slate-700">{{ formatMoney(item.unit_price) }}</td>
                <td class="px-4 py-3 text-right">
                  <span
                    class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold"
                    :class="quantityBadge(item.quantity)"
                  >
                    {{ item.quantity }}
                  </span>
                </td>
                <td v-if="isAdmin" class="px-4 py-3 text-right">
                  <button
                    class="text-xs font-semibold text-admin-forest hover:text-admin-black"
                    type="button"
                    @click="openEdit(item)"
                  >
                    Edit
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="space-y-4">
        <div v-if="isAdmin" class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
          <h4 class="text-sm font-semibold text-slate-900">Add product</h4>
          <p class="text-xs text-slate-500">Record new stock item in Toonga inventory.</p>
          <form class="mt-4 space-y-3" @submit.prevent="createItem">
            <input v-model="newItem.name" type="text" placeholder="Product name" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
            <input v-model="newItem.category" type="text" placeholder="Category (e.g. wine, spirit)" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
            <div class="grid gap-3 sm:grid-cols-2">
              <input v-model.number="newItem.unit_price" type="number" min="0" step="0.01" placeholder="Unit price" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
              <input v-model.number="newItem.quantity" type="number" min="0" step="1" placeholder="Initial qty" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
            </div>
            <button type="submit" class="w-full rounded-xl bg-admin-forest px-4 py-2 text-sm font-semibold text-white hover:bg-admin-black" :disabled="creatingItem">
              {{ creatingItem ? 'Saving...' : 'Add product' }}
            </button>
          </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
          <h4 class="text-sm font-semibold text-slate-900">Record stock in</h4>
          <p class="text-xs text-slate-500">Log incoming items to Toonga stock.</p>
          <form class="mt-4 space-y-3" @submit.prevent="recordStockIn">
            <select v-model.number="stockIn.item_id" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required>
              <option disabled value="">Select product</option>
              <option v-for="item in items" :key="item.id" :value="item.id">{{ item.name }}</option>
            </select>
            <div class="grid gap-3 sm:grid-cols-2">
              <input v-model.number="stockIn.quantity" type="number" min="1" step="1" placeholder="Quantity" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
              <input v-model.number="stockIn.unit_price" type="number" min="0" step="0.01" placeholder="Unit price" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
            </div>
            <input v-model="stockIn.recorded_at" type="date" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
            <input v-model="stockIn.notes" type="text" placeholder="Notes (optional)" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
            <button type="submit" class="w-full rounded-xl bg-admin-forest px-4 py-2 text-sm font-semibold text-white hover:bg-admin-black" :disabled="stockInSaving">
              {{ stockInSaving ? 'Saving...' : 'Record stock in' }}
            </button>
          </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
          <h4 class="text-sm font-semibold text-slate-900">Record stock out</h4>
          <p class="text-xs text-slate-500">Log products taken for delivery.</p>
          <form class="mt-4 space-y-3" @submit.prevent="recordStockOut">
            <select v-model.number="stockOut.item_id" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required>
              <option disabled value="">Select product</option>
              <option v-for="item in items" :key="item.id" :value="item.id">{{ item.name }}</option>
            </select>
            <input v-model.number="stockOut.quantity" type="number" min="1" step="1" placeholder="Quantity" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
            <input v-model="stockOut.order_number" type="text" placeholder="Order number" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
            <input v-model="stockOut.destination" type="text" placeholder="Destination" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
            <input v-model="stockOut.recorded_at" type="date" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
            <input v-model="stockOut.notes" type="text" placeholder="Notes (optional)" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
            <button type="submit" class="w-full rounded-xl bg-admin-forest px-4 py-2 text-sm font-semibold text-white hover:bg-admin-black" :disabled="stockOutSaving">
              {{ stockOutSaving ? 'Saving...' : 'Record stock out' }}
            </button>
          </form>
        </div>
      </div>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div>
          <h3 class="text-sm font-semibold text-slate-900">Stock movements</h3>
          <p class="text-xs text-slate-500">Every stock in/out action is logged here.</p>
        </div>
        <button class="text-xs font-semibold text-admin-forest hover:text-admin-black" type="button" @click="fetchMovements">Refresh</button>
      </div>
      <div class="grid gap-3 pt-4 sm:grid-cols-3">
        <label class="block">
          <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Type</span>
          <select v-model="movementFilters.type" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" @change="fetchMovements">
            <option value="all">All</option>
            <option value="in">Stock in</option>
            <option value="out">Stock out</option>
          </select>
        </label>
        <label class="block">
          <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Product</span>
          <select v-model.number="movementFilters.item_id" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" @change="fetchMovements">
            <option :value="0">All</option>
            <option v-for="item in items" :key="item.id" :value="item.id">{{ item.name }}</option>
          </select>
        </label>
        <label class="block">
          <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Rows</span>
          <select v-model.number="movementFilters.limit" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" @change="fetchMovements">
            <option :value="50">50</option>
            <option :value="100">100</option>
            <option :value="200">200</option>
          </select>
        </label>
      </div>
      <div v-if="movementsLoading" class="p-8 text-center text-slate-400">Loading movements...</div>
      <div v-else class="mt-4 max-h-[420px] overflow-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
          <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
            <tr>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Date</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Product</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50">Type</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 text-right">Qty</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 hidden md:table-cell">Order/Destination</th>
              <th class="px-4 py-3 sticky top-0 bg-slate-50 hidden md:table-cell">Notes</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            <tr v-if="movements.length === 0">
              <td colspan="6" class="px-6 py-10 text-center text-slate-400">No movements found.</td>
            </tr>
            <tr v-for="move in movements" :key="move.id" class="hover:bg-slate-50/60">
              <td class="px-4 py-3 text-slate-600">{{ formatDate(move.recorded_at) }}</td>
              <td class="px-4 py-3 font-semibold text-slate-900">{{ move.item?.name || '-' }}</td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-semibold" :class="move.type === 'in' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'">
                  {{ move.type === 'in' ? 'Stock in' : 'Stock out' }}
                </span>
              </td>
              <td class="px-4 py-3 text-right text-slate-700">{{ move.quantity }}</td>
              <td class="px-4 py-3 text-slate-600 hidden md:table-cell">
                <div v-if="move.order_number" class="text-xs font-semibold text-slate-900">{{ move.order_number }}</div>
                <div class="text-xs text-slate-500">{{ move.destination || '-' }}</div>
              </td>
              <td class="px-4 py-3 text-slate-500 hidden md:table-cell">{{ move.notes || '-' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
    <section class="grid gap-6 2xl:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
      <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Reconciliation summary</h3>
            <p class="text-xs text-slate-500">Weekly, monthly or custom range.</p>
          </div>
          <button class="text-xs font-semibold text-admin-forest hover:text-admin-black" type="button" @click="loadReconciliation">Refresh</button>
        </div>
        <div class="grid gap-3 pt-4 sm:grid-cols-2">
          <div class="flex flex-wrap gap-2 sm:col-span-2">
            <button class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50" type="button" @click="setPresetRange('week')">This week</button>
            <button class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50" type="button" @click="setPresetRange('month')">This month</button>
          </div>
          <label class="block">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Start date</span>
            <input v-model="reconFilters.start_date" type="date" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
          </label>
          <label class="block">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">End date</span>
            <input v-model="reconFilters.end_date" type="date" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
          </label>
          <div class="grid gap-2 sm:col-span-2 sm:grid-cols-2">
            <button class="rounded-xl bg-admin-forest px-4 py-2 text-sm font-semibold text-white hover:bg-admin-black" type="button" @click="loadReconciliation" :disabled="reconLoading">
              {{ reconLoading ? 'Loading...' : 'Load report' }}
            </button>
            <button class="rounded-xl border border-admin-forest px-4 py-2 text-sm font-semibold text-admin-forest hover:bg-admin-forest/10" type="button" @click="exportReconciliation" :disabled="reconExporting">
              {{ reconExporting ? 'Generating PDF...' : 'Generate PDF' }}
            </button>
          </div>
        </div>
        <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50 px-4 py-3">
          <p class="text-xs uppercase tracking-wider text-slate-500">Summary</p>
          <div class="mt-2 grid grid-cols-2 gap-3 text-sm text-slate-700">
            <div>Total items: <span class="font-semibold text-slate-900">{{ recon.summary.items_count }}</span></div>
            <div>Total in: <span class="font-semibold text-slate-900">{{ recon.summary.total_in }}</span></div>
            <div>Total out: <span class="font-semibold text-slate-900">{{ recon.summary.total_out }}</span></div>
            <div>Remaining: <span class="font-semibold text-slate-900">{{ recon.summary.total_remaining }}</span></div>
          </div>
        </div>
      </div>

      <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
          <div>
            <h3 class="text-sm font-semibold text-slate-900">Saved reports</h3>
            <p class="text-xs text-slate-500">PDFs generated by admin/sales.</p>
          </div>
        </div>
        <div v-if="reports.length === 0" class="mt-4 text-sm text-slate-400">No saved reports yet.</div>
        <div v-else class="mt-4 space-y-3">
          <div
            v-for="report in reports"
            :key="report.id"
            class="rounded-xl border border-slate-100 bg-white px-3 py-2 text-xs text-slate-600"
          >
            <div class="font-semibold text-slate-900">{{ report.period_label || 'Custom range' }}</div>
            <div class="text-slate-500">Items {{ report.items_count }} � Remaining {{ report.total_remaining }}</div>
            <a class="mt-2 inline-flex rounded-lg border border-slate-200 px-2 py-1 text-xs font-semibold text-admin-forest hover:bg-admin-forest/10" :href="report.download_url">
              Download PDF
            </a>
          </div>
        </div>
      </div>
    </section>

    <div v-if="editItem" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-4">
      <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <h4 class="text-sm font-semibold text-slate-900">Edit product</h4>
        <form class="mt-4 space-y-3" @submit.prevent="submitEdit">
          <input v-model="editItem.name" type="text" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
          <input v-model="editItem.category" type="text" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" />
          <input v-model.number="editItem.unit_price" type="number" min="0" step="0.01" class="w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-admin-forest focus:ring-2 focus:ring-admin-forest/30" required />
          <div class="flex items-center justify-end gap-2 pt-2">
            <button type="button" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50" @click="editItem = null">Cancel</button>
            <button type="submit" class="rounded-lg bg-admin-forest px-3 py-1.5 text-xs font-semibold text-white hover:bg-admin-black" :disabled="savingEdit">
              {{ savingEdit ? 'Saving...' : 'Save' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'ToongaStockDesk',
  props: {
    apiBase: { type: String, required: true },
    isAdmin: { type: Boolean, default: false }
  },
  data() {
    return {
      items: [],
      movements: [],
      reports: [],
      itemsLoading: false,
      movementsLoading: false,
      reconLoading: false,
      reconExporting: false,
      creatingItem: false,
      stockInSaving: false,
      stockOutSaving: false,
      savingEdit: false,
      editItem: null,
      itemFilters: { search: '', category: 'all', stock: 'all', limit: 100 },
      movementFilters: { type: 'all', item_id: 0, limit: 100 },
      newItem: { name: '', category: '', unit_price: '', quantity: 0 },
      stockIn: { item_id: '', quantity: 1, unit_price: '', recorded_at: '', notes: '' },
      stockOut: { item_id: '', quantity: 1, order_number: '', destination: '', recorded_at: '', notes: '' },
      reconFilters: { start_date: '', end_date: '' },
      recon: { summary: { items_count: 0, total_in: 0, total_out: 0, total_remaining: 0 } }
    }
  },
  computed: {
    categories() {
      const set = new Set()
      this.items.forEach(item => {
        const cat = (item.category || '').trim()
        if (cat) set.add(cat)
      })
      return Array.from(set).sort()
    },
    summary() {
      const totalItems = this.items.length
      const totalUnits = this.items.reduce((sum, item) => sum + Number(item.quantity || 0), 0)
      const totalValue = this.items.reduce((sum, item) => sum + (Number(item.quantity || 0) * Number(item.unit_price || 0)), 0)
      const lowStock = this.items.filter(item => Number(item.quantity || 0) > 0 && Number(item.quantity || 0) <= 5).length
      return { totalItems, totalUnits, totalValue, lowStock }
    }
  },
  mounted() {
    this.refreshAll()
  },
  methods: {
    async refreshAll() {
      await Promise.all([this.fetchItems(), this.fetchMovements(), this.fetchReports(), this.loadReconciliation()])
    },
    async fetchItems() {
      this.itemsLoading = true
      try {
        const { data } = await axios.get(`${this.apiBase}/toonga-stock/items`, { params: this.itemFilters })
        this.items = data.items || []
      } catch (error) {
        this.notify('Failed to load stock items.', 'error')
      } finally {
        this.itemsLoading = false
      }
    },
    async fetchMovements() {
      this.movementsLoading = true
      try {
        const { data } = await axios.get(`${this.apiBase}/toonga-stock/movements`, { params: this.movementFilters })
        this.movements = data.movements || []
      } catch (error) {
        this.notify('Failed to load stock movements.', 'error')
      } finally {
        this.movementsLoading = false
      }
    },
    async fetchReports() {
      try {
        const { data } = await axios.get(`${this.apiBase}/toonga-stock/reconciliation/history`)
        this.reports = data.reports || []
      } catch (error) {
        this.notify('Failed to load reports.', 'error')
      }
    },
    async createItem() {
      this.creatingItem = true
      try {
        await axios.post(`${this.apiBase}/toonga-stock/items`, this.newItem)
        this.notify('Product added to Toonga stock.', 'success')
        this.newItem = { name: '', category: '', unit_price: '', quantity: 0 }
        await this.fetchItems()
        await this.fetchMovements()
      } catch (error) {
        this.notify(error?.response?.data?.message || 'Failed to add product.', 'error')
      } finally {
        this.creatingItem = false
      }
    },
    openEdit(item) {
      this.editItem = { ...item }
    },
    async submitEdit() {
      if (!this.editItem) return
      this.savingEdit = true
      try {
        await axios.put(`${this.apiBase}/toonga-stock/items/${this.editItem.id}`, {
          name: this.editItem.name,
          category: this.editItem.category,
          unit_price: this.editItem.unit_price
        })
        this.notify('Product updated.', 'success')
        this.editItem = null
        await this.fetchItems()
      } catch (error) {
        this.notify(error?.response?.data?.message || 'Failed to update product.', 'error')
      } finally {
        this.savingEdit = false
      }
    },
    async recordStockIn() {
      this.stockInSaving = true
      try {
        await axios.post(`${this.apiBase}/toonga-stock/movements/in`, this.stockIn)
        this.notify('Stock in recorded.', 'success')
        this.stockIn = { item_id: '', quantity: 1, unit_price: '', recorded_at: '', notes: '' }
        await this.fetchItems()
        await this.fetchMovements()
      } catch (error) {
        this.notify(error?.response?.data?.message || 'Failed to record stock in.', 'error')
      } finally {
        this.stockInSaving = false
      }
    },
    async recordStockOut() {
      this.stockOutSaving = true
      try {
        await axios.post(`${this.apiBase}/toonga-stock/movements/out`, this.stockOut)
        this.notify('Stock out recorded.', 'success')
        this.stockOut = { item_id: '', quantity: 1, order_number: '', destination: '', recorded_at: '', notes: '' }
        await this.fetchItems()
        await this.fetchMovements()
      } catch (error) {
        this.notify(error?.response?.data?.message || 'Failed to record stock out.', 'error')
      } finally {
        this.stockOutSaving = false
      }
    },
    async loadReconciliation() {
      this.reconLoading = true
      try {
        const { data } = await axios.get(`${this.apiBase}/toonga-stock/reconciliation`, { params: this.reconFilters })
        this.recon = data || { summary: { items_count: 0, total_in: 0, total_out: 0, total_remaining: 0 } }
      } catch (error) {
        this.notify('Failed to load reconciliation.', 'error')
      } finally {
        this.reconLoading = false
      }
    },
    async exportReconciliation() {
      this.reconExporting = true
      try {
        const { data } = await axios.post(`${this.apiBase}/toonga-stock/reconciliation/export`, this.reconFilters)
        if (data?.report) {
          this.reports = [data.report, ...this.reports]
        }
        this.notify('Stock reconciliation PDF saved.', 'success')
      } catch (error) {
        this.notify(error?.response?.data?.message || 'Failed to generate report.', 'error')
      } finally {
        this.reconExporting = false
      }
    },
    setPresetRange(period) {
      const now = new Date()
      const start = new Date(now)
      const end = new Date(now)
      if (period === 'week') {
        const day = now.getDay()
        const diff = (day === 0 ? -6 : 1) - day
        start.setDate(now.getDate() + diff)
        end.setDate(start.getDate() + 6)
      } else {
        start.setDate(1)
        end.setMonth(start.getMonth() + 1, 0)
      }
      this.reconFilters.start_date = start.toISOString().slice(0, 10)
      this.reconFilters.end_date = end.toISOString().slice(0, 10)
      this.loadReconciliation()
    },
    quantityBadge(qty) {
      const value = Number(qty || 0)
      if (value <= 0) return 'bg-rose-100 text-rose-700'
      if (value <= 5) return 'bg-amber-100 text-amber-700'
      return 'bg-emerald-100 text-emerald-700'
    },
    formatMoney(amount) {
      const value = Number(amount || 0)
      return new Intl.NumberFormat('en-RW', { style: 'currency', currency: 'RWF', maximumFractionDigits: 0 }).format(value)
    },
    formatDate(value) {
      if (!value) return '-'
      const date = new Date(value)
      if (Number.isNaN(date.getTime())) return String(value)
      return date.toLocaleDateString('en-GB')
    },
    notify(message, type) {
      if (window.AppToast) {
        window.AppToast(message, type || 'info')
      } else {
        alert(message)
      }
    }
  }
}
</script>
