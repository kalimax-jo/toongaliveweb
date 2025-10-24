<template>
  <AdminLayout
    pageTitle="Nightlife Management"
    pageDescription="Manage nightlife videos and assign products to videos"
    activePage="Nightlife Management"
    @page-changed="handlePageChange"
  >
    <template #headerActions>
      <div class="flex items-center gap-2">
        <!-- View Toggle -->
        <div class="flex items-center bg-gray-100 rounded-md p-1">
          <button 
            @click="viewMode = 'grid'" 
            :class="viewMode === 'grid' ? 'bg-white shadow-sm' : 'text-gray-600'"
            class="px-3 py-1.5 rounded text-sm font-medium transition-all flex items-center gap-1"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
              <path d="M4 11h6a1 1 0 001-1V4a1 1 0 00-1-1H4a1 1 0 00-1 1v6a1 1 0 001 1zM4 21h6a1 1 0 001-1v-6a1 1 0 00-1-1H4a1 1 0 00-1 1v6a1 1 0 001 1zM14 21h6a1 1 0 001-1v-6a1 1 0 00-1-1h-6a1 1 0 00-1 1v6a1 1 0 001 1zM14 11h6a1 1 0 001-1V4a1 1 0 00-1-1h-6a1 1 0 00-1 1v6a1 1 0 001 1z"/>
            </svg>
            Grid
          </button>
          <button 
            @click="viewMode = 'list'" 
            :class="viewMode === 'list' ? 'bg-white shadow-sm' : 'text-gray-600'"
            class="px-3 py-1.5 rounded text-sm font-medium transition-all flex items-center gap-1"
          >
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
              <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
            List
          </button>
        </div>
        
        <button @click="openCreateForm" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md">
          Add Video
        </button>
      </div>
    </template>

    <div class="nightlife-management">
      <!-- Inline Create/Edit Form -->
      <div v-if="showForm" class="mb-6 bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Form Header -->
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <div class="bg-white/20 backdrop-blur-sm rounded-lg p-2">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <h3 class="text-xl font-bold text-white">{{ isEditing ? 'Edit Reel' : 'Create New Reel' }}</h3>
                <p class="text-purple-100 text-sm">{{ isEditing ? 'Update reel details' : 'Add a new reel to your collection' }}</p>
              </div>
            </div>
            <button @click="closeForm" class="text-white hover:bg-white/20 rounded-lg p-2 transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Form Body -->
        <div class="p-6 space-y-6">
          <!-- Title and Description Row -->
          <div class="grid grid-cols-1 gap-6">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                  <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                </svg>
                Title *
              </label>
              <input 
                v-model="form.title" 
                type="text" 
                required 
                placeholder="Enter reel title..."
                class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all px-4 py-3" 
              />
              <div v-if="errors.title" class="text-red-500 text-sm mt-1 flex items-center gap-1">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                {{ errors.title[0] }}
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h3a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
                Caption / Description
              </label>
              <textarea 
                v-model="form.description" 
                rows="3" 
                placeholder="Write a catchy caption for this reel..."
                class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all px-4 py-3 resize-none"
              ></textarea>
              <div v-if="errors.description" class="text-red-500 text-sm mt-1">{{ errors.description[0] }}</div>
              <p class="text-xs text-gray-500 mt-2 flex items-center gap-1">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                </svg>
                This caption will appear on the reel for viewers
              </p>
            </div>
          </div>

          <!-- Video Section -->
          <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
            <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 6a2 2 0 012-2h6a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V6zM14.553 7.106A1 1 0 0014 8v4a1 1 0 00.553.894l2 1A1 1 0 0018 13V7a1 1 0 00-1.447-.894l-2 1z"></path>
              </svg>
              Video Source
            </h4>
            
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Video URL (YouTube, TikTok, etc.)</label>
                <input 
                  v-model="form.video_url" 
                  @change="onVideoUrlChange" 
                  type="text" 
                  placeholder="https://youtube.com/watch?v=..."
                  class="block w-full border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all px-4 py-3" 
                />
              </div>
              
              <div class="relative">
                <div class="absolute inset-0 flex items-center">
                  <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                  <span class="px-3 bg-gray-50 text-gray-500 font-medium">OR</span>
                </div>
              </div>
              
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Video File</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-purple-400 transition-colors">
                  <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                      <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600">
                      <label class="relative cursor-pointer bg-white rounded-md font-medium text-purple-600 hover:text-purple-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-purple-500 px-2">
                        <span>Upload a file</span>
                        <input ref="videoFile" @change="onFileSelected" type="file" accept="video/*" class="sr-only" />
                      </label>
                      <p class="pl-1">or drag and drop</p>
                    </div>
                    <p class="text-xs text-gray-500">MP4, MOV up to 50MB</p>
                  </div>
                </div>
              </div>

              <!-- Video Preview -->
              <div v-if="preview.type" class="mt-4 bg-white rounded-lg p-4 border border-gray-200">
                <div class="flex items-center justify-between mb-3">
                  <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    {{ preview.type.toUpperCase() }} Detected
                  </span>
                </div>
                <div class="rounded-lg overflow-hidden bg-black">
                  <div v-if="['youtube','tiktok','gdrive'].includes(preview.type)">
                    <iframe :src="preview.embed" class="w-full h-64" frameborder="0" allowfullscreen></iframe>
                  </div>
                  <div v-else-if="preview.type === 'local'">
                    <video class="w-full h-64 object-contain" controls>
                      <source :src="preview.preview" type="video/mp4" />
                    </video>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Product Selection -->
          <div class="bg-blue-50 rounded-xl p-5 border border-blue-200">
            <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
              </svg>
              Link to Product (Optional)
            </h4>
            
            <div class="relative">
              <label class="block text-sm font-medium text-gray-700 mb-2">Search Products</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                  </svg>
                </div>
                <input 
                  v-model="productQuery" 
                  @input="onProductSearch" 
                  type="text" 
                  placeholder="Search for a product..." 
                  class="block w-full pl-10 border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all py-3" 
                />
                <div v-if="productSearchLoading" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                  <div class="animate-spin rounded-full h-5 w-5 border-2 border-blue-500 border-t-transparent"></div>
                </div>
              </div>
              
              <!-- Search Results Dropdown -->
              <div v-if="productResults.length" class="absolute z-20 mt-2 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-64 overflow-auto">
                <ul class="divide-y divide-gray-100">
                  <li v-for="p in productResults" :key="p.id" @click="selectProduct(p)" class="px-4 py-3 hover:bg-blue-50 cursor-pointer transition-colors">
                    <div class="flex items-center gap-3">
                      <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center text-white font-bold">
                        {{ p.name.charAt(0).toUpperCase() }}
                      </div>
                      <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-gray-900 truncate">{{ p.name }}</div>
                        <div class="text-xs text-gray-500 flex items-center gap-2">
                          <span>{{ p.vendor ? (p.vendor.business_name || p.vendor.name) : 'Vendor N/A' }}</span>
                          <span class="text-gray-300">•</span>
                          <span class="font-medium text-blue-600">{{ formatPrice(p.price) }}</span>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
              
              <!-- Selected Product -->
              <div v-if="selectedProduct" class="mt-3 bg-white rounded-lg p-4 border-2 border-blue-200">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center text-white font-bold text-sm">
                      {{ selectedProduct.name.charAt(0).toUpperCase() }}
                    </div>
                    <div>
                      <div class="text-sm font-semibold text-gray-900">{{ selectedProduct.name }}</div>
                      <div class="text-xs text-gray-500" v-if="selectedProduct.price !== undefined">
                        {{ formatPrice(selectedProduct.price) }}
                      </div>
                    </div>
                  </div>
                  <button @click.prevent="clearSelectedProduct" class="text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg p-2 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Form Footer -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
          <button @click="closeForm" class="px-6 py-2.5 bg-white border border-gray-300 text-gray-700 rounded-lg font-medium hover:bg-gray-50 transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
            Cancel
          </button>
          <button 
            @click="submitForm" 
            :disabled="submitting" 
            class="px-8 py-2.5 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg font-semibold hover:from-purple-700 hover:to-pink-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all flex items-center gap-2 shadow-lg"
          >
            <svg v-if="!submitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            <div v-else class="animate-spin rounded-full h-5 w-5 border-2 border-white border-t-transparent"></div>
            {{ submitting ? 'Saving...' : (isEditing ? 'Update Reel' : 'Create Reel') }}
          </button>
        </div>
      </div>

      <!-- Videos Table -->
      <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:p-6">
          <div class="mb-4">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Videos</h3>
            <p class="mt-1 text-sm text-gray-500">Manage nightlife videos and assign products</p>
          </div>

          <div v-if="loading" class="text-center py-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
            <p class="mt-2 text-gray-500">Loading videos...</p>
          </div>

          <div v-else>
            <!-- Card Grid View -->
            <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
              <div v-for="video in (videos.data || videos)" :key="video.id" class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                <!-- Video Thumbnail -->
                <div class="relative aspect-[9/16] bg-gray-900 group cursor-pointer" @click="openPreview(video)">
                  <!-- Thumbnail/Preview -->
                  <div v-if="getVideoThumbnail(video)" class="absolute inset-0">
                    <img :src="getVideoThumbnail(video)" :alt="video.title" class="w-full h-full object-cover" />
                  </div>
                  <div v-else class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-purple-600 to-pink-600">
                    <svg class="w-16 h-16 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                  </div>
                  
                  <!-- Play Button Overlay -->
                  <div class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity">
                    <div class="bg-white/90 rounded-full p-4">
                      <svg class="w-8 h-8 text-gray-900" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                      </svg>
                    </div>
                  </div>
                  
                  <!-- Status Badge -->
                  <div class="absolute top-2 right-2">
                    <span :class="video.status === 'approved' ? 'bg-green-500' : (video.status === 'rejected' ? 'bg-red-500' : 'bg-yellow-500')" class="inline-flex px-2 py-1 text-xs font-bold text-white rounded-full shadow-lg">
                      {{ video.status || 'pending' }}
                    </span>
                  </div>
                  
                  <!-- Stats Overlay (Bottom) -->
                  <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/80 to-transparent p-3">
                    <div class="flex items-center justify-between text-white text-xs">
                      <div class="flex items-center gap-3">
                        <span class="flex items-center gap-1">
                          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                          </svg>
                          {{ video.views_count || 0 }}
                        </span>
                        <span class="flex items-center gap-1">
                          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                          </svg>
                          {{ video.likes_count || 0 }}
                        </span>
                      </div>
                      <span class="text-xs">{{ formatDate(video.created_at) }}</span>
                    </div>
                  </div>
                </div>
                
                <!-- Video Info -->
                <div class="p-4">
                  <h3 class="font-semibold text-gray-900 text-sm mb-2 line-clamp-2">{{ video.title }}</h3>
                  
                  <div v-if="video.vendor || video.product" class="text-xs text-gray-600 mb-3 space-y-1">
                    <div v-if="video.vendor" class="flex items-center gap-1">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                      </svg>
                      <span>{{ video.vendor.name || video.vendor.business_name }}</span>
                    </div>
                    <div v-if="video.product" class="flex items-center gap-1">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
                      </svg>
                      <span class="truncate">{{ video.product.name }}</span>
                    </div>
                  </div>
                  
                  <!-- Actions -->
                  <div class="flex flex-wrap gap-2">
                    <a :href="`/admin/reels/${video.id}/preview`" target="_blank" class="flex-1 text-center px-3 py-1.5 bg-blue-50 text-blue-600 hover:bg-blue-100 rounded text-xs font-medium transition-colors">
                      View
                    </a>
                    <button @click="editVideo(video)" class="flex-1 text-center px-3 py-1.5 bg-gray-50 text-gray-600 hover:bg-gray-100 rounded text-xs font-medium transition-colors">
                      Edit
                    </button>
                  </div>
                  
                  <div class="flex gap-2 mt-2">
                    <button v-if="video.status !== 'approved'" @click="approveVideo(video)" class="flex-1 px-3 py-1.5 bg-green-50 text-green-600 hover:bg-green-100 rounded text-xs font-medium transition-colors">
                      Approve
                    </button>
                    <button v-if="video.status !== 'rejected'" @click="rejectVideo(video)" class="flex-1 px-3 py-1.5 bg-orange-50 text-orange-600 hover:bg-orange-100 rounded text-xs font-medium transition-colors">
                      Reject
                    </button>
                    <button @click="deleteVideo(video)" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded text-xs font-medium transition-colors">
                      Delete
                    </button>
                  </div>
                </div>
              </div>
              
              <!-- Empty State -->
              <div v-if="(videos.data && videos.data.length === 0) || (!videos.data && videos.length === 0)" class="col-span-full text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No videos</h3>
                <p class="mt-1 text-sm text-gray-500">Get started by creating a new video.</p>
                <div class="mt-6">
                  <button @click="openCreateForm" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Add Video
                  </button>
                </div>
              </div>
            </div>
            
            <!-- List View -->
            <div v-else-if="viewMode === 'list'" class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Video</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor / Product</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stats</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="video in (videos.data || videos)" :key="video.id" class="hover:bg-gray-50">
                    <!-- Video Info with Thumbnail -->
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="flex items-center">
                        <div class="flex-shrink-0 h-20 w-14 bg-gray-900 rounded overflow-hidden cursor-pointer" @click="openPreview(video)">
                          <img v-if="getVideoThumbnail(video)" :src="getVideoThumbnail(video)" :alt="video.title" class="h-full w-full object-cover" />
                          <div v-else class="h-full w-full flex items-center justify-center bg-gradient-to-br from-purple-600 to-pink-600">
                            <svg class="w-6 h-6 text-white opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                          </div>
                        </div>
                        <div class="ml-4">
                          <div class="text-sm font-medium text-gray-900">{{ video.title }}</div>
                        </div>
                      </div>
                    </td>
                    
                    <!-- Vendor/Product -->
                    <td class="px-6 py-4">
                      <div class="text-sm text-gray-900" v-if="video.vendor">{{ video.vendor.name || video.vendor.business_name }}</div>
                      <div class="text-xs text-gray-500" v-if="video.product">{{ video.product.name }}</div>
                    </td>
                    
                    <!-- Status -->
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="video.status === 'approved' ? 'bg-green-100 text-green-800' : (video.status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800')" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                        {{ video.status || 'pending' }}
                      </span>
                    </td>
                    
                    <!-- Stats -->
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-900 space-y-1">
                        <div class="flex items-center gap-1">
                          <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                          </svg>
                          <span class="text-xs">{{ video.views_count || 0 }}</span>
                        </div>
                        <div class="flex items-center gap-1">
                          <svg class="w-4 h-4 text-red-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                          </svg>
                          <span class="text-xs">{{ video.likes_count || 0 }}</span>
                        </div>
                      </div>
                    </td>
                    
                    <!-- Date -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {{ formatDate(video.created_at) }}
                    </td>
                    
                    <!-- Actions -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                      <div class="flex flex-col gap-1">
                        <div class="flex gap-1">
                          <a :href="`/admin/reels/${video.id}/preview`" target="_blank" class="text-blue-600 hover:text-blue-900 text-xs">View</a>
                          <button @click="editVideo(video)" class="text-gray-600 hover:text-gray-900 text-xs">Edit</button>
                          <button @click="deleteVideo(video)" class="text-red-600 hover:text-red-900 text-xs">Delete</button>
                        </div>
                        <div class="flex gap-1">
                          <button v-if="video.status !== 'approved'" @click="approveVideo(video)" class="text-green-600 hover:text-green-900 text-xs">Approve</button>
                          <button v-if="video.status !== 'rejected'" @click="rejectVideo(video)" class="text-orange-600 hover:text-orange-900 text-xs">Reject</button>
                        </div>
                      </div>
                    </td>
                  </tr>
                  
                  <!-- Empty State -->
                  <tr v-if="(videos.data && videos.data.length === 0) || (!videos.data && videos.length === 0)">
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                      <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                      </svg>
                      <h3 class="mt-2 text-sm font-medium text-gray-900">No videos</h3>
                      <p class="mt-1 text-sm text-gray-500">Get started by creating a new video.</p>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            
            <!-- Pagination -->
            <div v-if="videos.last_page" class="mt-6 flex justify-between items-center">
              <div class="text-sm text-gray-600">Page {{ videos.current_page }} of {{ videos.last_page }}</div>
              <div class="space-x-2">
                <button :disabled="videos.current_page <= 1" @click="fetchPage(videos.current_page - 1)" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed rounded-md text-sm font-medium">Prev</button>
                <button :disabled="videos.current_page >= videos.last_page" @click="fetchPage(videos.current_page + 1)" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed rounded-md text-sm font-medium">Next</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script>
