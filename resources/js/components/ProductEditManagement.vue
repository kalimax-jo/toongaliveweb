<template>
  <component :is="layoutComponent"
    pageTitle="Edit Product" 
    pageDescription="Edit product details, pricing, and images"
    activePage="Products"
    @page-changed="handlePageChange"
  >
    <!-- Header Actions Slot -->
    <template #headerActions>
      <div class="flex items-center space-x-2">
        <button 
          @click="updateProduct" 
          class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md flex items-center space-x-2"
        >
          <i class="fa-solid fa-floppy-disk mr-2"></i>
          <span>Save Changes</span>
        </button>
        <a 
          href="/admin/products" 
          class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md flex items-center"
        >
          Cancel
        </a>
      </div>
    </template>
    
    <!-- debug panel removed -->
    
    <!-- Main Content -->
    <div class="product-edit">

    <div v-if="loading" class="flex justify-center items-center h-64">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>

    <form v-else @submit.prevent="updateProduct" class="bg-white rounded-lg shadow p-6">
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
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="category_id">
                  Category <span class="text-red-500">*</span>
                </label>
                <select 
                  id="category_id" 
                  v-model="productForm.category_id" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                  required
                >
                  <option value="">Select Category</option>
                  <option v-for="category in categories" :key="category.id" :value="category.id">
                    {{ category.name }}
                  </option>
                </select>
                <div v-if="errors.category_id" class="text-red-500 text-sm mt-1">{{ errors.category_id[0] }}</div>
              </div>
              <!-- Subcategory select depends on selected category -->
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="subcategory_id">
                  Subcategory
                </label>
                <select id="subcategory_id" v-model="productForm.subcategory_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" :disabled="!productForm.category_id">
                  <option value="">-- Select Subcategory --</option>
                  <option v-for="s in subcategories" :key="s.id" :value="s.id">{{ s.name }}</option>
                </select>
              </div>
              <!-- Attributes -->
              <div v-if="attributes && attributes.length" class="md:col-span-2">
                <div class="mt-6 space-y-4">
                  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1">
                <h4 class="text-sm font-semibold text-gray-800">Attributes</h4>
                <p class="text-xs text-gray-500">Toggle the attributes that apply to this product and adjust their values.</p>
              </div>
              <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                <div
                  v-for="attr in attributes"
                  :key="attr.id"
                  class="border border-gray-200 rounded-xl bg-white p-4 shadow-sm hover:shadow-md transition-shadow duration-150 flex flex-col"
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
                      Check "Include" to keep values for {{ attr.name }}.
                    </p>
                  </div>
                </div>
              </div>
                </div>
              </div>
              <div class="md:col-span-2 lg:col-span-1">
                <label class="block text-sm font-medium text-gray-700 mb-1" for="vendor">
                  Vendor
                </label>
                <input 
                  type="text" 
                  id="vendor" 
                  :value="product.vendor?.business_name || 'N/A'" 
                  class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-100"
                  readonly
                >
              </div>
            </div>

          </div>
          
          <!-- Rewards & Commission -->
          <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h3 class="text-md font-semibold mb-4">Rewards & Commission</h3>

            <div class="grid grid-cols-1 gap-4">
              <div class="flex items-center space-x-2">
                <label class="block text-sm font-medium text-gray-700">Commission Rate (%)</label>
                <input type="number" v-model="productForm.commission_rate" step="0.01" min="0" max="100" class="px-3 py-2 border rounded" />
              </div>

              <div class="flex items-center space-x-2">
                <div class="flex items-center">
                  <input type="checkbox" id="cashback_enabled" v-model="productForm.cashback_enabled" class="h-4 w-4 text-blue-600" />
                  <label class="ml-2 text-sm text-gray-700">Enable Cashback</label>
                </div>
                <input v-if="productForm.cashback_enabled" type="number" v-model="productForm.cashback_percentage" step="0.01" min="0" max="100" class="px-3 py-2 border rounded" placeholder="% cashback" />
              </div>

              <div class="flex items-center space-x-2">
                <div class="flex items-center">
                  <input type="checkbox" id="miles_enabled" v-model="productForm.miles_enabled" class="h-4 w-4 text-blue-600" />
                  <label class="ml-2 text-sm text-gray-700">Enable Miles</label>
                </div>
                <div class="ml-3 text-sm text-gray-700 inline-block" v-if="productForm.miles_enabled">
                  Estimated: <span class="font-medium">{{ estimatedMiles }}</span> miles
                  <span v-if="product.estimated_earned_miles" class="text-xs text-gray-500 ml-2">(product: {{ product.estimated_earned_miles }})</span>
                </div>
                <!-- No per-product miles amount: use global conversion settings -->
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
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-md font-semibold mb-4">Product Images</h3>
            
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 mb-2">
                Current Images
              </label>
              <div class="flex flex-wrap gap-3" v-if="product.images && product.images.length">
                <div 
                  v-for="image in product.images" 
                  :key="image.id" 
                  class="relative w-32 h-32 border rounded overflow-hidden group"
                >
                  <img 
                    :src="image.is_external ? image.path : `/storage/${image.path}`" 
                    :alt="image.title || product.name"
                    class="w-full h-full object-cover"
                  >
                  <button 
                    type="button"
                    @click="deleteImage(image.id)"
                    class="absolute top-2 right-2 bg-white rounded-full w-6 h-6 flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition-opacity"
                  >
                    <i class="fa-solid fa-xmark text-red-500"></i>
                  </button>
                </div>
              </div>
              <div v-else class="bg-gray-100 p-8 flex flex-col items-center justify-center rounded border border-gray-200">
                <i class="fa-solid fa-image text-gray-400 text-3xl mb-2"></i>
                    <p class="text-gray-500">No images uploaded</p>
              </div>
            </div>
            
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
                  class="relative group w-32 h-32 border rounded overflow-hidden"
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
                    class="absolute top-2 right-2 bg-white rounded-full w-6 h-6 flex items-center justify-center shadow opacity-0 group-hover:opacity-100 transition-opacity"
                    title="Remove image"
                  >
                    <i class="fa-solid fa-xmark text-red-500"></i>
                  </button>
                </div>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1" for="new_images">
                Add New Images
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
            <div v-if="errors.images" class="text-red-500 text-sm mt-1">{{ errors.images[0] }}</div>
          </div>
        </div>

        <!-- Product Options -->
        <div class="bg-gray-50 p-4 rounded-lg mb-6">
          <h3 class="text-md font-semibold mb-4">Product Options</h3>

          <div class="mb-4">
            <div class="flex items-center">
              <input 
                type="checkbox" 
                id="featured" 
                v-model="productForm.featured"
                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
              >
              <label class="ml-2 block text-sm text-gray-700" for="featured">
                Featured Product
              </label>
            </div>
            <p class="text-gray-500 text-sm mt-1">
              Featured products appear in special sections of the store.
            </p>
            <div v-if="errors.featured" class="text-red-500 text-sm mt-1">{{ errors.featured[0] }}</div>
          </div>
          
          <div>
            <h4 class="text-sm font-medium text-gray-700 mb-2">Product Info</h4>
            <ul class="bg-white rounded border border-gray-200 divide-y divide-gray-200">
              <li class="flex justify-between px-4 py-2 text-sm">
                <span class="text-gray-500">Created</span>
                <span>{{ formatDate(product.created_at) }}</span>
              </li>
              <li class="flex justify-between px-4 py-2 text-sm">
                <span class="text-gray-500">Last Updated</span>
                <span>{{ formatDate(product.updated_at) }}</span>
              </li>
              <li class="flex justify-between px-4 py-2 text-sm">
                <span class="text-gray-500">Product ID</span>
                <span>{{ product.id }}</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
      
      <div class="md:col-span-1">
      </div>
      </div>
    </form>
  </div>
  </component>
