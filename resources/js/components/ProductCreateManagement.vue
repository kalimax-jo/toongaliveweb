<template>
  <component :is="layoutComponent"
    pageTitle="Create Product" 
    pageDescription="Add a new product with details, pricing, and images"
    activePage="Products"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <div class="flex items-center space-x-2">
        <button 
          @click="createProduct" 
          :disabled="isSaving || !canCreate"
          class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center space-x-2 disabled:opacity-60"
        >
          <i v-if="!isSaving" class="fa-solid fa-floppy-disk mr-2"></i>
          <svg v-else class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
          </svg>
          <span>{{ isSaving ? 'Saving...' : 'Create Product' }}</span>
        </button>
        <a 
          :href="vendorMode ? '/vendor/products' : '/admin/products'" 
          class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md flex items-center"
        >
          Cancel
        </a>
      </div>
    </template>
    
    <!-- Main Content -->
    <div class="product-create">

    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>

    <form v-else @submit.prevent="createProduct" class="bg-white rounded-lg shadow p-6">
      <div v-if="!canCreate" class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm">{{ blockedMessage }}</div>

      <!-- Global Error Display -->
      <div v-if="Object.keys(errors).length > 0" class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200">
        <div class="flex items-start">
          <svg class="w-5 h-5 text-red-600 mt-0.5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
          <div class="flex-1">
            <h4 class="text-sm font-semibold text-red-800 mb-2">Please fix the following errors:</h4>
            <ul class="list-disc list-inside text-sm text-red-700 space-y-1">
              <li v-for="(errorList, field) in errors" :key="field">
                <span class="font-medium">{{ formatFieldName(field) }}:</span> {{ errorList[0] }}
              </li>
            </ul>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-2">
          <!-- Basic Information -->
          <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Basic Information</h3>
            
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1" for="name">
                Product Name <span class="text-red-500">*</span>
              </label>
              <input 
                type="text" 
                id="name" 
                v-model="productForm.name" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
              >
              <div v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</div>
            </div>
            
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1" for="slug">
                Slug
              </label>
              <input 
                type="text" 
                id="slug" 
                v-model="productForm.slug" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
              <div class="text-gray-500 text-sm mt-1">Leave empty to auto-generate from name</div>
              <div v-if="errors.slug" class="text-red-500 text-sm mt-1">{{ errors.slug[0] }}</div>
            </div>
            
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1" for="sku">
                SKU
              </label>
              <input 
                type="text" 
                id="sku" 
                v-model="productForm.sku" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
              <div v-if="errors.sku" class="text-red-500 text-sm mt-1">{{ errors.sku[0] }}</div>
            </div>
            
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1" for="description">
                Description <span class="text-red-500">*</span>
              </label>
              <textarea 
                id="description" 
                v-model="productForm.description" 
                rows="6"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
              ></textarea>
              <div v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description[0] }}</div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div v-if="!vendorMode">
                <label class="block text-sm font-medium text-gray-700 mb-1" for="vendor_id">
                  Vendor <span class="text-red-500">*</span>
                </label>
                <select 
                  id="vendor_id" 
                  v-model="productForm.vendor_id" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  required
                >
                  <option value="">Select Vendor</option>
                  <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
                    {{ vendor.business_name }}
                  </option>
                </select>
                <div v-if="errors.vendor_id" class="text-red-500 text-sm mt-1">{{ errors.vendor_id[0] }}</div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="category_id">
                  Category <span class="text-red-500">*</span>
                </label>
                <select 
                  id="category_id" 
                  v-model="productForm.category_id" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  :disabled="(!vendorMode) && !productForm.vendor_id"
                  required
                >
                  <option value="">{{ vendorMode ? 'Select Category' : (productForm.vendor_id ? 'Select Category' : 'Select a Vendor first') }}</option>
                  <option v-for="category in filteredCategories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
                <div v-if="errors.category_id" class="text-red-500 text-sm mt-1">{{ errors.category_id[0] }}</div>
              </div>
            </div>

            <!-- Subcategory select (depends on category) -->
            <div class="mt-4">
              <label class="block text-sm font-medium text-gray-700 mb-1" for="subcategory_id">
                Subcategory
              </label>
              <select id="subcategory_id" v-model="productForm.subcategory_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" :disabled="!productForm.category_id">
                <option value="">-- Select Subcategory --</option>
                <option v-for="s in subcategories" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
            </div>

            <!-- Attributes -->
            <div v-if="attributes && attributes.length" class="mt-6 space-y-4">
              <div class="flex items-center justify-between">
                <h4 class="text-sm font-semibold text-gray-800">Attributes</h4>
                <p class="text-xs text-gray-500">Choose which attributes apply to this product and set their values.</p>
              </div>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div
                  v-for="attr in attributes"
                  :key="attr.id"
                  class="border border-gray-200 rounded-xl bg-white p-4 shadow-sm hover:shadow-md transition-shadow duration-150"
                >
                  <div class="flex items-start justify-between gap-3">
                    <div>
                      <div class="flex items-center gap-2">
                        <span class="font-semibold text-gray-900">{{ attr.name }}</span>
                        <span class="text-xs uppercase tracking-wide text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">
                          {{ (attr.type || attr.input_type || '').toUpperCase() || 'TYPE' }}
                        </span>
                        <span
                          v-if="attr.is_required"
                          class="text-xs uppercase tracking-wide text-red-500 bg-red-50 px-2 py-0.5 rounded-full"
                        >
                          Required
                        </span>
                      </div>
                      <p v-if="attr.subcategory_name" class="text-xs text-gray-500 mt-1">
                        Linked to {{ attr.subcategory_name }}
                      </p>
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs text-gray-600">
                      <input
                        type="checkbox"
                        class="h-4 w-4 text-blue-600 border-gray-300 rounded"
                        :checked="isAttributeActive(attr)"
                        :disabled="attr.is_required"
                        @change="toggleAttribute(attr, $event.target.checked)"
                      />
                      <span>{{ attr.is_required ? 'Auto-included' : 'Include' }}</span>
                    </label>
                  </div>

                  <div
                    class="mt-4 space-y-3"
                    :class="{
                      'pointer-events-none opacity-40': !isAttributeActive(attr) && !attr.is_required
                    }"
                  >
                    <template v-if="isSingleChoice(attr) && attr.options && attr.options.length">
                      <div class="flex flex-wrap gap-2">
                        <label
                          v-for="opt in attr.options"
                          :key="getOptionValue(opt)"
                          class="px-3 py-2 border rounded-lg cursor-pointer transition flex items-center gap-2 text-sm"
                          :class="{
                            'border-blue-500 bg-blue-50 text-blue-700': attributeValues[attr.id] === getOptionValue(opt),
                            'border-gray-200 text-gray-700 bg-white hover:border-gray-300': attributeValues[attr.id] !== getOptionValue(opt)
                          }"
                        >
                          <input
                            type="radio"
                            class="sr-only"
                            :value="getOptionValue(opt)"
                            v-model="attributeValues[attr.id]"
                            :disabled="!isAttributeActive(attr)"
                          />
                          <span class="font-medium">{{ getOptionLabel(opt) }}</span>
                          <i
                            v-if="attributeValues[attr.id] === getOptionValue(opt)"
                            class="fa-solid fa-check text-xs text-blue-600"
                          ></i>
                        </label>
                      </div>
                    </template>

                    <template v-else-if="isMultiChoice(attr) && attr.options && attr.options.length">
                      <div class="flex flex-wrap gap-2">
                        <label
                          v-for="opt in attr.options"
                          :key="getOptionValue(opt)"
                          class="px-3 py-2 border rounded-lg cursor-pointer transition flex items-center gap-2 text-sm"
                          :class="{
                            'border-blue-500 bg-blue-50 text-blue-700': isOptionSelected(attr.id, getOptionValue(opt)),
                            'border-gray-200 text-gray-700 bg-white hover:border-gray-300': !isOptionSelected(attr.id, getOptionValue(opt))
                          }"
                        >
                          <input
                            type="checkbox"
                            class="sr-only"
                            :value="getOptionValue(opt)"
                            v-model="attributeValues[attr.id]"
                            :disabled="!isAttributeActive(attr)"
                          />
                          <span class="font-medium">{{ getOptionLabel(opt) }}</span>
                          <i
                            v-if="isOptionSelected(attr.id, getOptionValue(opt))"
                            class="fa-solid fa-check text-xs text-blue-600"
                          ></i>
                        </label>
                      </div>
                    </template>

                    <template v-else-if="!isMultiChoice(attr) && !isSingleChoice(attr)">
                      <input
                        type="text"
                        :placeholder="'Enter ' + attr.name"
                        v-model="attributeValues[attr.id]"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                        :disabled="!isAttributeActive(attr)"
                      />
                    </template>

                    <p
                      v-if="isAttributeActive(attr) && (!attr.options || !attr.options.length) && (isSingleChoice(attr) || isMultiChoice(attr))"
                      class="text-xs text-gray-500"
                    >
                      No options configured yet for this attribute.
                    </p>
                    <p
                      v-if="!isAttributeActive(attr) && !attr.is_required"
                      class="text-xs text-gray-500"
                    >
                      Check "Include" to add a value for {{ attr.name }}.
                    </p>
                  </div>
                </div>
              </div>
            </div>

          </div>
          
          <!-- Pricing and Inventory -->
          <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Pricing & Inventory</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="price">
                  Regular Price <span class="text-red-500">*</span>
                </label>
                <div class="mb-2 text-sm text-gray-600">Commission Rate: <span class="font-medium">{{ commissionRate !== '' ? commissionRate + '%' : '—' }}</span></div>
                <div class="relative">
                  <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                    RWF
                  </span>
                  <input 
                    type="number" 
                    id="price" 
                    v-model="productForm.price" 
                    step="0.01" 
                    min="0" 
                    class="w-full pl-12 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required
                  >
                </div>
                <div v-if="errors.price" class="text-red-500 text-sm mt-1">{{ errors.price[0] }}</div>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="sale_price">
                  Sale Price
                </label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                    RWF
                  </span>
                  <input 
                    type="number" 
                    id="sale_price" 
                    v-model="productForm.sale_price" 
                    step="0.01" 
                    min="0" 
                    class="w-full pl-12 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  >
                </div>
                <div v-if="errors.sale_price" class="text-red-500 text-sm mt-1">{{ errors.sale_price[0] }}</div>
              </div>
            </div>
            
            <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
              <div v-if="!vendorMode">
                <label class="block text-sm font-medium text-gray-700 mb-1" for="commission_rate">Commission Rate (%) <span class="text-red-500">*</span></label>
                <div class="relative">
                  <input type="number" id="commission_rate" v-model="productForm.commission_rate" step="0.01" min="0" max="100" placeholder="Enter commission rate (e.g., 15.5)" class="w-full pr-8 pl-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required />
                  <span class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500"> % </span>
                </div>
                <div v-if="errors.commission_rate" class="text-red-500 text-sm mt-1">{{ errors.commission_rate[0] }}</div>
                <div class="text-xs text-gray-500 mt-1">Specify the commission percentage for this product (vendor overrides category).</div>
              </div>

              <div v-if="!vendorMode">
                <label class="inline-flex items-center">
                  <input type="checkbox" v-model="productForm.cashback_enabled" class="text-blue-500 focus:ring-blue-500" />
                  <span class="ml-2">Enable Cashback</span>
                </label>
                <div v-if="productForm.cashback_enabled" class="mt-2">
                  <input type="number" v-model="productForm.cashback_percentage" step="0.01" min="0" max="100" placeholder="Cashback %" class="w-full pr-8 pl-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" />
                  <div v-if="errors.cashback_percentage" class="text-red-500 text-sm mt-1">{{ errors.cashback_percentage[0] }}</div>
                </div>
                <div class="text-xs text-gray-500 mt-1">If enabled, customers receive this % as cashback on purchase.</div>
              </div>

              <div v-if="!vendorMode">
                <label class="inline-flex items-center">
                  <input type="checkbox" v-model="productForm.miles_enabled" class="text-blue-500 focus:ring-blue-500" />
                  <span class="ml-2">Enable Miles</span>
                </label>
                  <div class="ml-3 text-sm text-gray-700 inline-block" v-if="productForm.miles_enabled">
                    Estimated: <span class="font-medium">{{ estimatedMiles }}</span> miles
                  </div>
                  <!-- No per-product miles amount: use global conversion settings -->
                <div class="text-xs text-gray-500 mt-1">If enabled, miles will be awarded using global conversion settings.</div>
              </div>

            </div>
            
            <div class="mt-4">
              <label class="block text-sm font-medium text-gray-700 mb-1" for="quantity">
                Stock Quantity <span class="text-red-500">*</span>
              </label>
              <input 
                type="number" 
                id="quantity" 
                v-model="productForm.quantity" 
                min="0" 
                class="w-full md:w-1/2 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                required
              >
              <div v-if="errors.quantity" class="text-red-500 text-sm mt-1">{{ errors.quantity[0] }}</div>
            </div>
          </div>
          
          <!-- Product Images -->
          <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Product Images</h3>
            
            <!-- Image URL Input -->
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-1" for="image_url">
                Add Image URL
              </label>
              <div class="flex space-x-2">
                <input 
                  type="url" 
                  id="image_url" 
                  v-model="imageUrl" 
                  class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  placeholder="https://example.com/image.jpg"
                >
                <button 
                  type="button"
                  @click="addImageUrl"
                  class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded"
                >
                  Add URL
                </button>
              </div>
              <p class="text-gray-500 text-sm mt-1">Add direct links to product images</p>
            </div>
            
            <!-- Preview of added image URLs -->
            <div v-if="imageUrls.length > 0" class="mb-4">
              <p class="text-sm font-medium text-gray-700 mb-2">
                Added Image URLs
              </p>
              <div class="flex flex-wrap gap-3">
                <div 
                  v-for="(url, index) in imageUrls" 
                  :key="index"
                  class="relative group w-24 h-24 border rounded overflow-hidden"
                >
                  <img 
                    :src="url" 
                    alt="Product image preview"
                    class="w-full h-full object-cover"
                    @error="handleImageError(index)"
                  >
                  <button
                    type="button"
                    @click="removeImageUrl(index)"
                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"
                    title="Remove image"
                  >
                    <i class="fa-solid fa-xmark text-xs"></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- File Upload -->
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1" for="new_images">
                Upload Images
              </label>
              <input 
                type="file" 
                id="new_images" 
                @change="handleImageUpload" 
                multiple 
                accept="image/*" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
              <p class="text-gray-500 text-sm mt-1">You can select multiple images. Max file size: 2MB each.</p>
            </div>

            <!-- Preview of selected files -->
            <div v-if="imageFiles.length > 0" class="mt-4">
              <p class="text-sm font-medium text-gray-700 mb-2">
                Selected Files
              </p>
              <div class="flex flex-wrap gap-3">
                <div 
                  v-for="(file, index) in imageFiles" 
                  :key="'file-' + index"
                  class="relative group w-24 h-24 border rounded overflow-hidden"
                >
                  <img 
                    :src="getFilePreviewUrl(file)" 
                    alt="Product image preview"
                    class="w-full h-full object-cover"
                  >
                  <button
                    type="button"
                    @click="removeImageFile(index)"
                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity"
                    title="Remove file"
                  >
                    <i class="fa-solid fa-xmark text-xs"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="md:col-span-1">
          <!-- Product Options (Admin Only) -->
          <div v-if="!vendorMode" class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Product Options</h3>

            <div class="mb-4">
              <label class="flex items-center">
                <input type="checkbox" v-model="productForm.featured" class="text-blue-500 focus:ring-blue-500">
                <span class="ml-2 text-sm font-medium text-gray-700">Featured Product</span>
              </label>
              <p class="text-gray-500 text-xs ml-6 mt-1">Featured products appear in special sections across the site</p>
            </div>
          </div>
        </div>
        <!-- debug panel removed -->
      </div>
      
      <div class="mt-6 flex justify-end space-x-3">
        <a :href="vendorMode ? '/vendor/products' : '/admin/products'" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
          Cancel
        </a>
        <button 
          type="submit" 
          :disabled="isSaving"
          class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-60"
        >
          <span v-if="!isSaving">Create Product</span>
          <span v-else>Saving...</span>
        </button>
      </div>
    </form>
    </div>
  </component>
