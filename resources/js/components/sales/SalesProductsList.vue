<template>
  <SalesLayout pageTitle="Products" pageDescription="Read-only list of marketplace products">
    <template #headerActions>
      <button
        @click="openModal"
        class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m6-6H6" />
        </svg>
        Add Product
      </button>
    </template>
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm">
      <div class="p-5 border-b border-gray-100 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-col sm:flex-row gap-3 flex-1">
          <input
            v-model="filters.search"
            @keyup.enter="refresh"
            type="search"
            placeholder="Search by name or SKU"
            class="w-full sm:max-w-xs border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
          />
          <select
            v-model="filters.vendor_id"
            @change="refresh"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
          >
            <option value="">All vendors</option>
            <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
              {{ vendor.business_name }}
            </option>
          </select>
          <select
            v-model="filters.category"
            @change="refresh"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
          >
            <option value="">All categories</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
          </select>
        </div>
        <div class="flex items-center gap-3">
          <label class="text-sm text-gray-600">Per page</label>
          <select
            v-model.number="pagination.perPage"
            @change="refresh(1)"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm"
          >
            <option :value="10">10</option>
            <option :value="20">20</option>
            <option :value="50">50</option>
          </select>
        </div>
      </div>

      <div v-if="loading" class="p-10 text-center text-gray-500">Loading products…</div>

      <div v-else class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Product</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Vendor</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Category</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Price</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Status</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Created</th>
              <th class="px-4 py-3 text-left font-semibold text-gray-500 uppercase text-xs">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="product in products" :key="product.id">
              <td class="px-4 py-3">
                <div class="flex items-center gap-3">
                  <div class="w-12 h-12 rounded-lg border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center text-xs font-semibold text-slate-500">
                    <img
                      v-if="getProductImage(product)"
                      :src="getProductImage(product)"
                      :alt="product.name"
                      class="w-full h-full object-cover"
                      loading="lazy"
                    />
                    <span v-else>{{ (product.name || '?').slice(0,1).toUpperCase() }}</span>
                  </div>
                  <div class="font-semibold text-gray-900">
                    <div>{{ product.name }}</div>
                    <div v-if="product.sku" class="text-xs text-gray-500">SKU: {{ product.sku }}</div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3 text-gray-600">{{ product.vendor?.business_name || '—' }}</td>
              <td class="px-4 py-3 text-gray-600">{{ product.category?.name || '—' }}</td>
              <td class="px-4 py-3 font-semibold text-gray-900">{{ formatCurrency(product.price) }}</td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                  :class="statusClass(product)"
                >
                  {{ statusLabel(product) }}
                </span>
              </td>
              <td class="px-4 py-3 text-gray-600">{{ formatDate(product.created_at) }}</td>
              <td class="px-4 py-3">
                <button
                  type="button"
                  class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 hover:border-indigo-400 hover:text-indigo-600 transition"
                  @click="startEdit(product)"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2 2 0 012.828 2.828L11.828 13.828a4 4 0 01-1.414.94l-3.47 1.243a.5.5 0 01-.634-.634l1.243-3.47A4 4 0 018.172 9.17L9 11z" />
                  </svg>
                  Edit
                </button>
              </td>
            </tr>
            <tr v-if="!products.length">
              <td colspan="7" class="px-4 py-10 text-center text-gray-500">No products found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="p-4 border-t border-gray-100 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div class="text-sm text-gray-500">
          Page {{ pagination.page }} of {{ pagination.lastPage }} &middot; {{ pagination.total }} products
        </div>
        <div class="flex gap-2">
          <button
            @click="changePage(pagination.page - 1)"
            :disabled="pagination.page === 1"
            class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === 1 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'"
          >
            Previous
          </button>
          <button
            @click="changePage(pagination.page + 1)"
            :disabled="pagination.page === pagination.lastPage"
            class="px-3 py-1.5 rounded border text-sm"
            :class="pagination.page === pagination.lastPage ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'border-gray-300 text-gray-700 hover:bg-gray-50'"
          >
            Next
          </button>
        </div>
      </div>
    </div>

    <!-- Create Product Modal -->
    <transition name="fade">
      <div
        v-if="showCreateModal"
        class="fixed inset-0 z-50 bg-black/40 px-4 py-6 overflow-y-auto"
      >
        <div class="w-full max-w-3xl mx-auto rounded-2xl bg-white shadow-2xl flex flex-col">
          <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4 sticky top-0 bg-white rounded-t-2xl">
            <div>
              <p class="text-sm uppercase tracking-wide text-slate-500">
                {{ isEditing ? 'Edit product' : 'New product' }}
              </p>
              <h3 class="text-xl font-semibold text-slate-900">
                {{ isEditing ? 'Send updates for approval' : 'Submit for approval' }}
              </h3>
            </div>
            <button class="text-slate-400 hover:text-slate-600" @click="closeModal">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="px-6 py-5 space-y-6 overflow-y-auto relative" style="max-height: 70vh;">
            <div
              v-if="modalLoading"
              class="absolute inset-0 z-10 rounded-b-2xl bg-white/80 backdrop-blur-sm flex items-center justify-center text-sm font-medium text-slate-500"
            >
              Loading product…
            </div>
            <div v-if="formErrors" class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm text-red-700">
              {{ formErrors }}
            </div>
            <div
              v-if="isEditing"
              class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700"
            >
              Updates move this product back to pending until an admin re-approves it.
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Product name
                <input
                  v-model="form.name"
                  type="text"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                  placeholder="e.g., Deluxe coffee beans"
                />
              </label>
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Price (RWF)
                <input
                  v-model="form.price"
                  type="number"
                  min="0"
                  step="1"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                />
              </label>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Custom slug
                <input
                  v-model="form.slug"
                  type="text"
                  placeholder="leave blank to auto generate"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                />
              </label>
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                SKU
                <input
                  v-model="form.sku"
                  type="text"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                />
              </label>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Vendor
                <select
                  v-model="form.vendor_id"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                >
                  <option value="">Select vendor</option>
                  <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
                    {{ vendor.business_name }}
                  </option>
                </select>
              </label>
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Category
                <select
                  v-model="form.category_id"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                >
                  <option value="">Select category</option>
                  <option v-for="category in availableCategories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
              </label>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Subcategory
                <select
                  v-model="form.subcategory_id"
                  :disabled="!form.category_id"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                >
                  <option value="">Select subcategory</option>
                  <option v-for="sub in availableSubcategories" :key="sub.id" :value="sub.id">
                    {{ sub.name }}
                  </option>
                </select>
              </label>
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Sale price (optional)
                <input
                  v-model="form.sale_price"
                  type="number"
                  min="0"
                  step="1"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                />
              </label>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Quantity in stock
                <input
                  v-model.number="form.quantity"
                  type="number"
                  min="0"
                  step="1"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                />
              </label>
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Commission rate (%)
                <input
                  v-model="form.commission_rate"
                  type="number"
                  min="0"
                  max="100"
                  step="0.1"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                />
              </label>
            </div>
            <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
              Short description
              <textarea
                v-model="form.short_description"
                rows="2"
                class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                placeholder="Optional teaser copy"
              ></textarea>
            </label>
            <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
              Description
              <textarea
                v-model="form.description"
                rows="4"
                class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                placeholder="What makes this product special?"
              ></textarea>
            </label>
            <section v-if="attributes.length">
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-sm font-semibold text-slate-900">Attributes</p>
                  <p class="text-xs text-slate-500">Choose which attributes apply and set their values.</p>
                </div>
                <span v-if="attributesLoading" class="text-xs text-slate-400">Loading…</span>
              </div>
              <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <article
                  v-for="attr in attributes"
                  :key="attr.id"
                  class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
                >
                  <div class="flex items-start justify-between gap-3">
                    <div>
                      <div class="flex items-center gap-2">
                        <h4 class="font-semibold text-slate-900">{{ attr.name }}</h4>
                        <span v-if="attr.input_type" class="text-xs text-indigo-600 uppercase tracking-wide">{{ attr.input_type }}</span>
                      </div>
                      <p v-if="attr.subcategory_name" class="text-xs text-slate-400">Linked to {{ attr.subcategory_name }}</p>
                    </div>
                    <label class="inline-flex items-center gap-1 text-xs text-slate-500">
                      <input
                        type="checkbox"
                        class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500"
                        :checked="isAttributeActive(attr)"
                        :disabled="attr.is_required"
                        @change="toggleAttribute(attr, $event.target.checked)"
                      />
                      Include
                    </label>
                  </div>
                  <div
                    class="mt-4 space-y-3"
                    :class="{ 'opacity-40 pointer-events-none': !isAttributeActive(attr) }"
                  >
                    <template v-if="attr.options && attr.options.length">
                      <div class="flex flex-wrap gap-2">
                        <button
                          v-for="option in attr.options"
                          :key="option.id || option.value"
                          type="button"
                          class="rounded-full border px-3 py-1 text-xs font-medium transition"
                          :class="isOptionSelected(attr, option) ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-slate-200 text-slate-600 hover:border-slate-300'"
                          @click="toggleOption(attr, option)"
                        >
                          {{ option.label || option.value || option }}
                        </button>
                      </div>
                    </template>
                    <template v-else>
                      <input
                        :value="attributeValues[attr.id] || ''"
                        @input="setAttributeValue(attr, $event.target.value)"
                        type="text"
                        class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                        :placeholder="'Enter ' + attr.name"
                      />
                    </template>
                  </div>
                </article>
              </div>
            </section>
            <div class="grid gap-4 sm:grid-cols-2">
              <label class="flex items-center gap-3 text-sm font-medium text-slate-700">
                <input type="checkbox" v-model="form.featured" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                Mark as featured
              </label>
              <div class="flex items-center gap-3">
                <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                  <input type="checkbox" v-model="form.miles_enabled" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                  Enable miles
                </label>
                <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                  <input type="checkbox" v-model="form.cashback_enabled" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                  Enable cashback
                </label>
              </div>
            </div>
            <div v-if="form.cashback_enabled" class="grid gap-4 sm:grid-cols-2">
              <label class="flex flex-col gap-1 text-sm font-medium text-slate-700">
                Cashback percentage
                <input
                  v-model="form.cashback_percentage"
                  type="number"
                  min="0"
                  max="100"
                  step="0.1"
                  class="rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                />
              </label>
              <div class="text-xs text-slate-500 flex items-center">
                Customers will earn this percentage back once the contract team approves the product.
              </div>
            </div>
            <div class="space-y-2">
              <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-700">Product images</p>
                <button
                  class="text-xs font-medium text-indigo-600 hover:text-indigo-800"
                  type="button"
                  @click="addImageField"
                >
                  + Add image
                </button>
              </div>
              <div v-for="(url, index) in form.image_urls" :key="`image-${index}`" class="flex items-center gap-2">
                <input
                  v-model="form.image_urls[index]"
                  type="url"
                  placeholder="https://..."
                  class="flex-1 rounded-lg border border-slate-200 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200"
                />
                <button
                  v-if="form.image_urls.length > 1"
                  type="button"
                  class="rounded-full border border-slate-200 px-2 py-1 text-xs text-slate-500 hover:text-slate-700"
                  @click="removeImageField(index)"
                >
                  Remove
                </button>
              </div>
            </div>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 px-6 py-4 sticky bottom-0 bg-white rounded-b-2xl">
            <p class="text-xs text-slate-500">Products submitted here enter the approval queue and stay in <span class="font-semibold text-amber-600">pending</span> until reviewed.</p>
            <div class="flex gap-2">
              <button
                class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50"
                @click="closeModal"
              >
                Cancel
              </button>
              <button
                class="rounded-full bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-500 disabled:opacity-50"
                :disabled="submitting || !isFormValid"
                @click="submitProduct"
              >
                <span v-if="submitting" class="inline-flex items-center gap-2">
                  <svg class="w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a12 12 0 00-12 12h4z"></path>
                  </svg>
                  {{ isEditing ? 'Updating...' : 'Saving...' }}
                </span>
                <span v-else>{{ isEditing ? 'Update product' : 'Submit product' }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </SalesLayout>
</template>

<script>
import axios from 'axios'
import SalesLayout from './SalesLayout.vue'

export default {
  name: 'SalesProductsList',
  components: { SalesLayout },
  data() {
    return {
      products: [],
      vendors: [],
      categories: [],
      subcategories: [],
      vendorCategories: {},
      attributes: [],
      attributesLoading: false,
      attributeValues: {},
      activeAttributes: {},
      loading: false,
      filters: {
        search: '',
        vendor_id: '',
        category: '',
      },
      pagination: {
        page: 1,
        perPage: 20,
        lastPage: 1,
        total: 0,
      },
      showCreateModal: false,
      modalLoading: false,
      submitting: false,
      formErrors: '',
      isEditing: false,
      editingProductId: null,
      suspendAttributeWatch: false,
      form: {
        name: '',
        slug: '',
        sku: '',
        price: '',
        sale_price: '',
        quantity: 0,
        vendor_id: '',
        category_id: '',
        subcategory_id: '',
        description: '',
        short_description: '',
        commission_rate: '',
        cashback_enabled: false,
        cashback_percentage: '',
        miles_enabled: false,
        featured: false,
        image_urls: [''],
      },
    }
  },
  watch: {
    'form.category_id'(newVal) {
      if (this.suspendAttributeWatch) return
      if (!newVal) {
        this.form.subcategory_id = ''
        this.attributes = []
        this.attributeValues = {}
        this.activeAttributes = {}
      } else if (
        this.form.subcategory_id &&
        !this.availableSubcategories.some((sub) => String(sub.id) === String(this.form.subcategory_id))
      ) {
        this.form.subcategory_id = ''
      }
      this.fetchAttributes()
    },
    'form.cashback_enabled'(enabled) {
      if (!enabled) {
        this.form.cashback_percentage = ''
      }
    },
    'form.subcategory_id'() {
      if (this.suspendAttributeWatch) return
      this.fetchAttributes()
    },
    'form.vendor_id'(newVendor) {
      if (!newVendor) {
        this.form.category_id = ''
        this.form.subcategory_id = ''
        return
      }
      const allowed = this.vendorCategories[newVendor]
      if (Array.isArray(allowed) && allowed.length) {
        const currentCategory = this.form.category_id
        if (!allowed.map(String).includes(String(currentCategory))) {
          this.form.category_id = ''
          this.form.subcategory_id = ''
        }
      }
    },
  },
  mounted() {
    this.loadLookups()
    this.fetchProducts()
  },
  methods: {
    async loadLookups() {
      try {
        const [vendorsRes, categoriesRes, subcategoriesRes] = await Promise.all([
          axios.get('/api/sales/vendors-simple', { params: { limit: 200 }, withCredentials: true }),
          axios.get('/api/sales/categories', { withCredentials: true }),
          axios.get('/api/sales/subcategories', { withCredentials: true }),
        ])
        const vendorPayload = vendorsRes.data?.vendors || []
        const eligibleVendors = vendorPayload.filter((vendor) => {
          const status = (vendor.status || '').toLowerCase()
          const contractStatus = (vendor.contract_status || '').toLowerCase()
          return status === 'approved' && contractStatus === 'approved'
        })
        this.vendors = eligibleVendors
        this.vendorCategories = eligibleVendors.reduce((acc, vendor) => {
          acc[vendor.id] = vendor.category_ids || []
          return acc
        }, {})
        this.categories = categoriesRes.data?.categories || []
        this.subcategories = subcategoriesRes.data?.subcategories || []
      } catch (error) {
        console.error('Failed to load lookups', error)
      }
    },
    async fetchProducts() {
      this.loading = true
      try {
        const { data } = await axios.get('/api/sales/products', {
          params: {
            page: this.pagination.page,
            per_page: this.pagination.perPage,
            search: this.filters.search || undefined,
            vendor_id: this.filters.vendor_id || undefined,
            category_id: this.filters.category || undefined,
          },
          withCredentials: true,
        })
        this.products = data.products?.data || data.data || []
        const meta = data.products || data
        this.pagination.lastPage = meta.last_page || 1
        this.pagination.total = meta.total || this.products.length
      } catch (error) {
        console.error('Failed to load products', error)
        this.products = []
      } finally {
        this.loading = false
      }
    },
    refresh(page = this.pagination.page) {
      this.pagination.page = page
      this.fetchProducts()
    },
    async fetchAttributes() {
      if (!this.form.category_id) {
        this.attributes = []
        this.attributeValues = {}
        this.activeAttributes = {}
        return
      }
      this.attributesLoading = true
      try {
        const params = {
          category_id: this.form.category_id,
          subcategory_id: this.form.subcategory_id || undefined,
        }
        const { data } = await axios.get('/api/sales/attributes', { params, withCredentials: true })
        const newAttributes = data.attributes || []
        const existingValues = { ...this.attributeValues }
        const existingActive = { ...this.activeAttributes }
        newAttributes.forEach((attr) => {
          if (attr.is_required) {
            existingActive[attr.id] = true
          }
          if (attr.options && Array.isArray(attr.options)) {
            attr.options = attr.options.map((opt) => ({
              id: opt.id ?? opt.value ?? opt,
              label: opt.label ?? opt.value ?? opt,
              value: opt.value ?? opt.id ?? opt,
            }))
          }
        })
        this.attributes = newAttributes
        this.attributeValues = Object.fromEntries(
          Object.entries(existingValues).filter(([key]) =>
            newAttributes.some((attr) => String(attr.id) === String(key))
          )
        )
        this.activeAttributes = Object.fromEntries(
          Object.entries(existingActive).filter(([key]) =>
            newAttributes.some((attr) => String(attr.id) === String(key))
          )
        )
      } catch (error) {
        console.error('Failed to load attributes', error)
        this.attributes = []
        this.attributeValues = {}
        this.activeAttributes = {}
      } finally {
        this.attributesLoading = false
      }
    },
    changePage(page) {
      if (page < 1 || page > this.pagination.lastPage) return
      this.pagination.page = page
      this.fetchProducts()
    },
    formatCurrency(value) {
      return 'RWF ' + Number(value || 0).toLocaleString()
    },
    formatDate(value) {
      if (!value) return '—'
      const d = new Date(value)
      return isNaN(d.getTime()) ? '—' : d.toLocaleDateString()
    },
    statusLabel(product) {
      const approval = (product.approval_status || product.status || '').toLowerCase()
      if (approval === 'approved' || approval === 'active') return 'Approved'
      if (approval === 'pending') return 'Pending'
      if (approval === 'rejected' || approval === 'inactive') return 'Rejected'
      return approval ? approval.charAt(0).toUpperCase() + approval.slice(1) : 'Unknown'
    },
    statusClass(product) {
      const approval = (product.approval_status || product.status || '').toLowerCase()
      return {
        'bg-green-100 text-green-800': approval === 'approved' || approval === 'active',
        'bg-yellow-100 text-yellow-800': approval === 'pending',
        'bg-red-100 text-red-800': approval === 'rejected' || approval === 'inactive',
        'bg-gray-100 text-gray-800': !approval,
      }
    },
    getProductImage(product) {
      if (!product) return null
      if (product.image_url) return product.image_url
      if (product.featured_image_url) return product.featured_image_url
      if (product.featured_image) {
        if (/^https?:\/\//i.test(product.featured_image)) return product.featured_image
        return `/storage/${product.featured_image.replace(/^\/+/, '')}`
      }
      if (Array.isArray(product.images) && product.images.length) {
        const first = product.images[0]
        if (typeof first === 'string') {
          return /^https?:\/\//i.test(first) ? first : `/storage/${first.replace(/^\/+/, '')}`
        }
        if (first?.path) {
          return /^https?:\/\//i.test(first.path) ? first.path : `/storage/${first.path.replace(/^\/+/, '')}`
        }
      }
      return null
    },
    isAttributeActive(attr) {
      if (attr.is_required) return true
      return Boolean(this.activeAttributes[attr.id])
    },
    toggleAttribute(attr, isActive) {
      if (attr.is_required) return
      if (isActive) {
        this.activeAttributes = { ...this.activeAttributes, [attr.id]: true }
      } else {
        const { [attr.id]: _, ...restActive } = this.activeAttributes
        const { [attr.id]: __, ...restValues } = this.attributeValues
        this.activeAttributes = restActive
        this.attributeValues = restValues
      }
    },
    isOptionSelected(attr, option) {
      const val = this.attributeValues[attr.id]
      if (Array.isArray(val)) {
        return val.includes(option.id || option.value || option)
      }
      return val === (option.id || option.value || option)
    },
    toggleOption(attr, option) {
      const optionId = option.id || option.value || option
      const current = this.attributeValues[attr.id]
      if (Array.isArray(current)) {
        if (current.includes(optionId)) {
          this.attributeValues = {
            ...this.attributeValues,
            [attr.id]: current.filter((id) => id !== optionId),
          }
        } else {
          this.attributeValues = {
            ...this.attributeValues,
            [attr.id]: [...current, optionId],
          }
        }
      } else if (current === optionId) {
        const { [attr.id]: _, ...rest } = this.attributeValues
        this.attributeValues = rest
      } else if (current) {
        this.attributeValues = {
          ...this.attributeValues,
          [attr.id]: [current, optionId],
        }
      } else {
        this.attributeValues = {
          ...this.attributeValues,
          [attr.id]: [optionId],
        }
      }
    },
    attributeHasValue(attr) {
      const val = this.attributeValues[attr.id]
      if (Array.isArray(val)) return val.length > 0
      return val !== undefined && val !== null && String(val).trim() !== ''
    },
    setAttributeValue(attr, value) {
      this.attributeValues = { ...this.attributeValues, [attr.id]: value }
    },
    buildAttributePayload() {
      const payload = {}
      this.attributes.forEach((attr) => {
        if (!this.isAttributeActive(attr)) return
        const val = this.attributeValues[attr.id]
        if (Array.isArray(val)) {
          if (val.length) payload[attr.id] = val
          return
        }
        if (val !== undefined && val !== null && String(val).trim() !== '') {
          payload[attr.id] = val
        }
      })
      return payload
    },
    openModal() {
      this.resetForm()
      this.formErrors = ''
      this.isEditing = false
      this.editingProductId = null
      this.modalLoading = false
      this.showCreateModal = true
    },
    async startEdit(product) {
      if (!product || !product.id) return
      this.resetForm()
      this.formErrors = ''
      this.isEditing = true
      this.editingProductId = product.id
      this.showCreateModal = true
      this.modalLoading = true
      this.suspendAttributeWatch = true
      let loaded = false
      try {
        const { data } = await axios.get(`/api/sales/products/${product.id}`, { withCredentials: true })
        const payload = data.product || {}
        const mapped = {
          name: payload.name || '',
          slug: payload.slug || '',
          sku: payload.sku || '',
          price: payload.price ?? '',
          sale_price: payload.sale_price ?? '',
          quantity: payload.quantity ?? payload.stock_quantity ?? 0,
          vendor_id: payload.vendor_id ?? '',
          category_id: payload.category_id ?? '',
          subcategory_id: payload.subcategory_id ?? '',
          description: payload.description || '',
          short_description: payload.short_description || '',
          commission_rate: payload.commission_rate ?? '',
          cashback_enabled: Boolean(payload.cashback_enabled ?? payload.can_have_cashback ?? false),
          cashback_percentage: payload.cashback_percentage ?? '',
          miles_enabled: Boolean(payload.miles_enabled ?? payload.can_have_miles ?? false),
          featured: Boolean(payload.featured ?? payload.is_featured ?? false),
        }
        this.form = { ...this.form, ...mapped }

        if (!this.form.cashback_enabled) {
          this.form.cashback_percentage = ''
        }

        const rawImages = Array.isArray(payload.image_urls)
          ? payload.image_urls
          : Array.isArray(payload.images)
            ? payload.images
            : []
        const normalizedImages = rawImages
          .map((entry) => {
            if (typeof entry === 'string') return entry
            if (entry && typeof entry === 'object') {
              return entry.url || entry.path || entry.value || ''
            }
            return ''
          })
          .filter((url) => typeof url === 'string' && url.trim() !== '')

        if (!normalizedImages.length && payload.featured_image) {
          normalizedImages.push(payload.featured_image)
        }

        this.form.image_urls = normalizedImages.length ? normalizedImages : ['']

        this.attributeValues = data.attribute_values || {}
        this.activeAttributes = Object.keys(this.attributeValues || {}).reduce((acc, key) => {
          acc[key] = true
          return acc
        }, {})

        loaded = true
      } catch (error) {
        console.error('Failed to load product', error)
        const message = error?.response?.data?.message || 'Unable to load product for editing.'
        this.formErrors = message
        alert(message)
        this.closeModal()
      } finally {
        this.suspendAttributeWatch = false
      }

      if (loaded) {
        try {
          await this.fetchAttributes()
        } finally {
          this.modalLoading = false
        }
      }
    },
    closeModal() {
      if (this.submitting) return
      this.showCreateModal = false
      this.isEditing = false
      this.editingProductId = null
      this.modalLoading = false
      this.formErrors = ''
      this.resetForm()
    },
    resetForm() {
      this.suspendAttributeWatch = true
      this.form = {
        name: '',
        slug: '',
        sku: '',
        price: '',
        sale_price: '',
        quantity: 0,
        vendor_id: '',
        category_id: '',
        subcategory_id: '',
        description: '',
        short_description: '',
        commission_rate: '',
        cashback_enabled: false,
        cashback_percentage: '',
        miles_enabled: false,
        featured: false,
        image_urls: [''],
      }
      this.attributeValues = {}
      this.activeAttributes = {}
      this.suspendAttributeWatch = false
    },
    async submitProduct() {
      if (!this.isFormValid || this.submitting) return
      this.submitting = true
      this.formErrors = ''
      try {
        const imageUrls = this.form.image_urls.map((url) => url.trim()).filter(Boolean)
        const quantityValue = this.form.quantity !== '' && this.form.quantity !== null
          ? Number(this.form.quantity)
          : undefined
        const attributePayload = this.buildAttributePayload()
        const payload = {
          name: this.form.name.trim(),
          slug: this.form.slug?.trim() || undefined,
          sku: this.form.sku?.trim() || undefined,
          price: Number(this.form.price),
          sale_price: this.form.sale_price ? Number(this.form.sale_price) : undefined,
          vendor_id: this.form.vendor_id,
          category_id: this.form.category_id,
          subcategory_id: this.form.subcategory_id || undefined,
          description: this.form.description,
          short_description: this.form.short_description || undefined,
          commission_rate: this.form.commission_rate ? Number(this.form.commission_rate) : undefined,
          cashback_enabled: this.form.cashback_enabled,
          cashback_percentage: this.form.cashback_enabled && this.form.cashback_percentage !== ''
            ? Number(this.form.cashback_percentage)
            : undefined,
          miles_enabled: this.form.miles_enabled,
          featured: this.form.featured,
          status: 'pending',
          approval_status: 'pending',
        }
        if (Number.isFinite(quantityValue)) {
          payload.quantity = quantityValue
          payload.stock_quantity = quantityValue
        }
        if (imageUrls.length) {
          payload.image_urls = imageUrls
        }
        if (Object.keys(attributePayload).length) {
          payload.attribute_values = attributePayload
        }

        const url = this.isEditing && this.editingProductId
          ? `/api/sales/products/${this.editingProductId}`
          : '/api/sales/products'
        const method = this.isEditing ? 'put' : 'post'
        await axios[method](url, payload, { withCredentials: true })
        const targetPage = this.isEditing ? this.pagination.page : 1
        this.closeModal()
        this.refresh(targetPage)
      } catch (error) {
        console.error('Failed to create product', error)
        this.formErrors = error?.response?.data?.message || 'Failed to save product, please try again.'
      } finally {
        this.submitting = false
      }
    },
    addImageField() {
      this.form.image_urls.push('')
    },
    removeImageField(index) {
      if (this.form.image_urls.length <= 1) return
      this.form.image_urls.splice(index, 1)
    },
  },
  computed: {
    availableCategories() {
      const allowed = this.vendorCategories[this.form.vendor_id]
      if (!allowed || !allowed.length) return this.categories
      const allowedIds = allowed.map((id) => String(id))
      return this.categories.filter((cat) => allowedIds.includes(String(cat.id)))
    },
    availableSubcategories() {
      if (!this.form.category_id) return []
      return this.subcategories.filter(
        (sub) => String(sub.category_id) === String(this.form.category_id)
      )
    },
    isFormValid() {
      const priceOk = Number(this.form.price) > 0
      const quantityOk = this.form.quantity === '' || Number(this.form.quantity) >= 0
      const cashbackOk = !this.form.cashback_enabled || Number(this.form.cashback_percentage) >= 0
      const requiredAttributesOk = this.attributes
        .filter((attr) => attr.is_required)
        .every((attr) => this.attributeHasValue(attr))
      return Boolean(
        this.form.name.trim() &&
        priceOk &&
        quantityOk &&
        this.form.vendor_id &&
        this.form.category_id &&
        this.form.description.trim() &&
        cashbackOk &&
        requiredAttributesOk
      )
    },
  },
}
</script>