</template>

<script>
import { ref, reactive, onMounted, computed, watch } from 'vue';
import axios from 'axios';
import VendorLayout from './VendorLayout.vue';
import AdminLayout from './AdminLayout.vue';

export default {
  name: 'ProductEditManagement',
  components: {
    AdminLayout,
    VendorLayout
  },
  props: {
    productId: {
      type: [Number, String],
      required: true
    },
    vendorMode: { type: Boolean, default: false }
  },
  setup(props) {
    const product = ref({});
    const categories = ref([]);
    const loading = ref(true);
    const errors = ref({});
  const debugInfo = ref(null);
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
        let value = normalizeAttributeValue(attr, existing[key] ?? existing[attr.id]);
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
        if (Array.isArray(raw)) {
          const filtered = raw.filter(v => v !== null && v !== undefined && v !== '');
          if (filtered.length) {
            payload[key] = filtered;
          } else if (!isActive) {
            payload[key] = [];
          }
        } else if (raw !== null && raw !== undefined && raw !== '') {
          payload[key] = raw;
        } else if (!isActive) {
          payload[key] = null;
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
      featured: false,
      commission_rate: null,
  cashback_enabled: false,
  cashback_percentage: null,
  miles_enabled: false,
      tags: [],
      weight: null,
      dimensions: null,
      featured_image: null
    });
    const imagesToDelete = ref([]);
    const newImages = ref([]);
    const imageUrl = ref('');
    const imageUrls = ref([]);
    

    
    const getProduct = async () => {
      try {
        const base = props.vendorMode ? '/api/vendor/products' : '/api/admin/products'
        const response = await axios.get(`${base}/${props.productId}`);
        product.value = response.data;

        // Populate form with direct product fields
        Object.keys(productForm).forEach(key => {
          if (key in response.data) {
            // Handle SKU specially to avoid 'N/A' display
            if (key === 'sku') {
              productForm[key] = response.data[key] || '';
            } else {
              productForm[key] = response.data[key] !== null && response.data[key] !== undefined ? response.data[key] : '';
            }
          }
        });

        // Map explicit cashback/miles columns into frontend fields (coerce to boolean)
        productForm.cashback_enabled = !!(response.data.can_have_cashback || response.data.cashback_enabled);
        if (response.data.cashback_percentage !== undefined && response.data.cashback_percentage !== null) {
          productForm.cashback_percentage = response.data.cashback_percentage;
        }

        productForm.miles_enabled = !!(response.data.can_have_miles || response.data.miles_enabled);

        // Map featured variations
        if (response.data.is_featured !== undefined) {
          productForm.featured = !!response.data.is_featured;
        } else if (response.data.featured !== undefined) {
          productForm.featured = !!response.data.featured;
        }

        // Map tags if returned as array
        if (Array.isArray(response.data.tags)) {
          productForm.tags = response.data.tags;
        }
        
        // If product has category set, preload subcategories and subcategory-specific attributes
        if (response.data.category_id) {
          productForm.category_id = response.data.category_id
          // fetch subcategories for this category
          await getSubcategories(response.data.category_id)
          // set subcategory if present on product
          if (response.data.subcategory_id) {
            productForm.subcategory_id = response.data.subcategory_id
            await getAttributesForSubcategory(response.data.subcategory_id)
            // If API returned saved attribute values on product, populate attributeValues
            // The API now returns attribute_values as a mapped object (attribute_id => value)
            if (response.data.attribute_values) {
              if (typeof response.data.attribute_values === 'string') {
                try { attributeValues.value = JSON.parse(response.data.attribute_values) } catch(e) { /* ignore parse errors */ }
              } else if (typeof response.data.attribute_values === 'object') {
                attributeValues.value = response.data.attribute_values
              }
            } else if (response.data.product_attribute_values && Array.isArray(response.data.product_attribute_values)) {
              // Fallback: build a map from the raw array
              const map = {}
              response.data.product_attribute_values.forEach(v => {
                const aid = v.attribute_id
                if (!aid) return
                if (v.attribute_option_id) {
                  // collect option ids into array for multiselect, or single value for select
                  if (map[aid] === undefined) map[aid] = v.attribute_option_id
                  else if (Array.isArray(map[aid])) map[aid].push(v.attribute_option_id)
                  else map[aid] = [map[aid], v.attribute_option_id]
                } else if (v.value_json) {
                  map[aid] = v.value_json
                } else {
                  // scalar
                  if (map[aid] === undefined) map[aid] = v.value
                  else if (Array.isArray(map[aid])) map[aid].push(v.value)
                  else map[aid] = [map[aid], v.value]
                }
              })
              attributeValues.value = map
            }
            attributeValues.value = syncAttributeValueShape(attributes.value, attributeValues.value)
          }
        }

        loading.value = false;
      } catch (error) {
        console.error('Error fetching product:', error);
        loading.value = false;
      }
    };
    
    const getCategories = async () => {
      try {
        // Try these endpoints in order until one works
        const endpoints = props.vendorMode
          ? [
              '/api/product-categories', // optional if available
              '/api/direct-categories',
              '/api/categories',
              '/api/debug/categories'
            ]
          : [
              '/api/product-categories', // Our new dedicated endpoint
              '/api/direct-categories',
              '/api/admin/categories',
              '/api/categories',
              '/api/debug/categories'
            ];
        
        let categoriesLoaded = false;
        
        for (const endpoint of endpoints) {
          try {
            console.log(`Trying to fetch categories from ${endpoint}...`);
            const response = await axios.get(endpoint);
            
            if (response.data && (Array.isArray(response.data) || 
                (response.data.categories && Array.isArray(response.data.categories)))) {
              // Extract categories array from response
              const categoryData = Array.isArray(response.data) ? 
                response.data : 
                response.data.categories;
                
              categories.value = categoryData;
              console.log(`Successfully loaded ${categories.value.length} categories from ${endpoint}`);
              categoriesLoaded = true;
              break;
            }
          } catch (endpointError) {
            console.warn(`Endpoint ${endpoint} failed:`, endpointError.message);
          }
        }
        
        if (!categoriesLoaded) {
          console.error('All category endpoints failed');
          // Fall back to hardcoded categories for development purposes
          console.log('Falling back to hardcoded categories');
          categories.value = [
            { id: 1, name: 'Travel' },
            { id: 2, name: 'Cars' },
            { id: 3, name: 'Beverage' },
            { id: 4, name: 'Houses' },
            { id: 5, name: 'Night Life' },
            { id: 6, name: 'Electronics' }
          ];
          console.log('Using fallback categories:', categories.value);
        }
      } catch (error) {
        console.error('Error in getCategories method:', error);
      }
    };
    
    const getSubcategories = async (categoryId) => {
      try {
        if (!categoryId) { subcategories.value = []; return }
        const endpoint = props.vendorMode ? '/api/vendor/subcategories' : '/api/admin/subcategories'
        const r = await axios.get(endpoint, { params: { category_id: categoryId } })
        subcategories.value = Array.isArray(r.data) ? r.data : (r.data.subcategories || r.data.data || [])
      } catch (e) { subcategories.value = []; console.error(e) }
    }

    const getAttributesForSubcategory = async (subcategoryId) => {
      try {
        const params = {}
        if (subcategoryId) params.subcategory_id = subcategoryId
        else if (productForm.category_id) params.category_id = productForm.category_id
        else { attributes.value = []; attributeValues.value = {}; activeAttributes.value = {}; return }
        const endpoint = props.vendorMode ? '/api/vendor/attributes' : '/api/admin/attributes'
        const r = await axios.get(endpoint, { params })
        const list = Array.isArray(r.data) ? r.data : (r.data.attributes || r.data.data || [])
        attributes.value = list
        attributeValues.value = syncAttributeValueShape(list, attributeValues.value)
      } catch (e) { attributes.value = []; attributeValues.value = {}; activeAttributes.value = {}; console.error(e) }
    }
    
    const updateProduct = async () => {
      try {
        // Prepare payload. Do not send per-product miles amount; only the enabled flag.
        const payload = { ...productForm };
        // Map cashback/miles into explicit fields and flags
        if (payload.cashback_enabled) {
          payload.can_have_cashback = true;
          if (payload.cashback_percentage === undefined || payload.cashback_percentage === null) {
            delete payload.cashback_percentage;
          }
        }

        const formData = new FormData();
        // Append payload fields, normalizing values
        Object.keys(payload).forEach(key => {
          const val = payload[key];
          if (val !== undefined && val !== null) {
            formData.set(key, String(val));
          }
          if (val === null || val === undefined) return;
          if (typeof val === 'boolean') {
            formData.append(key, val ? '1' : '0');
            return;
          }

          if (Array.isArray(val)) {
            formData.append(key, JSON.stringify(val));
            return;
          }

          formData.append(key, val);
        });
        
        // Append image IDs to delete
        imagesToDelete.value.forEach(id => {
          formData.append('delete_images[]', id);
        });
        
        // Append new images
        newImages.value.forEach(image => {
          formData.append('new_images[]', image);
        });
        
        // Append image URLs
        imageUrls.value.forEach(url => {
          formData.append('image_urls[]', url);
        });

        // Append attribute values so backend can persist them into product_attribute_values
        const attributePayload = buildAttributePayload()
        formData.append('attribute_values', JSON.stringify(attributePayload))
        
        // NOTE: do NOT set the Content-Type header manually when sending FormData.
        // Let the browser set the boundary automatically. Setting it here causes
        // the request to be sent without the boundary and Laravel won't parse
        // multipart form data correctly (often causing a 500). See Axios docs.
        const base = props.vendorMode ? '/api/vendor/products' : '/api/admin/products'
        
        // Set up the config for multipart form data
        const config = {
          headers: {
            'Content-Type': 'multipart/form-data',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        };

        // Ensure required fields and SKU are present explicitly
        const fieldsToInclude = {
          name: productForm.name,
          description: productForm.description,
          category_id: productForm.category_id,
          sku: productForm.sku || '',  // Ensure SKU is always included, even if empty
          price: productForm.price,
          sale_price: productForm.sale_price,
          quantity: productForm.quantity
        };

        // Add all fields to form data
        Object.entries(fieldsToInclude).forEach(([key, value]) => {
          formData.set(key, String(value ?? ''));
        });
        
        formData.append('_method', 'PUT')
        const res = await axios.post(`${base}/${props.productId}`, formData, config);
        // capture debug info (if any) and show in UI
        if (res.data && res.data.debug) {
          debugInfo.value = res.data.debug;
        }

        // Redirect to products page after brief pause so user can see debug
        setTimeout(() => { window.location.href = '/admin/products'; }, 600);
      } catch (error) {
        if (error.response && error.response.data.errors) {
          errors.value = error.response.data.errors;
        } else {
          console.error('Error updating product:', error);
        }
      }
    };
    
    const deleteImage = (imageId) => {
      imagesToDelete.value.push(imageId);
      
      // Remove from the displayed images
      product.value.images = product.value.images.filter(image => image.id !== imageId);
    };
    
    const handleImageUpload = (event) => {
      const files = event.target.files;
      if (!files.length) return;
      
      // Clear previous selection
      newImages.value = [];
      
      // Add selected files
      for (let i = 0; i < files.length; i++) {
        newImages.value.push(files[i]);
      }
    };
    
    const addImageUrl = async () => {
      if (!imageUrl.value) return;
      
      try {
        const formData = new FormData();
        formData.append('image_urls[]', imageUrl.value);
        
        const base = props.vendorMode ? '/api/vendor/products' : '/api/admin/products';
        const response = await axios.post(`${base}/${props.productId}/images`, formData);
        
        if (response.data.success) {
          // Add to current URLs list if not already included
          if (!imageUrls.value.includes(imageUrl.value)) {
            imageUrls.value.push(imageUrl.value);
          }
          imageUrl.value = ''; // Clear the input
          
          // Refresh product to show new image
          await getProduct();
        }
      } catch (error) {
        console.error('Error adding image URL:', error);
        alert('Failed to add image URL. Please try again.');
      }
    };
    
    const removeImageUrl = (index) => {
      imageUrls.value.splice(index, 1);
    };
    
    const handleImageError = (index) => {
      console.warn('Image URL could not be loaded:', imageUrls.value[index]);
    };
    
    const formatDate = (dateString) => {
      if (!dateString) return 'N/A';
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    };
    
    const handlePageChange = (pageName) => {
      console.log('Page changed to:', pageName);
    };
    
    onMounted(async () => {
      loading.value = true;
      try {
        await Promise.all([getProduct(), getCategories()]);
        // Initialize form with product data
        if (product.value) {
          productForm.value = {
            name: product.value.name,
            description: product.value.description,
            category_id: product.value.category_id,
            subcategory_id: product.value.subcategory_id,
            vendor_id: product.value.vendor_id,
            sku: product.value.sku,
            price: product.value.price,
            sale_price: product.value.sale_price,
            quantity: product.value.quantity,
            can_have_miles: product.value.can_have_miles,
            can_have_cashback: product.value.can_have_cashback,
            cashback_percentage: product.value.cashback_percentage,
            commission_rate: product.value.commission_rate,
            featured: product.value.featured,
            // ... any other fields
          };
          // Clear validation errors
          errors.value = {};
        }
      } catch (error) {
        console.error('Error initializing product data:', error);
      } finally {
        loading.value = false;
      }
    });
    
    // When category changes, load subcategories; only reset selections on user-initiated changes
    watch(() => productForm.category_id, async (newVal, oldVal) => {
      if (newVal === oldVal) return
      await getSubcategories(newVal || null)
      if (oldVal && newVal !== oldVal) {
        productForm.subcategory_id = ''
        attributes.value = []
        attributeValues.value = {}
        activeAttributes.value = {}
      }
    })

    // When subcategory changes, fetch attributes
    watch(() => productForm.subcategory_id, async (newVal) => {
      await getAttributesForSubcategory(newVal || null)
    })

    const estimatedMiles = computed(() => {
      // If API returned estimated_earned_miles on the product object, prefer that
      if (product.value && product.value.estimated_earned_miles) return product.value.estimated_earned_miles
      const price = Number(productForm.price || 0)
      if (!price || price <= 0) return 0
      // Try to read global settings through window.siteSettings if available
      const settings = window.siteSettings || {}
      const rateStr = settings['miles_conversion_rate'] || settings['miles_to_currency_rate'] || '1000'
      const rate = Number(rateStr) || 1000
      if (rate <= 0) return 0
      return Math.round(price / rate)
    })
    
    const layoutComponent = computed(() => (props.vendorMode ? VendorLayout : AdminLayout))

    return {
      layoutComponent,
      product,
      categories,
      loading,
      productForm,
      errors,
      imageUrl,
      imageUrls,
      subcategories,
      attributes,
      attributeValues,
      activeAttributes,
      isSingleChoice,
      isMultiChoice,
      getOptionLabel,
      getOptionValue,
      isAttributeActive,
      toggleAttribute,
      isOptionSelected,
      updateProduct,
      deleteImage,
      handleImageUpload,
      addImageUrl,
      removeImageUrl,
      handleImageError,
      formatDate,
      handlePageChange,
      estimatedMiles
    };
  }
};
</script>