import axios from 'axios'
import AdminLayout from './AdminLayout.vue'
import { useSettings } from '../composables/useSettings.js'

export default {
  name: 'NightlifeManagement',
  components: { AdminLayout },
  data() {
    return {
      videos: [],
      loading: true,
      viewMode: 'grid', // 'grid' or 'list'
      showForm: false,
      isEditing: false,
      submitting: false,
      currentVideo: null,
      form: { title: '', description: '', is_active: true, video_url: '', product_id: null },
      errors: {},
      productQuery: '',
      productResults: [],
      productSearchLoading: false,
      selectedProduct: null,
      searchTimeout: null,
      preview: { type: null, embed: null, preview: null, tmp_path: null },
      selectedFile: null,
    }
  },
  mounted() { this.loadVideos() },
  methods: {
    async loadVideos() {
      try {
        this.loading = true
        const res = await axios.get('/api/admin/reels')
        this.videos = res.data
      } finally { this.loading = false }
    },
    async fetchPage(page) {
      this.loading = true
      try {
        const res = await axios.get('/api/admin/reels', { params: { page } })
        this.videos = res.data
      } finally { this.loading = false }
    },
    async approveVideo(video) { await axios.post(`/api/admin/reels/${video.id}/approve`); this.loadVideos() },
    async rejectVideo(video) { const reason = prompt('Reason (optional)') || ''; await axios.post(`/api/admin/reels/${video.id}/reject`, { reason }); this.loadVideos() },
    editVideo(video) {
      this.currentVideo = video
      this.form = { title: video.title, description: video.description || '', is_active: !!video.is_active, video_url: video.video_url || '', product_id: video.product ? video.product.id : null }
      this.selectedProduct = video.product || null
      this.productQuery = video.product ? video.product.name : ''
      this.isEditing = true
      this.showForm = true
      this.errors = {}
      this.preview = { type: video.video_type || null, embed: video.video_url || null, preview: video.video_url || null, tmp_path: null }
      this.selectedFile = null
    },
    async onVideoUrlChange() {
      if (!this.form.video_url) { this.preview = { type: null, embed: null, preview: null, tmp_path: null }; return }
      try { const res = await axios.post('/api/admin/reels/preview', { video_url: this.form.video_url }); this.preview = res.data } catch { this.preview = { type: null } }
    },
    async onFileSelected(e) {
      const f = e.target.files[0]; if (!f) return; this.selectedFile = f
      try { const fd = new FormData(); fd.append('video_file', f); const res = await axios.post('/api/admin/reels/preview', fd, { headers: { 'Content-Type': 'multipart/form-data' } }); this.preview = res.data } catch { this.preview = { type: null } }
    },
    async submitForm() {
      try {
        this.submitting = true
        if (this.selectedProduct) this.form.product_id = this.selectedProduct.id; else this.form.product_id = null
        let response
        if (this.selectedFile) {
          const fd = new FormData()
          fd.append('title', this.form.title)
          fd.append('description', this.form.description || '')
          fd.append('is_active', this.form.is_active ? 1 : 0)
          if (this.form.product_id) fd.append('product_id', this.form.product_id)
          fd.append('video_file', this.selectedFile)
          response = this.isEditing && this.currentVideo
            ? await axios.post(`/api/admin/reels/${this.currentVideo.id}?_method=PUT`, fd, { headers: { 'Content-Type': 'multipart/form-data' } })
            : await axios.post('/api/admin/reels', fd, { headers: { 'Content-Type': 'multipart/form-data' } })
        } else {
          response = this.isEditing && this.currentVideo
            ? await axios.put(`/api/admin/reels/${this.currentVideo.id}`, this.form)
            : await axios.post('/api/admin/reels', this.form)
        }
        alert(response.data.message || 'Saved')
        this.closeForm(); this.loadVideos()
      } catch (error) {
        if (error.response?.status === 422) this.errors = error.response.data.errors; else alert(error.response?.data?.error || 'An error occurred')
      } finally { this.submitting = false }
    },
    async openPreview(video) {
      // keep simple: navigate to page preview
      window.open(`/admin/reels/${video.id}/preview`, '_blank')
    },
    async deleteVideo(video) { if (!confirm('Delete this video?')) return; await axios.delete(`/api/admin/reels/${video.id}`); this.loadVideos() },
    async onProductSearch() {
      if (this.searchTimeout) clearTimeout(this.searchTimeout)
      const q = this.productQuery
      if (!q || q.length < 2) { this.productResults = []; this.productSearchLoading = false; return }
      this.productSearchLoading = true
      this.searchTimeout = setTimeout(async () => {
        try {
          const res = await axios.get('/api/admin/products', { params: { search: q, per_page: 10 }, headers: { Accept: 'application/json' } })
          this.productResults = res.data.data || res.data
        } catch { this.productResults = [] } finally { this.productSearchLoading = false }
      }, 300)
    },
    selectProduct(p) { this.selectedProduct = p; this.form.product_id = p.id; this.productQuery = p.name; this.productResults = [] },
    clearSelectedProduct() { this.selectedProduct = null; this.form.product_id = null; this.productQuery = ''; this.productResults = []; this.productSearchLoading = false },
    formatDate(date) { return new Date(date).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' }) },
    getVideoThumbnail(video) {
      const url = video.video_url || '';
      
      // YouTube thumbnail
      if (url.includes('youtube.com') || url.includes('youtu.be')) {
        const patterns = [
          /youtu\.be\/([\w-]{6,})/i,
          /v=([\w-]{6,})/i,
          /\/embed\/([\w-]{6,})/i,
          /\/shorts\/([\w-]{6,})/i
        ];
        for (const pattern of patterns) {
          const match = url.match(pattern);
          if (match) return `https://img.youtube.com/vi/${match[1]}/hqdefault.jpg`;
        }
      }
      
      // For local videos or other sources, return null to show placeholder
      return null;
    },
    handlePageChange() {},
    formatPrice(amount) { try { const { formatCurrency } = useSettings(); return formatCurrency ? formatCurrency(Number(amount) || 0) : (amount ?? '') } catch { return amount ?? '' } },
    openCreateForm() { this.currentVideo = null; this.isEditing = false; this.showForm = true; this.form = { title: '', description: '', is_active: true, video_url: '', product_id: null }; this.errors = {} },
    closeForm() { this.showForm = false; this.isEditing = false; this.currentVideo = null; this.form = { title: '', description: '', is_active: true, video_url: '', product_id: null }; this.errors = {} },
  }
}
</script>

<style scoped>
</style>
