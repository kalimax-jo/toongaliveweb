<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Contract Settings</h1>
          <p class="mt-1 text-sm text-gray-600">Manage global contract template, articles, and terms</p>
        </div>
        <div class="flex space-x-3">
          <button 
            @click="resetToDefaults"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
          >
            Reset to Defaults
          </button>
          <button 
            @click="saveSettings"
            :disabled="saving"
            class="px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-admin-green to-admin-forest border border-transparent rounded-lg hover:shadow-lg hover:scale-105 disabled:opacity-50 transition-all duration-200"
          >
            {{ saving ? 'Saving...' : 'Save Changes' }}
          </button>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
      </div>

      <!-- Settings Form -->
      <div v-else class="space-y-6">
        <!-- Company Information -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Company Information</h2>
            <p class="text-sm text-gray-500">Basic company details for contracts</p>
          </div>
          <div class="px-6 py-4 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Company Name</label>
                <input 
                  type="text" 
                  v-model="settings.company_name.value"
                  class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Contact Email</label>
                <input 
                  type="email" 
                  v-model="settings.contact_email.value"
                  class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Contract Title</label>
              <input 
                type="text" 
                v-model="settings.contract_title.value"
                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              >
            </div>
          </div>
        </div>

        <!-- Contract Introduction -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Contract Introduction</h2>
            <p class="text-sm text-gray-500">Opening paragraph that appears before all articles</p>
          </div>
          <div class="px-6 py-4">
            <textarea 
              v-model="settings.contract_introduction.value"
              rows="4"
              class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Enter the introduction paragraph for the contract..."
            ></textarea>
            <p class="text-xs text-gray-500 mt-1">This appears at the beginning of every contract</p>
          </div>
        </div>

        <!-- Contract Articles Management -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <div>
              <h2 class="text-lg font-medium text-gray-900">Contract Articles</h2>
              <p class="text-sm text-gray-500">Manage contract articles in order - drag to reorder</p>
            </div>
            <button 
              @click="addNewArticle"
              class="px-4 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-md hover:bg-green-700"
            >
              + Add Article
            </button>
          </div>
          
          <div class="px-6 py-4">
            <div v-if="contractArticles.length === 0" class="text-center py-8 text-gray-500">
              No articles added yet. Click "Add Article" to get started.
            </div>
            
            <!-- Articles List -->
            <div v-else class="space-y-4">
              <div 
                v-for="(article, index) in contractArticles" 
                :key="article.id"
                class="border border-gray-200 rounded-lg p-4 bg-gray-50"
              >
                <div class="flex justify-between items-start mb-3">
                  <div class="flex items-center space-x-3">
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                      Article {{ index + 1 }}
                    </span>
                    <div class="flex space-x-1">
                      <button 
                        @click="moveArticleUp(index)"
                        :disabled="index === 0"
                        class="p-1 text-gray-400 hover:text-gray-600 disabled:opacity-50"
                        title="Move up"
                      >
                        ↑
                      </button>
                      <button 
                        @click="moveArticleDown(index)"
                        :disabled="index === contractArticles.length - 1"
                        class="p-1 text-gray-400 hover:text-gray-600 disabled:opacity-50"
                        title="Move down"
                      >
                        ↓
                      </button>
                    </div>
                  </div>
                  <button 
                    @click="removeArticle(index)"
                    class="text-red-600 hover:text-red-800 text-sm"
                  >
                    Remove
                  </button>
                </div>
                
                <div class="space-y-3">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Article Title</label>
                    <input 
                      type="text" 
                      v-model="article.title"
                      class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="e.g., Vendor Obligations"
                    >
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Article Content</label>
                    <textarea 
                      v-model="article.content"
                      rows="5"
                      class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                      placeholder="Enter the content for this article..."
                    ></textarea>
                    <p class="text-xs text-gray-500 mt-1">You can use bullet points by starting lines with • or -</p>
                  </div>
                  
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Article Type</label>
                      <select 
                        v-model="article.type"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                      >
                        <option value="standard">Standard</option>
                        <option value="obligations">Obligations</option>
                        <option value="responsibilities">Responsibilities</option>
                        <option value="payment">Payment Terms</option>
                        <option value="termination">Termination</option>
                        <option value="legal">Legal</option>
                      </select>
                    </div>
                    
                    <div>
                      <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                      <select 
                        v-model="article.active"
                        class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                      >
                        <option :value="true">Active</option>
                        <option :value="false">Inactive</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Contract Footer -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Contract Footer</h2>
            <p class="text-sm text-gray-500">Closing content and signature section</p>
          </div>
          <div class="px-6 py-4 space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Closing Statement</label>
              <textarea 
                v-model="settings.contract_closing.value"
                rows="3"
                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter closing statement before signatures..."
              ></textarea>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Signature Instructions</label>
              <textarea 
                v-model="settings.signature_instructions.value"
                rows="2"
                class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Instructions for vendor signature..."
              ></textarea>
            </div>
          </div>
        </div>

        <!-- Preview Section -->
        <div class="bg-white shadow rounded-lg">
          <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Contract Preview</h2>
            <p class="text-sm text-gray-500">Preview updates from your saved settings</p>
          </div>
          <div class="px-6 py-4">
            <div class="bg-gray-50 p-6 rounded-md text-sm max-h-96 overflow-y-auto">
              <!-- Preview content -->
              <div v-if="settings.company_name?.value" class="text-center font-bold text-lg mb-4">{{ settings.company_name.value }}</div>
              <div v-if="settings.contract_title?.value" class="text-center font-bold text-md mb-6">{{ settings.contract_title.value }}</div>

              <div
                v-if="!settings.company_name?.value && !settings.contract_title?.value && !settings.contract_introduction?.value && activeArticles.length === 0 && !settings.contract_closing?.value"
                class="text-center text-gray-500"
              >
                Add contract details above to see a preview.
              </div>
              
              <!-- Introduction -->
              <div v-if="settings.contract_introduction?.value" class="mb-6">
                {{ settings.contract_introduction.value }}
              </div>
              
              <!-- Articles -->
              <div v-for="(article, index) in activeArticles" :key="article.id" class="mb-6">
                <h3 class="font-bold text-base mb-2">{{ index + 1 }}. {{ article.title }}</h3>
                <div class="whitespace-pre-line">{{ article.content }}</div>
              </div>
              
              <!-- Closing -->
              <div v-if="settings.contract_closing?.value" class="mb-4">
                {{ settings.contract_closing.value }}
              </div>
              
              <!-- Signature section -->
              <div class="border-t pt-4 mt-6">
                <div class="grid grid-cols-2 gap-8">
                  <div>
                    <div class="border-b border-gray-400 mb-2 h-8"></div>
                    <div class="text-sm">Vendor Signature & Date</div>
                  </div>
                  <div>
                    <div class="border-b border-gray-400 mb-2 h-8"></div>
                    <div class="text-sm">
                      <span v-if="settings.company_name?.value">{{ settings.company_name.value }} </span>Representative & Date
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'

