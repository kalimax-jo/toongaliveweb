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
        class="group bg-gradient-to-r from-admin-green to-admin-forest hover:shadow-lg hover:scale-105 text-white px-4 py-2.5 rounded-lg font-semibold transition-all duration-200 flex items-center gap-2"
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
                  <i class="fa-solid fa-box-open text-gray-400 text-3xl mb-3"></i>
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
                      <i class="fa-solid fa-image text-gray-400"></i>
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
                    <i class="fa-solid fa-coins mr-1"></i>
                    {{ formatCashbackPercentage(product) }}
                  </span>
                  <span
                    v-if="hasMilesEnabled(product)"
                    class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800"
                  >
                    <i class="fa-solid fa-location-arrow mr-1"></i>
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
                    'bg-green-100 text-green-800': product.status === 'approved',
                    'bg-yellow-100 text-yellow-800': product.status === 'pending',
                    'bg-red-100 text-red-800': product.status === 'rejected'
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
                    @click="viewProduct(product.id)"
                    class="p-1 text-gray-600 hover:text-gray-800">
                    <i class="fa-solid fa-eye"></i>
                  </button>
                  <button 
                    @click="editProduct(product.id)"
                    class="p-1 text-blue-600 hover:text-blue-800">
                    <i class="fa-solid fa-pen-to-square"></i>
                  </button>
                  <button 
                    @click="confirmDelete(product.id)"
                    class="p-1 text-red-600 hover:text-red-800">
                    <i class="fa-solid fa-trash"></i>
                  </button>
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
              <i class="fa-solid fa-angles-left"></i>
            </button>
          </li>
          <li>
            <button 
              @click="changePage(pagination.current_page - 1)"
              :disabled="pagination.current_page === 1"
              :class="{'opacity-50 cursor-not-allowed': pagination.current_page === 1}"
              class="px-3 py-1 rounded-md bg-gray-200 hover:bg-gray-300"
            >
              <i class="fa-solid fa-angle-left"></i>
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
              <i class="fa-solid fa-angle-right"></i>
            </button>
          </li>
          <li>
            <button 
              @click="changePage(pagination.last_page)"
              :disabled="pagination.current_page === pagination.last_page"
              :class="{'opacity-50 cursor-not-allowed': pagination.current_page === pagination.last_page}"
              class="px-3 py-1 rounded-md bg-gray-200 hover:bg-gray-300"
            >
              <i class="fa-solid fa-angles-right"></i>
            </button>
          </li>
        </ul>
      </div>
    </div>

    <!-- Product Detail Modal -->
    <transition name="fade">
      <div
        v-if="showProductModal"
        class="fixed inset-0 z-[1050] flex items-center justify-center px-4 sm:px-6 lg:px-8"
        aria-modal="true"
        role="dialog"
      >
        <div class="absolute inset-0 bg-gray-900/60" @click="closeProductModal" aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-5xl overflow-hidden rounded-xl bg-white shadow-2xl">
          <div class="flex flex-wrap items-start justify-between border-b border-gray-100 px-6 py-4 gap-3">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">
                {{ selectedProduct?.name || 'Product Details' }}
              </h3>
              <p class="text-sm text-gray-500">
                SKU: {{ selectedProduct?.sku || 'N/A' }}
              </p>
            </div>
            <div class="flex items-center gap-2">
              <div class="flex items-center gap-2 rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                <span class="uppercase tracking-wide text-gray-500">Status:</span>
                <span>{{ selectedProduct?.status?.charAt(0).toUpperCase() + selectedProduct?.status?.slice(1) || 'Unknown' }}</span>
              </div>
              <button
                class="rounded-full bg-gray-100 p-2 text-gray-500 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                @click="closeProductModal"
                aria-label="Close"
              >
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>
          </div>

          <div class="max-h-[70vh] overflow-y-auto px-6 py-5 bg-gray-50/40">
            <div v-if="productDetailsLoading" class="flex items-center justify-center py-16 text-gray-500">
              <svg class="mr-3 h-5 w-5 animate-spin text-indigo-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
              </svg>
              Loading product details...
            </div>

            <div v-else-if="productDetailsError" class="rounded-lg bg-red-50 p-4 text-sm text-red-600">
              {{ productDetailsError }}
            </div>

            <div v-else-if="selectedProduct" class="space-y-6">
              <div class="grid gap-6 md:grid-cols-3">
                <div class="md:col-span-1">
                  <div class="aspect-square overflow-hidden rounded-lg border border-gray-100 bg-white shadow-sm">
                    <img
                      v-if="productPrimaryImage"
                      :src="productPrimaryImage"
                      :alt="selectedProduct.name"
                      class="h-full w-full object-cover"
                      @error="handleImageFallback"
                    >
                    <div v-else class="flex h-full w-full items-center justify-center text-gray-300">
                      <i class="fa-solid fa-image text-3xl"></i>
                    </div>
                  </div>
                  <div class="mt-4 space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                      <span class="text-gray-500">Storefront status</span>
                      <span
                        class="rounded-full px-3 py-1 text-xs font-semibold"
                        :class="isStorefrontActive(selectedProduct) ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600'"
                      >
                        {{ isStorefrontActive(selectedProduct) ? 'Active' : 'Inactive' }}
                      </span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-gray-500">Created</span>
                      <span class="text-gray-700">{{ formatDate(selectedProduct.created_at) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-gray-500">Last updated</span>
                      <span class="text-gray-700">{{ formatDate(selectedProduct.updated_at) }}</span>
                    </div>
                  </div>
                </div>

                <div class="md:col-span-2 space-y-4">
                  <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                      <p class="text-xs uppercase tracking-wide text-gray-500">Vendor</p>
                      <p class="mt-1 text-sm text-gray-800">{{ selectedProduct.vendor?.business_name || selectedProduct.vendor_name || 'Unknown' }}</p>
                    </div>
                    <div>
                      <p class="text-xs uppercase tracking-wide text-gray-500">Category</p>
                      <p class="mt-1 text-sm text-gray-800">{{ selectedProduct.category?.name || selectedProduct.category_name || 'Uncategorized' }}</p>
                    </div>
                    <div>
                      <p class="text-xs uppercase tracking-wide text-gray-500">Price</p>
                      <p class="mt-1 text-sm font-medium text-gray-900">
                        {{ formatPrice(selectedProduct.price) }}
                      </p>
                    </div>
                    <div>
                      <p class="text-xs uppercase tracking-wide text-gray-500">Inventory</p>
                      <p class="mt-1 text-sm text-gray-800">
                        {{ selectedProduct.quantity ?? selectedProduct.stock_quantity ?? 'N/A' }}
                      </p>
                    </div>
                  </div>

                  <div>
                    <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Description</p>
                    <p class="whitespace-pre-line text-sm leading-relaxed text-gray-700">
                      {{ selectedProduct.description || 'No description provided.' }}
                    </p>
                  </div>

                  <div v-if="selectedProduct.tags && selectedProduct.tags.length">
                    <p class="text-xs uppercase tracking-wide text-gray-500 mb-1">Tags</p>
                    <div class="flex flex-wrap gap-2">
                      <span
                        v-for="tag in selectedProduct.tags"
                        :key="tag"
                        class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-600"
                      >
                        {{ tag }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                  <h4 class="mb-3 text-sm font-semibold text-gray-900">Revenue Split</h4>
                  <dl class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                      <dt class="text-gray-500">Vendor share</dt>
                      <dd class="text-right text-gray-900 font-medium">
                        {{ formatPercent(productFinancials.vendor_share_rate) }}
                        <span class="ml-1 text-xs text-gray-500">({{ formatPrice(productFinancials.vendor_share_value) }})</span>
                      </dd>
                    </div>
                    <div class="flex items-center justify-between">
                      <dt class="text-gray-500">Toonga share</dt>
                      <dd class="text-right text-gray-900 font-medium">
                        {{ formatPercent(productFinancials.platform_share_rate) }}
                        <span class="ml-1 text-xs text-gray-500">({{ formatPrice(productFinancials.platform_share_value) }})</span>
                      </dd>
                    </div>
                    <div class="flex items-center justify-between">
                      <dt class="text-gray-500">Commission source</dt>
                      <dd class="capitalize text-gray-600">{{ productFinancials.commission_source || 'default' }}</dd>
                    </div>
                  </dl>
                </div>

                <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                  <h4 class="mb-3 text-sm font-semibold text-gray-900">Cashback</h4>
                  <div v-if="productCashback.enabled" class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                      <span class="text-gray-500">Percentage</span>
                      <span class="font-medium text-gray-900">{{ formatPercent(productCashback.percentage) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-gray-500">Value</span>
                      <span class="font-medium text-gray-900">{{ formatPrice(productCashback.value) }}</span>
                    </div>
                    <p class="text-xs text-gray-500">
                      Source: {{ productCashback.source || 'default' }}
                    </p>
                  </div>
                  <div v-else class="text-sm text-gray-500">
                    Cashback is disabled for this product.
                    <span v-if="productCashback.default_percentage" class="mt-1 block text-xs text-gray-400">
                      Default cashback: {{ formatPercent(productCashback.default_percentage) }}
                    </span>
                  </div>
                </div>

                <div class="rounded-lg border border-gray-100 bg-white p-4 shadow-sm">
                  <h4 class="mb-3 text-sm font-semibold text-gray-900">Miles</h4>
                  <div v-if="productMiles.enabled" class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                      <span class="text-gray-500">Earned miles</span>
                      <span class="font-medium text-gray-900">{{ formatMiles(productMiles.calculated_miles) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-gray-500">Conversion rate</span>
                      <span class="font-medium text-gray-900">
                        {{ productMiles.rate ? `1 mile per ${formatPrice(productMiles.rate)}` : 'Configured rate unavailable' }}
                      </span>
                    </div>
                  </div>
                  <div v-else class="text-sm text-gray-500">
                    Miles rewards are disabled for this product.
                  </div>
                </div>
              </div>

              <div v-if="selectedProduct.images && selectedProduct.images.length" class="space-y-2">
                <p class="text-xs uppercase tracking-wide text-gray-500">Gallery</p>
                <div class="flex gap-3 overflow-x-auto pb-2">
                  <div
                    v-for="image in selectedProduct.images"
                    :key="image.id || image.path || image.url"
                    class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-lg border border-gray-100 bg-white"
                  >
                    <img
                      :src="resolveImageUrl(image)"
                      :alt="`${selectedProduct.name} image`"
                      class="h-full w-full object-cover"
                      @error="handleImageFallback"
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="flex flex-col gap-3 border-t border-gray-100 bg-white px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap gap-2">
              <button
                v-for="status in statusOptions"
                :key="status.value"
                @click="changeStatusFromModal(status.value)"
                :disabled="selectedProduct?.status === status.value || updatingStatus"
                class="inline-flex items-center rounded-md px-3 py-1.5 text-sm font-medium transition"
                :class="getStatusButtonClass(status.value, selectedProduct?.status)"
              >
                <i :class="status.icon" class="mr-2 text-xs"></i>
                {{ status.label }}
              </button>
            </div>
            <div class="flex items-center gap-2">
              <button
                class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100"
                @click="closeProductModal"
              >
                Close
              </button>
              <a
                v-if="selectedProduct"
                :href="`/admin/products/${selectedProduct.id}/edit`"
                class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
              >
                <i class="fa-solid fa-pen mr-2 text-xs"></i>
                Edit Product
              </a>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- Confirmation Modal -->
    <div v-if="showConfirmModal" class="fixed inset-0 z-[9999] overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen p-4 relative z-[9999]">
        <div class="fixed inset-0 transition-opacity">
          <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full z-[9999] relative">
          <div class="bg-white p-6">
            <div class="text-center">
              <i class="fa-solid fa-triangle-exclamation text-yellow-500 text-4xl mb-4"></i>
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
    const showProductModal = ref(false);
    const selectedProduct = ref(null);
    const productDetailsLoading = ref(false);
    const productDetailsError = ref('');
    const updatingStatus = ref(false);
    const statusOptions = [
      { value: 'approved', label: 'Approve', icon: 'fa-solid fa-circle-check text-green-500' },
      { value: 'pending', label: 'Set Pending', icon: 'fa-solid fa-clock text-yellow-500' },
      { value: 'rejected', label: 'Reject', icon: 'fa-solid fa-circle-xmark text-red-500' },
    ];
    
    const toggleSelectAll = () => {
      if (selectAll.value) {
        selectedProducts.value = products.value.map(product => product.id);
      } else {
        selectedProducts.value = [];
      }
    };

    const resolveImageUrl = (image) => {
      if (!image) return '';
      if (typeof image === 'string') {
        if (!image) return '';
        if (image.startsWith('http://') || image.startsWith('https://')) {
          return image;
        }
        return `/storage/${image.replace(/^\/+/, '')}`;
      }

      const path = image.path || image.url || image.image_url || '';
      if (!path) return '';
      if (path.startsWith('http://') || path.startsWith('https://')) {
        return path;
      }
      return `/storage/${path.replace(/^\/+/, '')}`;
    };

    const productPrimaryImage = computed(() => {
      if (!selectedProduct.value) return '';
      const featured = resolveImageUrl(selectedProduct.value.featured_image);
      if (featured) return featured;
      if (Array.isArray(selectedProduct.value.images) && selectedProduct.value.images.length > 0) {
        return resolveImageUrl(selectedProduct.value.images[0]);
      }
      return '';
    });

    const productFinancials = computed(() => {
      if (!selectedProduct.value || !selectedProduct.value.financial_breakdown) {
        return {
          price: 0,
          commission_rate: 0,
          commission_source: 'default',
          platform_share_rate: 0,
          platform_share_value: 0,
          vendor_share_rate: 0,
          vendor_share_value: 0,
        };
      }

      return {
        commission_source: 'default',
        ...selectedProduct.value.financial_breakdown,
      };
    });

    const productCashback = computed(() => {
      if (!selectedProduct.value || !selectedProduct.value.cashback_breakdown) {
        return {
          enabled: false,
          percentage: 0,
          value: 0,
          source: null,
          default_percentage: 0,
        };
      }

      return {
        default_percentage: 0,
        ...selectedProduct.value.cashback_breakdown,
      };
    });

    const productMiles = computed(() => {
      if (!selectedProduct.value || !selectedProduct.value.miles_breakdown) {
        return {
          enabled: false,
          calculated_miles: 0,
          rate: 0,
        };
      }

      return {
        calculated_miles: 0,
        ...selectedProduct.value.miles_breakdown,
      };
    });

    const handleImageFallback = (event) => {
      if (event?.target) {
        event.target.style.display = 'none';
      }
    };

    const formatPercent = (value) => {
      const numeric = Number(value ?? 0);
      if (Number.isNaN(numeric)) return '0%';
      const precision = Math.abs(numeric) < 1 && numeric !== 0 ? 2 : (Number.isInteger(numeric) ? 0 : 2);
      return `${numeric.toFixed(precision)}%`;
    };

    const formatMiles = (value) => {
      const numeric = Number(value ?? 0);
      if (Number.isNaN(numeric)) return '0';
      return new Intl.NumberFormat('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(numeric);
    };

    const formatDate = (value) => {
      if (!value) return '—';
      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return '—';
      return date.toLocaleString();
    };

    const isStorefrontActive = (product) => {
      if (!product) return false;
      const status = String(product.product_status || product.status || '').toLowerCase();
      return status === 'active' || status === 'approved';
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
      try {
        const response = await axios.get('/api/admin/products', {
          params: {
            page,
            status: filters.status,
            category: filters.category,
            vendor: filters.vendor,
            search: filters.search
          }
        });
        
        if (!response.data) {
          console.error('Invalid response format:', response.data);
          alert('Invalid API response format. See console for details.');
          products.value = [];
          return;
        }
        
        // Map product status from available fields to a consistent string representation
        const productsWithStringStatus = response.data.data.map(product => {
          // Determine logical status: prefer `status`, then `product_status`, then `approval_status`
          const logicalStatus = product.status ?? product.product_status ?? product.approval_status ?? null;
          return {
            ...product,
            status: mapStatusToString(logicalStatus)
          };
        });
        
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
    
    const confirmDelete = async (id) => {
      const confirmed = await (window.AppConfirm
        ? window.AppConfirm('Are you sure you want to delete this product? This action cannot be undone.')
        : Promise.resolve(false));
      if (confirmed) {
        deleteProduct(id);
      }
    };
    
    const deleteProduct = async (id) => {
      try {
        // Set the CSRF token in the axios defaults - this is what SalesManagement does indirectly
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // This is exactly the pattern used in SalesManagement.vue
        const response = await axios.delete(`/api/admin/products/${id}`);
        
        alert(response.data?.message || 'Product deleted successfully!');
        
        // Refresh the product list
        getProducts(pagination.value.current_page);
      } catch (error) {
        console.error('Error deleting product:', error);
        alert(error.response?.data?.error || 'Failed to delete product');
      }
    };
    
    const updateProductStatus = async (id, status, options = {}) => {
      const { silent = false } = options;
      try {
        // All statuses are passed directly to the API now
        await axios.put(`/api/admin/products/${id}/status`, { status });
        
        // Show success message based on status
        const messages = {
          'approved': 'Product has been approved successfully',
          'pending': 'Product has been set to pending review',
          'rejected': 'Product has been rejected'
        };
        
        // Display success message if we have one for this status
        if (!silent && messages[status]) {
          alert(messages[status]);
        }
        
        // Update in-memory collections so UI reflects new status immediately
        const productInList = products.value.find(p => p.id === id);
        if (productInList) {
          productInList.status = status;
        }

        if (selectedProduct.value && selectedProduct.value.id === id) {
          selectedProduct.value.status = status;
        }

        // Optionally refresh pagination listing if needed
        if (!silent) {
          getProducts(pagination.value.current_page);
        }
      } catch (error) {
        console.error('Error updating product status:', error);
        if (!silent) {
          alert('Failed to update product status. Please try again.');
        }
      }
    };
    
    const viewProduct = async (productId) => {
      showProductModal.value = true;
      selectedProduct.value = null;
      productDetailsLoading.value = true;
      productDetailsError.value = '';

      try {
        const response = await axios.get(`/api/admin/products/${productId}`);
        const data = response.data || {};

        let normalizedTags = [];
        if (Array.isArray(data.tags)) {
          normalizedTags = data.tags.filter(Boolean);
        } else if (typeof data.tags === 'string' && data.tags.trim() !== '') {
          try {
            const parsed = JSON.parse(data.tags);
            if (Array.isArray(parsed)) {
              normalizedTags = parsed.filter(Boolean);
            } else {
              normalizedTags = data.tags.split(',').map(tag => tag.trim()).filter(Boolean);
            }
          } catch (e) {
            normalizedTags = data.tags.split(',').map(tag => tag.trim()).filter(Boolean);
          }
        }

        const normalizedImages = Array.isArray(data.images) ? data.images : [];

        selectedProduct.value = {
          ...data,
          product_status: data.product_status || data.status || 'inactive',
          status: (data.status || data.approval_status || 'pending').toLowerCase(),
          tags: normalizedTags,
          images: normalizedImages
        };
      } catch (error) {
        console.error('Failed to load product details', error);
        productDetailsError.value = 'Unable to load product details. Please try again later.';
      } finally {
        productDetailsLoading.value = false;
      }
    };

    const closeProductModal = () => {
      showProductModal.value = false;
      selectedProduct.value = null;
      productDetailsLoading.value = false;
      productDetailsError.value = '';
    };

    const changeStatusFromModal = async (status) => {
      if (!selectedProduct.value || updatingStatus.value) return;
      if (selectedProduct.value.status === status) return;

      updatingStatus.value = true;
      try {
        await updateProductStatus(selectedProduct.value.id, status, { silent: true });
        alert(`Product status updated to ${status}.`);
      } finally {
        updatingStatus.value = false;
      }
    };

    const getStatusButtonClass = (buttonStatus, currentStatus) => {
      const base = 'border px-3 py-1.5';
      if (buttonStatus === currentStatus) {
        switch (buttonStatus) {
          case 'approved':
            return `${base} border-green-500 bg-green-50 text-green-700 cursor-default`;
          case 'pending':
            return `${base} border-yellow-500 bg-yellow-50 text-yellow-700 cursor-default`;
          case 'rejected':
            return `${base} border-red-500 bg-red-50 text-red-700 cursor-default`;
          default:
            return `${base} border-indigo-500 bg-indigo-50 text-indigo-700 cursor-default`;
        }
      }

      switch (buttonStatus) {
        case 'approved':
          return `${base} border-gray-200 text-gray-600 hover:border-green-500 hover:bg-green-50`;
        case 'pending':
          return `${base} border-gray-200 text-gray-600 hover:border-yellow-500 hover:bg-yellow-50`;
        case 'rejected':
          return `${base} border-gray-200 text-gray-600 hover:border-red-500 hover:bg-red-50`;
        default:
          return `${base} border-gray-200 text-gray-600 hover:border-indigo-500 hover:bg-indigo-50`;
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
          status_value: status === 'active' ? 'approved' : 'pending'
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
          case 'approved':
          case 'active':
            return 'approved';
          case 'pending':
            return 'pending';
          case 'rejected':
          case 'inactive':
            return 'rejected';
          default:
            return status.toLowerCase();
        }
      }
      return 'unknown';
    };
    
    // Watch filters for changes and reload products
    watch(filters, () => {
      getProducts(1);
    }, { deep: true });
    
    const handlePageChange = () => {};
    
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
    });
    
    onBeforeUnmount(() => {
      // no-op for now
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
      showConfirmModal,
      confirmModalTitle,
      confirmModalMessage,
      getProducts,
      editProduct,
      confirmDelete,
      updateProductStatus,
      toggleSelectAll,
      applyBulkAction,
      changePage,
      formatPrice,
      formatPercent,
      formatMiles,
      formatCommission,
      commissionSourceLabel,
      formatCashbackPercentage,
      isCashbackEnabled,
      hasMilesEnabled,
      confirmAction,
      handlePageChange,
      addNewProduct,
      getProductThumbnail,
      // Modal exposure
      viewProduct,
      closeProductModal,
      showProductModal,
      selectedProduct,
      productDetailsLoading,
      productDetailsError,
      productPrimaryImage,
      productFinancials,
      productCashback,
      productMiles,
      resolveImageUrl,
      handleImageFallback,
      isStorefrontActive,
      statusOptions,
      changeStatusFromModal,
      getStatusButtonClass,
      updatingStatus,
      formatDate
    };
  }
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
