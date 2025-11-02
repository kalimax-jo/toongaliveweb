<template>
  <SalesLayout pageTitle="Sales Dashboard" pageDescription="Create vendors and products; view orders, payments, and contracts">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
      <div class="bg-white border border-gray-200 rounded-xl p-5">
        <h3 class="font-semibold mb-3">Add Vendor</h3>
        <form @submit.prevent="submitVendor" class="space-y-3">
          <input v-model="vendorForm.business_name" placeholder="Business Name" class="input" required />
          <input v-model="vendorForm.contact_name" placeholder="Contact Name" class="input" required />
          <input v-model="vendorForm.email" type="email" placeholder="Email" class="input" required />
          <input v-model="vendorForm.phone" placeholder="Phone" class="input" required />
          <select v-model="vendorForm.category_id" class="input" required>
            <option value="" disabled>Select Category</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
          <textarea v-model="vendorForm.description" placeholder="Description" class="input"></textarea>
          <button :disabled="submittingVendor" class="btn">Create Vendor</button>
        </form>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl p-5 lg:col-span-2">
        <h3 class="font-semibold mb-3">Add Product</h3>
        <form @submit.prevent="submitProduct" class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <input v-model="productForm.name" placeholder="Product Name" class="input" required />
          <input v-model.number="productForm.price" type="number" step="0.01" placeholder="Price" class="input" required />
          <select v-model="productForm.vendor_id" class="input" required>
            <option value="" disabled>Select Vendor</option>
            <option v-for="v in vendorsBasic" :key="v.id" :value="v.id">{{ v.business_name }}</option>
          </select>
          <select v-model="productForm.category_id" class="input" required>
            <option value="" disabled>Select Category</option>
            <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
          <textarea v-model="productForm.description" placeholder="Description" class="input md:col-span-2"></textarea>
          <div class="md:col-span-2">
            <button :disabled="submittingProduct" class="btn">Create Product (Pending)</button>
          </div>
        </form>
      </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
      <div class="bg-white border border-gray-200 rounded-xl">
        <div class="p-4 border-b"><h3 class="font-semibold">Recent Products</h3></div>
        <div class="p-4">
          <div v-if="recent.products.length === 0" class="text-gray-500 text-sm">No products yet.</div>
          <ul>
            <li v-for="p in recent.products" :key="p.id" class="py-2 border-b last:border-0">
              <div class="flex justify-between"><span>{{ p.name }}</span><span class="text-gray-600">RWF {{ Number(p.price||0).toLocaleString() }}</span></div>
            </li>
          </ul>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl">
        <div class="p-4 border-b"><h3 class="font-semibold">Recent Vendors</h3></div>
        <div class="p-4">
          <div v-if="recent.vendors.length === 0" class="text-gray-500 text-sm">No vendors yet.</div>
          <ul>
            <li v-for="v in recent.vendors" :key="v.id" class="py-2 border-b last:border-0">
              <div class="flex justify-between"><span>{{ v.business_name }}</span><span class="text-gray-600 uppercase">{{ v.status }}</span></div>
            </li>
          </ul>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl">
        <div class="p-4 border-b"><h3 class="font-semibold">Recent Orders</h3></div>
        <div class="p-4">
          <ul>
            <li v-for="o in recent.orders" :key="o.id" class="py-2 border-b last:border-0">
              <div class="flex justify-between"><span>#{{ o.order_number }}</span><span class="text-gray-600">RWF {{ Number(o.total_amount||0).toLocaleString() }}</span></div>
            </li>
          </ul>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl">
        <div class="p-4 border-b"><h3 class="font-semibold">Recent Payments</h3></div>
        <div class="p-4">
          <ul>
            <li v-for="pay in recent.payments" :key="pay.id" class="py-2 border-b last:border-0">
              <div class="flex justify-between"><span class="uppercase">{{ pay.payment_type }}</span><span class="text-gray-600">RWF {{ Number(pay.amount||0).toLocaleString() }}</span></div>
            </li>
          </ul>
        </div>
      </div>
      <div class="bg-white border border-gray-200 rounded-xl xl:col-span-2">
        <div class="p-4 border-b"><h3 class="font-semibold">Contracts Signed/Approved</h3></div>
        <div class="p-4 overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead><tr><th class="text-left p-2">Vendor</th><th class="text-left p-2">Status</th><th class="text-left p-2">Signed At</th></tr></thead>
            <tbody>
              <tr v-for="c in recent.contracts" :key="c.id" class="border-t">
                <td class="p-2">{{ c.vendor?.business_name || c.vendor_id }}</td>
                <td class="p-2 uppercase">{{ c.status }}</td>
                <td class="p-2">{{ formatDate(c.contract_signed_at || c.contract_uploaded_at || c.contract_approved_at) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </SalesLayout>
</template>

<script>
import SalesLayout from './SalesLayout.vue'
import axios from 'axios'

export default {
  name: 'SalesDashboard',
  components: { SalesLayout },
  data() {
    return {
      categories: [],
      vendorsBasic: [],
      recent: { products: [], vendors: [], orders: [], payments: [], contracts: [] },
      vendorForm: { business_name: '', contact_name: '', email: '', phone: '', category_id: '', description: '' },
      productForm: { name: '', price: '', vendor_id: '', category_id: '', description: '' },
      submittingVendor: false,
      submittingProduct: false,
    }
  },
  mounted() {
    this.loadOverview();
    this.loadBasics();
  },
  methods: {
    async loadOverview() {
      try {
        const r = await axios.get('/api/sales/overview');
        this.recent = r.data.recent || this.recent
      } catch (e) { console.error(e) }
    },
    async loadBasics() {
      try {
        const [cats, vends] = await Promise.all([
          axios.get('/api/categories'),
          axios.get('/api/sales/vendors', { params: { per_page: 100 } }),
        ]);
        this.categories = cats.data?.data || cats.data?.categories || []
        const vResp = vends.data?.vendors
        this.vendorsBasic = Array.isArray(vResp?.data) ? vResp.data : []
      } catch (e) { console.error(e) }
    },
    async submitVendor() {
      try {
        this.submittingVendor = true
        await axios.post('/api/sales/vendors', this.vendorForm)
        this.vendorForm = { business_name: '', contact_name: '', email: '', phone: '', category_id: '', description: '' }
        this.loadOverview(); this.loadBasics();
        alert('Vendor created (pending approval).')
      } catch (e) { alert(e.response?.data?.message || 'Failed to create vendor') }
      finally { this.submittingVendor = false }
    },
    async submitProduct() {
      try {
        this.submittingProduct = true
        await axios.post('/api/sales/products', this.productForm)
        this.productForm = { name: '', price: '', vendor_id: '', category_id: '', description: '' }
        this.loadOverview();
        alert('Product created (pending approval).')
      } catch (e) { alert(e.response?.data?.message || 'Failed to create product') }
      finally { this.submittingProduct = false }
    },
    formatDate(d) { if (!d) return ''; const dt = new Date(d); return isNaN(dt) ? '' : dt.toLocaleString() }
  }
}
</script>

<style scoped>
.input { @apply w-full border border-gray-300 rounded-md px-3 py-2 text-sm; }
.btn { @apply inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700; }
</style>

