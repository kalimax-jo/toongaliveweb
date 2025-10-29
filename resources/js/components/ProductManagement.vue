<template>
  <AdminLayout 
    pageTitle="Products" 
    pageDescription="Manage your product catalog"
    activePage="Products"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <button 
        @click="addNewProduct"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center space-x-2"
      >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
        <span>Add New Product</span>
      </button>
    </template>
    
    <!-- Main Content -->
    <div class="product-management">

    <div class="bg-white rounded-lg shadow p-4">
      <div class="flex justify-between items-center mb-6">
        <div class="flex-1">
          <h2 class="text-lg font-semibold flex items-center">
            <span class="mr-2">
              <i class="fa-solid fa-shopping-bag"></i>
            </span>
            Product Management
          </h2>
        </div>
      </div>

      <!-- Filters -->
      <div class="flex flex-wrap gap-4 mb-6">
        <div class="w-full md:w-auto">
          <select v-model="filters.status" class="w-full md:w-48 border border-gray-300 rounded px-3 py-2">
            <option value="all">All Status</option>
            <option value="draft">Draft</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
          </select>
        </div>
        <div class="w-full md:w-auto">
          <select v-model="filters.category" class="w-full md:w-48 border border-gray-300 rounded px-3 py-2">
            <option value="">All Categories</option>
            <option v-for="category in categories" :key="category.id" :value="category.id">
              {{ category.name }}
            </option>
          </select>
        </div>
        <div class="w-full md:w-auto">
          <select v-model="filters.vendor" class="w-full md:w-48 border border-gray-300 rounded px-3 py-2">
            <option value="">All Vendors</option>
            <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
              {{ vendor.business_name }}
            </option>
          </select>
        </div>
        <div class="w-full md:w-auto flex-1">
          <div class="flex">
            <input v-model="filters.search" type="text" placeholder="Search..." class="flex-1 border border-gray-300 rounded-l px-3 py-2">
            <button @click="getProducts" class="bg-blue-500 text-white rounded-r px-4 py-2 hover:bg-blue-600">
              Filter
            </button>
          </div>
        </div>
      </div>

      <!-- Bulk Actions -->
      <div class="flex justify-between items-center mb-4">
        <div class="flex items-center">
          <select v-model="bulkAction" class="border border-gray-300 rounded-l px-3 py-2 focus:outline-none">
            <option value="">Bulk Action</option>
            <option value="activate">Activate</option>
            <option value="deactivate">Deactivate</option>
            <option value="delete">Delete</option>
          </select>
          <button 
            @click="applyBulkAction" 
            class="bg-gray-200 text-gray-800 rounded-r px-3 py-2 hover:bg-gray-300 disabled:opacity-50"
            :disabled="!bulkAction || selectedProducts.length === 0"
          >
            Apply
          </button>
        </div>
        <div class="text-sm text-gray-600">
          Showing {{ pagination.from || 0 }} to {{ pagination.to || 0 }} of {{ pagination.total || 0 }} products
        </div>
      </div>

      <!-- Products Table -->
      <div class="overflow-x-auto">
        <table class="w-full border-collapse">
          <thead>
            <tr class="bg-gray-100 text-left">
              <th class="px-4 py-2 w-10">
                <input 
                  type="checkbox" 
                  class="form-checkbox h-4 w-4" 
                  v-model="selectAll"
                  @change="toggleSelectAll"
                >
              </th>
              <th class="px-4 py-2">Product</th>
              <th class="px-4 py-2">Category</th>
              <th class="px-4 py-2">Vendor</th>
              <th class="px-4 py-2">Price</th>
              <th class="px-4 py-2">Commission</th>
              <th class="px-4 py-2">Rewards</th>
              <th class="px-4 py-2">Inventory</th>
              <th class="px-4 py-2">Status</th>
              <th class="px-4 py-2">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading" class="text-center">
              <td colspan="8" class="px-4 py-8">
                <div class="flex justify-center">
                  <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                </div>
              </td>
            </tr>
            <tr v-else-if="products.length === 0" class="text-center">
              <td colspan="8" class="px-4 py-8">
                <div class="flex flex-col items-center">
                  <i class="fas fa-box-open text-gray-400 text-3xl mb-3"></i>
                  <h5 class="font-bold">No Products Found</h5>
                  <p class="text-gray-500">No products match your search criteria</p>
                </div>
              </td>
            </tr>
            <tr v-for="product in products" :key="product.id" class="border-b border-gray-200 hover:bg-gray-50">
              <td class="px-4 py-4">
                <input 
                  type="checkbox" 
                  class="form-checkbox h-4 w-4" 
                  v-model="selectedProducts" 
                  :value="product.id"
                >
              </td>
              <td class="px-4 py-4">
                <div class="flex items-center">
                  <div class="w-12 h-12 mr-3 flex-shrink-0 bg-gray-100 rounded overflow-hidden">
                    <img
                      v-if="getProductThumbnail(product)"
                      :src="getProductThumbnail(product)"
                      :alt="product.name"
                      class="w-full h-full object-cover"
                    />
                    <div v-else class="w-full h-full flex items-center justify-center">
                      <i class="fas fa-image text-gray-400"></i>
                    </div>
                  </div>
                  <div>
                    <div class="font-medium text-gray-900">
                      {{ product.name }}
                    </div>
                    <div class="text-sm text-gray-500">SKU: {{ product.sku || 'N/A' }}</div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-4">{{ product.category?.name || 'Uncategorized' }}</td>
              <td class="px-4 py-4">{{ product.vendor?.business_name || 'Unknown' }}</td>
              <td class="px-4 py-4">
                <div v-if="product.sale_price && product.sale_price < product.price">
                  <div class="line-through text-gray-500">{{ formatPrice(product.price) }}</div>
                  <div class="text-red-500 font-medium">{{ formatPrice(product.sale_price) }}</div>
                </div>
                <div v-else class="font-medium">{{ formatPrice(product.price) }}</div>
              </td>
              <td class="px-4 py-4">
                <div class="font-medium text-gray-900">
                  {{ formatCommission(product) }}
                </div>
                <div v-if="commissionSourceLabel(product)" class="text-xs text-gray-500">
                  {{ commissionSourceLabel(product) }}
                </div>
              </td>
              <td class="px-4 py-4">
                <div class="flex flex-wrap gap-2 items-center">
                  <span
                    v-if="isCashbackEnabled(product)"
                    class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800"
                  >
                    <i class="fas fa-coins mr-1"></i>
                    {{ formatCashbackPercentage(product) }}
                  </span>
                  <span
                    v-if="hasMilesEnabled(product)"
                    class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800"
                  >
                    <i class="fas fa-location-arrow mr-1"></i>
                    Miles
                  </span>
                  <span
                    v-if="!isCashbackEnabled(product) && !hasMilesEnabled(product)"
                    class="text-sm text-gray-500"
                  >
                    None
                  </span>
                </div>
              </td>
              <td class="px-4 py-4">
                <span 
                  v-if="product.quantity <= 0"
                  class="px-2 py-1 rounded-full text-xs bg-red-100 text-red-800">
                  Out of stock
                </span>
                <span 
                  v-else-if="product.quantity <= 5"
                  class="px-2 py-1 rounded-full text-xs bg-yellow-100 text-yellow-800">
                  Low stock: {{ product.quantity }}
                </span>
                <span 
                  v-else
                  class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">
                  In stock: {{ product.quantity }}
                </span>
              </td>
              <td class="px-4 py-4">
                <span 
                  class="px-2 py-1 rounded-full text-xs"
                  :class="{
                    'bg-green-100 text-green-800': product.status === 'active' || product.status === 'approved',
                    'bg-red-100 text-red-800': product.status === 'inactive',
                    'bg-yellow-100 text-yellow-800': product.status === 'pending',
                    'bg-gray-100 text-gray-800': product.status === 'rejected',
                    'bg-blue-100 text-blue-800': product.status === 'draft'
                  }"
                >
                  {{ typeof product.status === 'string' 
                     ? product.status.charAt(0).toUpperCase() + product.status.slice(1)
                     : 'Unknown'
                  }}
                </span>
              </td>
              <td class="px-4 py-4">
                <div class="flex space-x-2">
                  <button 
                    @click="editProduct(product.id)"
                    class="p-1 text-blue-600 hover:text-blue-800">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button 
                    @click="confirmDelete(product.id)"
                    class="p-1 text-red-600 hover:text-red-800">
                    <i class="fas fa-trash"></i>
                  </button>
                  <div class="relative" ref="actionsDropdown">
                    <button 
                      @click="toggleActionMenu(product.id)"
                      class="p-1 text-gray-600 hover:text-gray-800">
                      <i class="fas fa-ellipsis-v"></i>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div v-show="activeActionMenu === product.id"
                         class="absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white z-10">
                      <div class="py-1">
                        <button 
                          v-if="product.status !== 'approved'"
                          @click="updateProductStatus(product.id, 'approved')"
                          class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                          <i class="fas fa-check-circle text-green-500 mr-2"></i> 
                          Approve Product
                        </button>
                        
                        <button 
                          v-if="product.status !== 'pending'"
                          @click="updateProductStatus(product.id, 'pending')"
                          class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                          <i class="fas fa-clock text-yellow-500 mr-2"></i> 
                          Set as Pending
                        </button>
                        
                        <button 
                          v-if="product.status !== 'rejected'"
                          @click="updateProductStatus(product.id, 'rejected')"
                          class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                          <i class="fas fa-times-circle text-red-500 mr-2"></i> 
                          Reject Product
                        </button>
                        
                        <div class="border-t border-gray-200 my-1"></div>
                        
                        <button 
                          v-if="product.status !== 'draft'"
                          @click="updateProductStatus(product.id, 'draft')"
                          class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                          <i class="fas fa-pen text-blue-500 mr-2"></i> 
                          Return to Draft
                        </button>

                        <div class="border-t border-gray-200 my-1"></div>

                        <a 
                          :href="`/products/${product.slug}`" 
                          target="_blank"
                          class="flex w-full items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                          <i class="fas fa-eye text-blue-500 mr-2"></i> View Product
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="mt-4 flex justify-center" v-if="pagination.last_page > 1">
        <ul class="flex space-x-1">
          <li>
            <button 
              @click="changePage(1)"
              :disabled="pagination.current_page === 1"
              :class="{'opacity-50 cursor-not-allowed': pagination.current_page === 1}"
              class="px-3 py-1 rounded-md bg-gray-200 hover:bg-gray-300"
            >
              <i class="fas fa-angle-double-left"></i>
            </button>
          </li>
          <li>
            <button 
              @click="changePage(pagination.current_page - 1)"
              :disabled="pagination.current_page === 1"
              :class="{'opacity-50 cursor-not-allowed': pagination.current_page === 1}"
              class="px-3 py-1 rounded-md bg-gray-200 hover:bg-gray-300"
            >
              <i class="fas fa-angle-left"></i>
            </button>
          </li>
          <li v-for="page in paginationPages" :key="page">
            <button 
              @click="changePage(page)"
              :class="{'bg-blue-500 text-white': page === pagination.current_page, 'bg-gray-200 hover:bg-gray-300': page !== pagination.current_page}"
              class="px-3 py-1 rounded-md"
            >
              {{ page }}
            </button>
          </li>
          <li>
            <button 
              @click="changePage(pagination.current_page + 1)"
              :disabled="pagination.current_page === pagination.last_page"
              :class="{'opacity-50 cursor-not-allowed': pagination.current_page === pagination.last_page}"
              class="px-3 py-1 rounded-md bg-gray-200 hover:bg-gray-300"
            >
              <i class="fas fa-angle-right"></i>
            </button>
          </li>
          <li>
            <button 
              @click="changePage(pagination.last_page)"
              :disabled="pagination.current_page === pagination.last_page"
              :class="{'opacity-50 cursor-not-allowed': pagination.current_page === pagination.last_page}"
              class="px-3 py-1 rounded-md bg-gray-200 hover:bg-gray-300"
            >
              <i class="fas fa-angle-double-right"></i>
            </button>
          </li>
        </ul>
      </div>
    </div>

    <!-- Confirmation Modal -->
    <div v-if="showConfirmModal" class="fixed inset-0 z-[9999] overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen p-4 relative z-[9999]">
        <div class="fixed inset-0 transition-opacity">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full z-[9999] relative">
          <div class="bg-white p-6">
            <div class="text-center">
              <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
              <h3 class="text-lg font-medium text-gray-900 mb-2">
                {{ confirmModalTitle }}
              </h3>
              <p class="text-gray-500">
                {{ confirmModalMessage }}
              </p>
            </div>
          </div>
          <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button 
              @click="confirmAction"
              type="button" 
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">
              Confirm
            </button>
            <button 
              @click="showConfirmModal = false"
              type="button" 
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  </AdminLayout>
</template>