</template>

<script>
import { ref, reactive, onMounted, watch, computed } from 'vue';
import { useSettings } from '../composables/useSettings.js';
import axios from 'axios';
import VendorLayout from './VendorLayout.vue';
import AdminLayout from './AdminLayout.vue';

export default {
  name: 'ProductCreateManagement',
  components: {
    AdminLayout,
    VendorLayout
  },
  props: {
    vendorMode: { type: Boolean, default: false }
  },
  computed: {
    layoutComponent() {
      return this.vendorMode ? VendorLayout : AdminLayout;
    }
  },
  setup(props) {
    const categories = ref([]);
    const vendorCategories = ref([]);
    const canCreate = ref(true);
    const blockedMessage = ref('');
    const vendors = ref([]);
    const subcategories = ref([]);
    const attributes = ref([]);
    const attributeValues = ref({});
    const activeAttributes = ref({});

    const singleChoiceTypes = ['select', 'radio'];
    const multiChoiceTypes = ['checkbox', 'multiselect'];

    const isSingleChoice = (attr) => singleChoiceTypes.includes((attr?.type || '').toLowerCase());
    const isMultiChoice = (attr) => multiChoiceTypes.includes((attr?.type || '').toLowerCase());

    const getOptionValue = (opt) => {
      if (opt === null || opt === undefined) return '';
      if (typeof opt === 'string') return opt;
      if (Array.isArray(opt)) return opt[1] ?? opt[0] ?? '';
      if (typeof opt === 'object') {
        return opt.value ?? opt.id ?? opt.label ?? '';
      }
      return String(opt);
    };

    const getOptionLabel = (opt) => {
      if (opt === null || opt === undefined) return '';
      if (typeof opt === 'string') return opt;
      if (Array.isArray(opt)) return opt[0] ?? opt[1] ?? '';
      if (typeof opt === 'object') {
        return opt.label ?? opt.value ?? opt.id ?? '';
      }
      return String(opt);
    };

    const normalizeAttributeValue = (attr, value) => {
      if (isMultiChoice(attr)) {
        if (Array.isArray(value)) {
          value = value.filter(v => v !== null && v !== undefined && v !== '');
        } else if (value === null || value === undefined || value === '') {
          value = [];
        } else {
          value = [value];
        }
      } else {
        if (Array.isArray(value)) {
          value = value.length ? value[0] : '';
        }
        if (value === null || value === undefined) {
          value = '';
        }
      }
      return value;
    };

    const syncAttributeValueShape = (list, existing = {}) => {
      const next = {};
      const prevActive = activeAttributes.value || {};
      const nextActive = {};
      list.forEach((attr) => {
        const key = String(attr.id);
        let value = normalizeAttributeValue(attr, existing[key]);
        const hasExistingSelection = Array.isArray(value)
          ? value.length > 0
          : value !== '' && value !== null && value !== undefined;
        const shouldActivate = attr.is_required || prevActive[key] || hasExistingSelection;
        nextActive[key] = !!shouldActivate;
        if (!nextActive[key]) {
          value = isMultiChoice(attr) ? [] : '';
        }
        next[key] = value;
        next[attr.id] = value;
      });
      activeAttributes.value = nextActive;
      return next;
    };

    const attributeLookup = computed(() => {
      const map = new Map();
      (attributes.value || []).forEach((attr) => {
        map.set(String(attr.id), attr);
      });
      return map;
    });

    const buildAttributePayload = () => {
      const payload = {};
      const source = attributeValues.value || {};
      Object.entries(source).forEach(([key, raw]) => {
        const attr = attributeLookup.value.get(String(key));
        if (!attr) return;
        const isActive = attr.is_required || !!activeAttributes.value[String(key)];
        if (!isActive) return;
        if (Array.isArray(raw)) {
          const filtered = raw.filter(v => v !== null && v !== undefined && v !== '');
          if (filtered.length) {
            payload[key] = filtered;
          }
        } else if (raw !== null && raw !== undefined && raw !== '') {
          payload[key] = raw;
        }
      });
      return payload;
    };

    const isAttributeActive = (attr) => {
      if (!attr) return false;
      if (attr.is_required) return true;
      return !!activeAttributes.value[String(attr.id)];
    };

    const toggleAttribute = (attr, checked) => {
      if (!attr || attr.is_required) return;
      const key = String(attr.id);
      const nextActive = { ...activeAttributes.value, [key]: checked };
      if (!checked) {
        attributeValues.value[key] = isMultiChoice(attr) ? [] : '';
      } else {
        attributeValues.value[key] = normalizeAttributeValue(attr, attributeValues.value[key]);
      }
      attributeValues.value[attr.id] = attributeValues.value[key];
      activeAttributes.value = nextActive;
    };

    const isOptionSelected = (attrId, optionValue) => {
      const key = String(attrId);
      const current = attributeValues.value[key];
      if (Array.isArray(current)) {
        return current.includes(optionValue);
      }
      return current === optionValue;
    };
    const loading = ref(true);
    const errors = ref({});
    const imageUrl = ref('');
    const imageUrls = ref([]);
    const imageFiles = ref([]);
    
    const productForm = reactive({
      name: '',
      slug: '',
      sku: '',
      description: '',
      price: 0,
      sale_price: null,
      quantity: 0,
      category_id: '',
      subcategory_id: '',
      vendor_id: '',
      featured: false,
      commission_rate: null,
  cashback_enabled: false,
  cashback_percentage: null,
  miles_enabled: false
    });
  const isSaving = ref(false)

  const { getSetting, settings: siteSettings } = useSettings()

  // Fetch all vendors (optionally filtered by category via API later)
  const getAllVendors = async () => {
    try {
      // Prefer admin endpoint which returns vendors with their assigned categories
      let resp
      try {
        resp = await axios.get('/api/admin/vendors-simple')
      } catch (e) {
        // Fallback to public vendors endpoint
        resp = await axios.get('/api/vendors')
      }

      const data = resp.data || {}

      // Normalize common shapes
      if (data.vendors && Array.isArray(data.vendors)) {
        vendors.value = data.vendors
      } else if (Array.isArray(data)) {
        vendors.value = data
      } else if (data.data && Array.isArray(data.data)) {
        vendors.value = data.data
      } else if (data.vendors && data.vendors.data && Array.isArray(data.vendors.data)) {
        vendors.value = data.vendors.data
      } else {
        vendors.value = []
      }

      // The admin vendors-simple endpoint may include categories; if present and we don't have categories yet, use them
      if ((!categories.value || categories.value.length === 0) && data.categories && Array.isArray(data.categories)) {
        categories.value = data.categories
      }
    } catch (e) { vendors.value = []; console.error('Error fetching vendors', e) }
  }

  const getSubcategories = async (categoryId) => {
    try {
      if (!categoryId) { subcategories.value = []; return }
      const url = (typeof props !== 'undefined' && props.vendorMode)
        ? '/api/vendor/subcategories'
        : '/api/admin/subcategories'
      const r = await axios.get(url, { params: { category_id: categoryId } })
      // API may return list or wrapped object
      subcategories.value = Array.isArray(r.data) ? r.data : (r.data.subcategories || r.data.data || [])
    } catch (e) { subcategories.value = []; console.error(e) }
  }

  const getAttributesForSubcategory = async (subcategoryId) => {
    try {
      const params = {}
      if (subcategoryId) params.subcategory_id = subcategoryId
      else if (productForm.category_id) params.category_id = productForm.category_id
      else { attributes.value = []; attributeValues.value = {}; activeAttributes.value = {}; return }
      const url = (typeof props !== 'undefined' && props.vendorMode)
        ? '/api/vendor/attributes'
        : '/api/admin/attributes'
      const r = await axios.get(url, { params })
      const list = Array.isArray(r.data) ? r.data : (r.data.attributes || r.data.data || [])
      attributes.value = list
      attributeValues.value = syncAttributeValueShape(list, attributeValues.value)
    } catch (e) { attributes.value = []; attributeValues.value = {}; activeAttributes.value = {}; console.error(e) }
  }

  // Compute estimated miles using global conversion rate (RWF per mile)
  const estimatedMiles = computed(() => {
      const price = Number(productForm.price || 0)
      if (!price || price <= 0) return 0
      // Prefer 'miles_conversion_rate' then 'miles_to_currency_rate', fallback to 1000
      const rateStr = getSetting('miles_conversion_rate') || getSetting('miles_to_currency_rate') || '1000'
      const rate = Number(rateStr) || 1000
      if (rate <= 0) return 0
      return Math.round(price / rate)
    })

  const commissionRate = computed(() => {
      // Prefer vendor-specific commission if vendor selected and vendor has commission_rate
      if (productForm.vendor_id && vendors.value && vendors.value.length) {
        const v = vendors.value.find(x => String(x.id) === String(productForm.vendor_id))
        if (v && (v.commission_rate !== undefined && v.commission_rate !== null)) {
          return Number(v.commission_rate)
        }
      }

      // Fallback to category default
      if (productForm.category_id && categories.value && categories.value.length) {
        const c = categories.value.find(x => String(x.id) === String(productForm.category_id))
        if (c && (c.default_commission_rate !== undefined && c.default_commission_rate !== null)) {
          return Number(c.default_commission_rate)
        }
      }

      // final fallback: global default from settings (not available here) — return empty
      return ''
    })

    // Prefill productForm.commission_rate when computed commissionRate becomes available
    watch(commissionRate, (val) => {
      if ((productForm.commission_rate === null || productForm.commission_rate === undefined || productForm.commission_rate === '') && val !== '') {
        productForm.commission_rate = val
      }
    })
    
    const getCategories = async () => {
      try {
        // Vendor mode: load assigned categories from vendor profile
        if (typeof props !== 'undefined' && props.vendorMode) {
          try {
            const r = await axios.get('/api/vendor/me')
            const v = r.data && r.data.vendor ? r.data.vendor : null
            if (v) {
              const cats = (Array.isArray(v.categories) && v.categories.length) ? v.categories : (v.category ? [v.category] : [])
              vendorCategories.value = cats
              categories.value = cats
              const approved = String(v.status || '').toLowerCase() === 'approved'
              const contractApproved = v.contract && String(v.contract.status || '').toLowerCase() === 'approved'
              if (!approved || !contractApproved) {
                canCreate.value = false
                blockedMessage.value = !approved ? 'Your vendor account is not approved yet.' : 'Your vendor contract is not approved yet.'
              }
              return
            }
          } catch (e) {
            console.warn('Failed to load vendor profile', e)
            // In vendor mode, do not expose all categories if profile fails
            categories.value = []
            vendorCategories.value = []
            return
          }
        }
        // Admin mode: load all categories
        const response = await axios.get('/api/categories');
        if (Array.isArray(response.data)) {
          categories.value = response.data;
        } else if (response.data && Array.isArray(response.data.data)) {
          categories.value = response.data.data;
        } else if (response.data && Array.isArray(response.data.categories)) {
          categories.value = response.data.categories;
        } else {
          categories.value = Array.isArray(response.data) ? response.data : [];
        }
      } catch (error) {
        console.error('Error fetching categories:', error);
      }
    };

    // computed filtered categories for selected vendor
    const filteredCategories = computed(() => {
        if (typeof props !== 'undefined' && props.vendorMode) {
          return (vendorCategories.value && vendorCategories.value.length) ? vendorCategories.value : (categories.value || [])
        }
        if (!productForm.vendor_id) return categories.value || []
        const v = vendors.value.find(x => String(x.id) === String(productForm.vendor_id))
        if (!v) return categories.value || []
        return (v.categories && v.categories.length) ? v.categories : categories.value
      })

    const getVendors = async (categoryId = null) => {
      try {
        // If no category selected, do not fetch vendors — keep list empty
        if (!categoryId) {
          vendors.value = []
          return
        }
        const response = await axios.get('/api/vendors', { params: { category_id: categoryId } })
        // normalize response if wrapper
        vendors.value = response.data || []
      } catch (error) {
        console.error('Error fetching vendors:', error)
        vendors.value = []
      }
    };
    
    const createProduct = async () => {
      if (isSaving.value) return
      isSaving.value = true
      errors.value = {}
      try {
  // Prepare payload from the reactive form. Do not send per-product miles amount.
  const payload = { ...productForm };
        // If subcategory not set, try to infer it from selected attributes
        if (!payload.subcategory_id) {
          try {
            // Prefer any attribute that has a value selected in attributeValues
            let inferred = null
            if (attributes.value && attributes.value.length) {
              for (const a of attributes.value) {
                if (attributeValues.value && Object.prototype.hasOwnProperty.call(attributeValues.value, a.id)) {
                  const selected = attributeValues.value[a.id]
                  const hasSelection = Array.isArray(selected)
                    ? selected.filter(v => v !== null && v !== undefined && v !== '').length > 0
                    : (selected !== null && selected !== undefined && selected !== '')
                  if (hasSelection) {
                    inferred = a
                    break
                  }
                }
              }
              // fallback to first attribute definition
              if (!inferred) inferred = attributes.value[0]
            }
            if (inferred && inferred.subcategory_id) {
              payload.subcategory_id = inferred.subcategory_id
            }
          } catch (e) {
            // ignore inference errors
          }
        }
        // If cashback is enabled, map into DB-ready fields so backend persists it reliably
        if (payload.cashback_enabled) {
          // Use clear flag and numeric column
          payload.can_have_cashback = true;
          // keep cashback_percentage only if present
          if (payload.cashback_percentage === undefined || payload.cashback_percentage === null) {
            delete payload.cashback_percentage;
          }
        }

  // Ensure helper UI-only fields are not sent (none present)

        const formData = new FormData();
        // Append payload fields
        Object.keys(payload).forEach(key => {
          const val = payload[key];
          if (val === null || val === undefined) return;
          if (typeof val === 'boolean') {
            formData.append(key, val ? '1' : '0');
            return;
          }
          formData.append(key, val);
        });
        
        // Append image URLs
        imageUrls.value.forEach(url => {
          formData.append('image_urls[]', url);
        });
        
        // Append image files
        imageFiles.value.forEach(file => {
          formData.append('image_files[]', file);
        });

        // Append attribute values as JSON so backend can persist into product_attribute_values
        const attributePayload = buildAttributePayload()
        if (Object.keys(attributePayload).length) {
          formData.append('attribute_values', JSON.stringify(attributePayload))
        }
        
        const postUrl = (typeof props !== 'undefined' && props.vendorMode) ? '/api/vendor/products' : '/api/admin/products'
        const response = await axios.post(postUrl, formData);
        
        // Redirect to products page
        window.location.href = ((typeof props !== 'undefined' && props.vendorMode) ? '/vendor/products' : '/admin/products');
      } catch (error) {
        console.error('Full error object:', error);
        if (error.response) {
          console.error('Error response:', error.response);
          console.error('Error status:', error.response.status);
          console.error('Error data:', error.response.data);
        }
        if (error.response && error.response.data && error.response.data.errors) {
          errors.value = error.response.data.errors;
          console.error('Validation errors:', errors.value);
        } else {
          console.error('Error creating product:', error);
          alert('An error occurred while creating the product. Please check the console for details.');
        }
      } finally {
        isSaving.value = false
      }
    };
    
    const addImageUrl = () => {
      if (imageUrl.value && !imageUrls.value.includes(imageUrl.value)) {
        imageUrls.value.push(imageUrl.value);
        imageUrl.value = ''; // Clear the input
      }
    };
    
    const removeImageUrl = (index) => {
      imageUrls.value.splice(index, 1);
    };
    
    const handleImageUpload = (event) => {
      const files = event.target.files;
      if (!files.length) return;
      
      // Add selected files to the array
      for (let i = 0; i < files.length; i++) {
        imageFiles.value.push(files[i]);
      }
      
      // Reset the file input
      event.target.value = '';
    };
    
    const removeImageFile = (index) => {
      imageFiles.value.splice(index, 1);
    };
    
    const getFilePreviewUrl = (file) => {
      return URL.createObjectURL(file);
    };

    const formatFieldName = (fieldName) => {
      // Convert field names like 'category_id' to 'Category'
      return fieldName
        .replace(/_id$/, '')
        .replace(/_/g, ' ')
        .replace(/\b\w/g, l => l.toUpperCase());
    };
    
    const handleImageError = (index) => {
      console.warn('Image URL could not be loaded:', imageUrls.value[index]);
    };
    
    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName);
    };
    
    // When category changes, re-fetch vendors filtered by category and clear selected vendor
    watch(() => productForm.category_id, async (newVal, oldVal) => {
      // when category changes, load subcategories and clear selected subcategory and attributes
      await getSubcategories(newVal || null)
      productForm.subcategory_id = ''
      attributes.value = []
      attributeValues.value = {}
      activeAttributes.value = {}
      // maintain vendors logic: if we filter vendors by category elsewhere, keep as-is; do not auto-clear vendor
    })

    // When vendor changes, refresh categories list (if vendors carry categories) and clear category/subcategory
    watch(() => productForm.vendor_id, async (newVal) => {
      productForm.category_id = ''
      productForm.subcategory_id = ''
      attributes.value = []
      attributeValues.value = {}
      activeAttributes.value = {}
      // If vendors aren't preloaded with categories, ensure categories are available
      // We already load categories on mount; filteredCategories will show vendor categories when present
    })

    // When subcategory changes, fetch attributes
    // When subcategory changes, infer and set category first, then fetch attributes
    watch(() => productForm.subcategory_id, async (newVal) => {
      try {
        if (newVal) {
          const sc = subcategories.value.find(s => String(s.id) === String(newVal))
          if (sc) {
            // always set category_id from subcategory to avoid mismatches
            productForm.category_id = sc.category_id
          }
        } else {
          // cleared subcategory -> do not infer category
        }
      } catch (e) { /* ignore */ }

      await getAttributesForSubcategory(newVal || null)
    })

    onMounted(async () => {
      await getCategories()
      if (!(typeof props !== 'undefined' && props.vendorMode)) {
        await getAllVendors()
      } else {
        // In vendor mode, fetch the current vendor's ID and set it automatically
        try {
          const response = await axios.get('/api/vendor/me')
          if (response.data && response.data.vendor && response.data.vendor.id) {
            productForm.vendor_id = response.data.vendor.id
            console.log('Auto-set vendor_id:', productForm.vendor_id)
          }
        } catch (error) {
          console.error('Failed to fetch vendor info:', error)
        }
      }
      loading.value = false
    });
    
    return {
      // data
      categories,
      vendors,
      loading,
      productForm,
      errors,
      imageUrl,
      imageUrls,
      imageFiles,
      isSaving,

      // computed / derived
      commissionRate,
      estimatedMiles,
      filteredCategories,
      canCreate,
      blockedMessage,

      // dependent lists used by the template
      subcategories,
      attributes,
      attributeValues,
      activeAttributes,
      isSingleChoice,
      isMultiChoice,
      getOptionValue,
      getOptionLabel,
      isAttributeActive,
      toggleAttribute,
      isOptionSelected,

      // actions
      createProduct,
      addImageUrl,
      removeImageUrl,
      handleImageUpload,
      removeImageFile,
      getFilePreviewUrl,
      formatFieldName,
      handleImageError,
      handlePageChange
    };
  }
};
</script>