export default {
  name: 'ContractSettings',
  components: {
    AdminLayout
  },
  data() {
    return {
      loading: true,
      saving: false,
      // provide a safe default shape so template bindings like settings.company_name.value
      // don't throw when the API is unavailable or returns an unexpected shape
      settings: {
        company_name: { value: '', description: '' },
        contact_email: { value: '', description: '' },
        contract_title: { value: '', description: '' },
        contract_introduction: { value: '', description: '' },
        contract_closing: { value: '', description: '' },
        signature_instructions: { value: '', description: '' }
      },
      originalSettings: {},
      contractArticles: [],
      nextArticleId: 1
    }
  },
  computed: {
    activeArticles() {
      return this.contractArticles.filter(article => article.active)
    }
  },
  mounted() {
    this.fetchSettings()
  },
  methods: {
    async fetchSettings() {
      try {
        this.loading = true
        const response = await fetch('/api/admin/contract-settings', {
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          }
        })
        
        if (response.ok) {
          const data = await response.json()
          // data.settings should be an object keyed by setting keys with {key,value,description}
          // but guard and normalize into the expected shape for the template
          this.settings = data.settings || this.getDefaultSettings()
          // If settings came back as array/object of objects keyed by key, ensure values are nested
          // If any expected key is missing, fill from defaults
          const defaults = this.getDefaultSettings()
          Object.keys(defaults).forEach(k => {
            if (!this.settings[k]) this.settings[k] = defaults[k]
          })

          this.contractArticles = data.articles || this.getDefaultArticles()
          this.originalSettings = JSON.parse(JSON.stringify(this.settings))
          this.nextArticleId = Math.max(...this.contractArticles.map(a => a.id), 0) + 1
        } else {
          console.error('Failed to fetch contract settings')
          // keep the safe defaults for settings and provide default articles
          this.settings = this.getDefaultSettings()
          this.contractArticles = this.getDefaultArticles()
        }
      } catch (error) {
        console.error('Error fetching contract settings:', error)
        this.settings = this.getDefaultSettings()
        this.contractArticles = this.getDefaultArticles()
      } finally {
        this.loading = false
      }
    },

    getDefaultSettings() {
      return {
        company_name: { value: '', description: '' },
        contact_email: { value: '', description: '' },
        contract_title: { value: '', description: '' },
        contract_introduction: { value: '', description: '' },
        contract_closing: { value: '', description: '' },
        signature_instructions: { value: '', description: '' }
      }
    },
    
    getDefaultArticles() {
      return [
        {
          id: 1,
          title: 'Vendor Obligations',
          content: '• Provide accurate product information and descriptions\n• Maintain adequate inventory levels\n• Process orders promptly and professionally\n• Provide customer support for your products\n• Comply with all applicable laws and regulations',
          type: 'obligations',
          active: true,
          order: 1
        },
        {
          id: 2,
          title: 'Platform Responsibilities',
          content: '• Provide a secure and reliable marketplace platform\n• Process payments and handle transaction disputes\n• Provide marketing and promotional opportunities\n• Offer technical support for platform usage\n• Maintain customer service standards',
          type: 'responsibilities',
          active: true,
          order: 2
        },
        {
          id: 3,
          title: 'Payment Terms',
          content: 'Commission payments will be processed monthly. The platform retains a commission rate as agreed upon during registration. Payments are made via bank transfer within 30 days of the end of each month.',
          type: 'payment',
          active: true,
          order: 3
        },
        {
          id: 4,
          title: 'Termination Clause',
          content: 'Either party may terminate this agreement with 30 days written notice. Upon termination, all outstanding payments will be settled, and access to the platform will be revoked.',
          type: 'termination',
          active: true,
          order: 4
        }
      ]
    },
    
    addNewArticle() {
      const newArticle = {
        id: this.nextArticleId++,
        title: 'New Article',
        content: '',
        type: 'standard',
        active: true,
        order: this.contractArticles.length + 1
      }
      this.contractArticles.push(newArticle)
    },
    
    async removeArticle(index) {
      const ok = await window.AppConfirm?.('Remove this article?')
      if (ok) {
        this.contractArticles.splice(index, 1)
        this.reorderArticles()
      }
    },
    
    moveArticleUp(index) {
      if (index > 0) {
        const article = this.contractArticles[index]
        this.contractArticles.splice(index, 1)
        this.contractArticles.splice(index - 1, 0, article)
        this.reorderArticles()
      }
    },
    
    moveArticleDown(index) {
      if (index < this.contractArticles.length - 1) {
        const article = this.contractArticles[index]
        this.contractArticles.splice(index, 1)
        this.contractArticles.splice(index + 1, 0, article)
        this.reorderArticles()
      }
    },
    
    reorderArticles() {
      this.contractArticles.forEach((article, index) => {
        article.order = index + 1
      })
    },
    
    async saveSettings() {
      try {
        this.saving = true
        
        const settingsArray = Object.keys(this.settings).map(key => ({
          key: key,
          value: this.settings[key].value,
          description: this.settings[key].description
        }))
        
        const response = await fetch('/api/admin/contract-settings', {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
          },
          body: JSON.stringify({
            settings: settingsArray,
            articles: this.contractArticles
          })
        })
        
        if (response.ok) {
          const data = await response.json()
          this.settings = data.settings || {}
          this.originalSettings = JSON.parse(JSON.stringify(this.settings))
          alert('Contract settings and articles saved successfully!')
        } else {
          const errorData = await response.json()
          alert('Failed to save settings: ' + (errorData.message || 'Unknown error'))
        }
      } catch (error) {
        console.error('Error saving contract settings:', error)
        alert('Error saving contract settings')
      } finally {
        this.saving = false
      }
    },
    
    async resetToDefaults() {
      const ok = await window.AppConfirm?.('Reset all contract settings to defaults? This cannot be undone.')
      if (ok) {
        this.settings = JSON.parse(JSON.stringify(this.originalSettings))
        this.contractArticles = this.getDefaultArticles()
        this.nextArticleId = 5
      }
    }
  }
}
</script>