<script>
import axios from 'axios';
import { ref, reactive, computed, onMounted, onBeforeUnmount, watch } from 'vue';
import AdminLayout from './AdminLayout.vue';

export default {
  name: 'ProductManagement',
  components: {
    AdminLayout
  },
  setup() {
    const products = ref([]);
    const categories = ref([]);
    const vendors = ref([]);
    const loading = ref(true);
    const filters = reactive({
      status: 'all',
      category: '',
      vendor: '',
      search: ''
    });
    
    const pagination = ref({
      current_page: 1,
      last_page: 1,
      from: 0,
      to: 0,
      total: 0,
      per_page: 20
    });
    
    const paginationPages = computed(() => {
      const pages = [];
      let startPage = Math.max(1, pagination.value.current_page - 2);
      let endPage = Math.min(pagination.value.last_page, startPage + 4);
      
      if (endPage - startPage < 4) {
        startPage = Math.max(1, endPage - 4);
      }
      
      for (let i = startPage; i <= endPage; i++) {
        pages.push(i);
      }
      
      return pages;
    });
    
    const bulkAction = ref('');
    const selectedProducts = ref([]);
    const selectAll = ref(false);
    
    const toggleSelectAll = () => {
      if (selectAll.value) {
        selectedProducts.value = products.value.map(product => product.id);
      } else {
        selectedProducts.value = [];
      }
    };
    
    // Action menu
    const activeActionMenu = ref(null);
    const actionsDropdown = ref(null);
    
    const toggleActionMenu = (productId) => {
      if (activeActionMenu.value === productId) {
        activeActionMenu.value = null;
      } else {
        activeActionMenu.value = productId;
      }
    };
    
    const closeActionMenu = (event) => {
      if (actionsDropdown.value && !actionsDropdown.value.contains(event.target)) {
        activeActionMenu.value = null;
      }
    };
    
    // Confirmation modal
    const showConfirmModal = ref(false);
    const confirmModalTitle = ref('');
    const confirmModalMessage = ref('');
    const confirmCallback = ref(null);
    
    const showConfirmation = (title, message, callback) => {
      confirmModalTitle.value = title;
      confirmModalMessage.value = message;
      confirmCallback.value = callback;
      showConfirmModal.value = true;
    };
    
    const confirmAction = () => {
      if (confirmCallback.value) {
        confirmCallback.value();
      }
      showConfirmModal.value = false;
    };
    
    // API methods
    const getProducts = async (page = 1) => {
      loading.value = true;
      console.log('Fetching products with params:', {
        page,
        status: filters.status,
        category: filters.category,
        vendor: filters.vendor,
        search: filters.search
      });
      
      try {
        console.log('Making API request to /api/admin/products');
        const response = await axios.get('/api/admin/products', {
          params: {
            page,
            status: filters.status,
            category: filters.category,
            vendor: filters.vendor,
            search: filters.search
          }
        });
        
        console.log('API Response:', response);
        
        if (!response.data) {
          console.error('Invalid response format:', response.data);
          alert('Invalid API response format. See console for details.');
          products.value = [];
          return;
        }
        
        // Map product status from available fields to a consistent string representation
        const productsWithStringStatus = response.data.data.map(product => {
          console.log('Processing product:', product);
          // Determine logical status: prefer `status`, then `product_status`, then `approval_status`
          const logicalStatus = product.status ?? product.product_status ?? product.approval_status ?? null;
          return {
            ...product,
            status: mapStatusToString(logicalStatus)
          };
        });
        
        console.log('Processed products:', productsWithStringStatus);
        products.value = productsWithStringStatus;
        
        pagination.value = {
          current_page: response.data.current_page,
          last_page: response.data.last_page,
          from: response.data.from,
          to: response.data.to,
          total: response.data.total,
          per_page: response.data.per_page
        };
        
        // Reset selection when products change
        selectedProducts.value = [];
        selectAll.value = false;
      } catch (error) {
        console.error('Error fetching products:', error);
        if (error.response) {
          console.error('Error response:', error.response.data);
          console.error('Status code:', error.response.status);
          alert(`API Error: ${error.response.status} - ${error.response.statusText}`);
        } else if (error.request) {
          console.error('No response received:', error.request);
          alert('No response received from server. Network issue?');
        } else {
          console.error('Error details:', error.message);
          alert(`Error: ${error.message}`);
        }
      } finally {
        loading.value = false;
      }
    };
    
    const getFilters = async () => {
      try {
        const [categoriesResponse, vendorsResponse] = await Promise.all([
          axios.get('/api/categories'),
          axios.get('/api/vendors')
        ]);
        
        categories.value = categoriesResponse.data;
        vendors.value = vendorsResponse.data;
      } catch (error) {
        console.error('Error fetching filters:', error);
      }
    };
    
    const editProduct = (id) => {
      window.location.href = `/admin/products/${id}/edit`;
    };
    
    const confirmDelete = (id) => {
      // Using a simpler approach similar to SalesManagement.vue
      if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
        deleteProduct(id);
      }
    };
    
    const deleteProduct = async (id) => {
      try {
        console.log(`Attempting to delete product ID: ${id}`);
        
        // Set the CSRF token in the axios defaults - this is what SalesManagement does indirectly
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // This is exactly the pattern used in SalesManagement.vue
        const response = await axios.delete(`/api/admin/products/${id}`);
        
        console.log(`Delete successful:`, response.data);
        alert(response.data?.message || 'Product deleted successfully!');
        
        // Refresh the product list
        getProducts(pagination.value.current_page);
      } catch (error) {
        console.error('Error deleting product:', error);
        alert(error.response?.data?.error || 'Failed to delete product');
      }
    };
    
    const updateProductStatus = async (id, status) => {
      try {
        // All statuses are passed directly to the API now
        await axios.put(`/api/admin/products/${id}/status`, { status });
        
        // Show success message based on status
        const messages = {
          'approved': 'Product has been approved successfully',
          'pending': 'Product has been set to pending review',
          'rejected': 'Product has been rejected',
          'draft': 'Product has been returned to draft status'
        };
        
        // Display success message if we have one for this status
        if (messages[status]) {
          alert(messages[status]);
        }
        
        // Refresh the products list and close the dropdown
        getProducts(pagination.value.current_page);
        activeActionMenu.value = null;
      } catch (error) {
        console.error('Error updating product status:', error);
      }
    };
    
    const applyBulkAction = () => {
      if (!bulkAction.value || selectedProducts.value.length === 0) return;
      
      let title, message, action;
      
      switch (bulkAction.value) {
        case 'activate':
          title = 'Activate Products';
          message = `Are you sure you want to activate ${selectedProducts.value.length} products?`;
          action = () => bulkUpdateStatus('active');
          break;
        case 'deactivate':
          title = 'Deactivate Products';
          message = `Are you sure you want to deactivate ${selectedProducts.value.length} products?`;
          action = () => bulkUpdateStatus('inactive');
          break;
        case 'delete':
          title = 'Delete Products';
          message = `Are you sure you want to delete ${selectedProducts.value.length} products? This action cannot be undone.`;
          action = bulkDelete;
          break;
      }
      
      showConfirmation(title, message, action);
    };
    
    const bulkUpdateStatus = async (status) => {
      try {
        await axios.post('/api/admin/products/bulk', {
          action: status === 'active' ? 'activate' : 'deactivate',
          product_ids: selectedProducts.value,
          // Set the status string value to match database enum
          status_value: status === 'active' ? 'approved' : 'draft'
        });
        
        getProducts(pagination.value.current_page);
        bulkAction.value = '';
      } catch (error) {
        console.error(`Error updating products to ${status}:`, error);
      }
    };
    
    const bulkDelete = async () => {
      try {
        await axios.post('/api/admin/products/bulk', {
          action: 'delete',
          product_ids: selectedProducts.value
        });
        
        getProducts(pagination.value.current_page);
        bulkAction.value = '';
      } catch (error) {
        console.error('Error deleting products:', error);
      }
    };
    
    const changePage = (page) => {
      if (page < 1 || page > pagination.value.last_page) return;
      getProducts(page);
    };
    
    const formatPrice = (price) => {
      const numeric = Number(price ?? 0);
      if (Number.isNaN(numeric)) {
        return 'RWF —';
      }

      return `RWF ${numeric.toLocaleString(undefined, {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
      })}`;
    };

    const getCommissionRate = (product) => {
      if (!product) return null;
      if (product.effective_commission_rate !== undefined && product.effective_commission_rate !== null) {
        return Number(product.effective_commission_rate);
      }
      if (product.commission_rate !== undefined && product.commission_rate !== null) {
        return Number(product.commission_rate);
      }
      if (product.vendor && product.vendor.commission_rate !== undefined && product.vendor.commission_rate !== null) {
        return Number(product.vendor.commission_rate);
      }
      return null;
    };

    const formatCommission = (product) => {
      const rate = getCommissionRate(product);
      if (rate === null || Number.isNaN(rate)) {
        return '—';
      }

      const precision = Number.isInteger(rate) ? 0 : 2;
      return `${rate.toFixed(precision)}%`;
    };

    const commissionSourceLabel = (product) => {
      if (!product) {
        return '';
      }

      const source = product.commission_source;
      if (source === 'product') {
        return 'Product specific rate';
      }
      if (source === 'vendor') {
        return 'Vendor default rate';
      }
      if (source === 'default') {
        return 'Platform default rate';
      }

      if (product.commission_rate !== undefined && product.commission_rate !== null) {
        return 'Product specific rate';
      }
      if (product.vendor && product.vendor.commission_rate !== undefined && product.vendor.commission_rate !== null) {
        return 'Vendor default rate';
      }
      return '';
    };

    const isCashbackEnabled = (product) => {
      if (!product) {
        return false;
      }

      if (product.cashback_enabled !== undefined) {
        return Boolean(product.cashback_enabled);
      }

      const percentage = Number(product.cashback_percentage ?? 0);
      return Boolean(product.can_have_cashback) && percentage > 0;
    };

    const hasMilesEnabled = (product) => {
      if (!product) {
        return false;
      }

      if (product.miles_enabled !== undefined) {
        return Boolean(product.miles_enabled);
      }

      return Boolean(product.can_have_miles);
    };

    const getCashbackPercentage = (product) => {
      if (!product) {
        return 0;
      }

      if (product.effective_cashback_percentage !== undefined && product.effective_cashback_percentage !== null) {
        return Number(product.effective_cashback_percentage);
      }

      if (product.cashback_percentage !== undefined && product.cashback_percentage !== null) {
        return Number(product.cashback_percentage);
      }

      return 0;
    };

    const formatCashbackPercentage = (product) => {
      const value = getCashbackPercentage(product);

      if (Number.isNaN(value)) {
        return '0%';
      }

      const precision = Number.isInteger(value) ? 0 : 2;
      return `${value.toFixed(precision)}%`;
    };
    
    // Map status from database to display string
    const mapStatusToString = (status) => {
      // Handle both numeric and string status values
      if (typeof status === 'number') {
        switch (parseInt(status)) {
          case 1: return 'active';
          case 0: return 'inactive';
          case 2: return 'pending';
          case 3: return 'rejected';
          default: return 'unknown';
        }
      } else if (typeof status === 'string') {
        switch (status.toLowerCase()) {
          case 'draft': return 'draft';
          case 'pending': return 'pending';
          case 'approved': return 'active';
          case 'rejected': return 'rejected';
          default: return status.toLowerCase();
        }
      }
      return 'unknown';
    };
    
    // Watch filters for changes and reload products
    watch(filters, () => {
      getProducts(1);
    }, { deep: true });
    
    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName);
    };
    
    const addNewProduct = () => {
      // Redirect to product creation page
      window.location.href = '/admin/products/create';
    };

    const getProductThumbnail = (product) => {
      // If featured_image is set and looks like a local storage path, use /storage/<path>
      if (product.featured_image) {
        // If it's an absolute URL, return as-is
        if (product.featured_image.startsWith('http://') || product.featured_image.startsWith('https://')) {
          return product.featured_image;
        }
        // Otherwise assume it's stored in storage/app/public and served via /storage/<path>
        return `/storage/${product.featured_image}`;
      }

      // Fallback: if product has images relation and first image has a path
      if (product.images && Array.isArray(product.images) && product.images.length > 0) {
        const first = product.images[0];
        if (first.path) {
          if (first.path.startsWith('http://') || first.path.startsWith('https://')) {
            return first.path;
          }
          return `/storage/${first.path}`;
        }
      }

      return null;
    };
    
    onMounted(() => {
      getFilters();
      getProducts();
      document.addEventListener('click', closeActionMenu);
    });
    
    onBeforeUnmount(() => {
      document.removeEventListener('click', closeActionMenu);
    });
    
    return {
      products,
      categories,
      vendors,
      loading,
      filters,
      pagination,
      paginationPages,
      bulkAction,
      selectedProducts,
      selectAll,
      activeActionMenu,
      actionsDropdown,
      showConfirmModal,
      confirmModalTitle,
      confirmModalMessage,
      getProducts,
      editProduct,
      confirmDelete,
      updateProductStatus,
      toggleActionMenu,
      toggleSelectAll,
      applyBulkAction,
      changePage,
      formatPrice,
      formatCommission,
      commissionSourceLabel,
      formatCashbackPercentage,
      isCashbackEnabled,
      hasMilesEnabled,
      confirmAction,
      handlePageChange,
      addNewProduct,
      getProductThumbnail
    };
  }
};
</script>
