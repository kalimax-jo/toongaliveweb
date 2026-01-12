<template>
  <component
    :is="layoutComponent"
    v-bind="layoutProps"
    @page-changed="handlePageChange"
  >
    <template #headerActions>
      <div class="flex items-center gap-2">
        <div
          v-if="activeTab === 'videos'"
          class="flex items-center bg-gray-100 rounded-md p-1"
        >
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

        <button
          v-if="activeTab === 'videos'"
          @click="openCreateForm"
          class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md"
        >
          Add Video
        </button>
        <button
          v-else
          @click="loadOffers(offers?.current_page || 1)"
          class="inline-flex items-center gap-2 rounded-md border border-gray-200 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50"
        >
          <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582M20 20v-5h-.581M5.5 9A7.5 7.5 0 0118 9m.5 6a7.5 7.5 0 01-12.5 0"/>
          </svg>
          Refresh Offers
        </button>
      </div>
    </template>

    <div class="nightlife-management">
      <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="inline-flex rounded-2xl border border-gray-200 bg-white p-1 shadow-sm">
          <button
            type="button"
            @click="setActiveTab('videos')"
            :class="[
              'flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition-all',
              activeTab === 'videos'
                ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow'
                : 'text-gray-600 hover:text-gray-900'
            ]"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5h7v7H4zM13 5h7v7h-7zM4 14h7v7H4zM13 14h7v7h-7z" />
            </svg>
            Videos
          </button>
          <button
            type="button"
            @click="setActiveTab('offers')"
            :class="[
              'flex items-center gap-2 rounded-xl px-4 py-2 text-sm font-semibold transition-all',
              activeTab === 'offers'
                ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow'
                : 'text-gray-600 hover:text-gray-900'
            ]"
          >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-3.866 0-7 1.567-7 3.5S8.134 15 12 15s7-1.567 7-3.5S15.866 8 12 8z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11.5v5A3.5 3.5 0 008.5 20H9m10-8.5v5A3.5 3.5 0 0115.5 20H15" />
            </svg>
            Reel Offers
          </button>
        </div>
        <p class="text-sm text-gray-500">Quickly flip between managing reels and the offers linked to them.</p>
      </div>
      <template v-if="activeTab === 'videos'">
      <div class="space-y-6">
        <!-- Inline Create/Edit Form -->
        <teleport to="body">
          <div v-if="showForm" class="fixed inset-0 z-[70] flex items-start justify-center p-4 sm:p-6" data-admin-shell>
            <button
              type="button"
              class="absolute inset-0 bg-black/60"
              @click="closeForm"
              aria-label="Close"
            ></button>

            <div class="relative w-full max-w-4xl" @click.stop>
              <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden max-h-[calc(100vh-2rem)]">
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
              <div class="p-6 space-y-6 overflow-y-auto max-h-[calc(100vh-2rem-72px)]">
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

            <div v-if="uploadProgress !== null" class="mt-3 space-y-1">
              <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                <div class="h-full bg-purple-500 transition-all" :style="{ width: `${uploadProgress}%` }"></div>
              </div>
              <p class="text-xs text-purple-600 flex justify-between">
                <span>Uploading video{{ uploadProgress === 100 ? ' (finalizing...)' : '' }}</span>
                <span>{{ uploadProgress }}%</span>
              </p>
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

          <!-- Vendor Selection -->
          <div class="bg-purple-50 rounded-xl p-5 border border-purple-200 mb-6">
            <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
              </svg>
              Assign Vendor
            </h4>

            <div class="relative">
              <label class="block text-sm font-medium text-gray-700 mb-2">Search Vendors</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                  </svg>
                </div>
                <input
                  v-model="vendorQuery"
                  @input="onVendorSearch"
                  type="text"
                  placeholder="Search vendors by business name, contact or email..."
                  class="block w-full pl-10 border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all py-3"
                />
                <div v-if="vendorSearchLoading" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                  <div class="animate-spin rounded-full h-5 w-5 border-2 border-purple-500 border-t-transparent"></div>
                </div>
              </div>

              <!-- Vendor Results Dropdown -->
              <div v-if="vendorResults.length" class="absolute z-30 mt-2 w-full bg-white border border-gray-200 rounded-lg shadow-lg max-h-64 overflow-auto">
                <ul class="divide-y divide-gray-100">
                  <li v-for="vendor in vendorResults" :key="vendor.id" @click="selectVendor(vendor)" class="px-4 py-3 hover:bg-purple-50 cursor-pointer transition-colors">
                    <div class="flex items-center gap-3">
                      <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center text-white font-bold">
                        {{ getVendorDisplay(vendor).charAt(0).toUpperCase() }}
                      </div>
                      <div class="flex-1 min-w-0">
                        <div class="text-sm font-semibold text-gray-900 truncate">{{ getVendorDisplay(vendor) }}</div>
                        <div class="text-xs text-gray-500 flex items-center gap-2">
                          <span>{{ vendor.email || vendor.phone || 'No contact info' }}</span>
                          <span v-if="vendor.status" class="px-2 py-0.5 rounded-full text-[10px]" :class="vendor.status === 'approved' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'">
                            {{ vendor.status }}
                          </span>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>

              <!-- Selected Vendor -->
              <div v-if="selectedVendor" class="mt-3 bg-white rounded-lg p-4 border-2 border-purple-200">
                <div class="flex items-center justify-between">
                  <div>
                    <div class="text-sm font-semibold text-gray-900">{{ getVendorDisplay(selectedVendor) }}</div>
                    <div class="text-xs text-gray-500 flex items-center gap-2 mt-1">
                      <span>{{ selectedVendor.email || 'No email on file' }}</span>
                      <span v-if="selectedVendor.phone">• {{ selectedVendor.phone }}</span>
                    </div>
                  </div>
                  <button @click.prevent="clearSelectedVendor" class="text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg p-2 transition-colors" aria-label="Remove vendor">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                  </button>
                </div>
              </div>
              <p v-else class="mt-3 text-xs text-gray-500">Select a vendor to ensure reels display the correct business attribution.</p>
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
            </div>
          </div>
        </teleport>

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
            <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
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
                  
                  <div v-if="resolveVideoVendor(video) || video.product" class="text-xs text-gray-600 mb-3 space-y-1">
                    <div v-if="resolveVideoVendor(video)" class="flex items-center gap-1">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                      </svg>
                      <span>{{ getVendorDisplay(resolveVideoVendor(video)) }}</span>
                    </div>
                    <div v-if="video.product" class="flex items-center gap-1">
                      <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/>
                      </svg>
                      <span class="truncate">{{ video.product.name }}</span>
                    </div>
                  </div>

                  <div v-if="video.offer" class="mb-3 rounded-lg border border-amber-100 bg-amber-50 p-3 text-xs">
                    <div class="flex items-center justify-between">
                      <div>
                        <div class="font-semibold text-gray-900">{{ video.offer.title }}</div>
                        <div class="text-[11px] text-gray-500 uppercase tracking-wide">
                          {{ video.offer.currency }} {{ formatCurrency(video.offer.price) }}
                        </div>
                      </div>
                      <span :class="video.offer.status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'" class="px-2 py-0.5 rounded-full text-[10px] font-semibold">
                        {{ video.offer.status }}
                      </span>
                    </div>
                    <p v-if="video.offer.subtitle" class="mt-1 text-[11px] text-gray-600 line-clamp-2">{{ video.offer.subtitle }}</p>
                    <p v-else-if="video.offer.description" class="mt-1 text-[11px] text-gray-600 line-clamp-2">{{ video.offer.description }}</p>
                  </div>
                  
                  <!-- Actions -->
                  <div class="flex flex-wrap gap-2">
                    <button @click="editVideo(video)" class="flex-1 text-center px-3 py-1.5 bg-gray-50 text-gray-600 hover:bg-gray-100 rounded text-xs font-medium transition-colors">
                      Edit
                    </button>
                  </div>
                  
                  <div class="flex gap-2 mt-2">
                    <button v-if="canModerate && video.status !== 'approved'" @click="approveVideo(video)" class="flex-1 px-3 py-1.5 bg-green-50 text-green-600 hover:bg-green-100 rounded text-xs font-medium transition-colors">
                      Approve
                    </button>
                    <button v-if="canModerate && video.status !== 'rejected'" @click="rejectVideo(video)" class="flex-1 px-3 py-1.5 bg-orange-50 text-orange-600 hover:bg-orange-100 rounded text-xs font-medium transition-colors">
                      Reject
                    </button>
                    <button @click="deleteVideo(video)" class="px-3 py-1.5 bg-red-50 text-red-600 hover:bg-red-100 rounded text-xs font-medium transition-colors">
                      Delete
                    </button>
                  </div>

                  <button
                    @click="handleManageOffer(video)"
                    :disabled="!isReelApproved(video)"
                    :class="[
                      'mt-3 w-full text-center px-3 py-1.5 rounded text-xs font-medium transition-colors',
                      isReelApproved(video)
                        ? 'bg-purple-50 text-purple-600 hover:bg-purple-100'
                        : 'bg-gray-100 text-gray-400 cursor-not-allowed'
                    ]"
                  >
                    Manage Offer
                    <span
                      v-if="!isReelApproved(video)"
                      class="block text-[10px] font-normal text-gray-500"
                    >
                      Approve reel first
                    </span>
                  </button>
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
                    <div class="text-sm text-gray-900" v-if="resolveVideoVendor(video)">{{ getVendorDisplay(resolveVideoVendor(video)) }}</div>
                      <div class="text-xs text-gray-500" v-if="video.product">{{ video.product.name }}</div>
                      <div v-if="video.offer" class="mt-2 rounded border border-amber-100 bg-amber-50 px-3 py-2 text-xs">
                        <div class="font-semibold text-gray-900 flex items-center justify-between">
                          <span>{{ video.offer.title }}</span>
                          <span class="text-[10px] uppercase text-gray-500">{{ video.offer.currency }} {{ formatCurrency(video.offer.price) }}</span>
                        </div>
                        <div class="text-[10px] text-gray-500">{{ video.offer.status }}</div>
                      </div>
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
                          <button @click="editVideo(video)" class="text-gray-600 hover:text-gray-900 text-xs">Edit</button>
                          <button @click="deleteVideo(video)" class="text-red-600 hover:text-red-900 text-xs">Delete</button>
                        </div>
                        <div class="flex gap-1" v-if="canModerate">
                          <button v-if="video.status !== 'approved'" @click="approveVideo(video)" class="text-green-600 hover:text-green-900 text-xs">Approve</button>
                          <button v-if="video.status !== 'rejected'" @click="rejectVideo(video)" class="text-orange-600 hover:text-orange-900 text-xs">Reject</button>
                        </div>
                        <button
                          @click="handleManageOffer(video)"
                          :disabled="!isReelApproved(video)"
                          :class="[
                            'mt-1 inline-flex items-center justify-center rounded px-2 py-1 text-[11px] font-medium',
                            isReelApproved(video)
                              ? 'bg-purple-50 text-purple-700 hover:bg-purple-100'
                              : 'bg-gray-100 text-gray-400 cursor-not-allowed'
                          ]"
                        >
                          Manage Offer
                        </button>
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
      </template>
      <template v-else>
      <div class="space-y-6">
        <!-- Offers Table -->
        <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:p-6">
          <div class="mb-4 flex items-center justify-between">
            <div>
              <h3 class="text-lg leading-6 font-medium text-gray-900">Reel Offers</h3>
              <p class="mt-1 text-sm text-gray-500">Overview of products/tickets attached to reels</p>
            </div>
            <button @click="loadOffers(offers?.current_page || 1)" class="inline-flex items-center rounded-md border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50">
              Refresh
            </button>
          </div>

          <div v-if="offersLoading" class="text-center py-6">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600 mx-auto"></div>
            <p class="mt-2 text-gray-500">Loading offers...</p>
          </div>

          <div v-else>
            <div v-if="offers.data && offers.data.length" class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Offer</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Reel</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Vendor</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="offer in offers.data" :key="offer.id">
                    <td class="px-4 py-3">
                      <div class="text-sm font-semibold text-gray-900">{{ offer.title }}</div>
                      <div class="text-xs text-gray-500">{{ offer.subtitle || offer.description }}</div>
                    </td>
                    <td class="px-4 py-3">
                      <div class="text-sm text-gray-900">{{ offer.reel?.title || `Reel #${offer.reel_id}` }}</div>
                      <div class="text-xs text-gray-500">ID: {{ offer.reel_id }}</div>
                    </td>
                    <td class="px-4 py-3">
                      <div class="text-sm text-gray-900">{{ getVendorDisplay(offer.vendor) }}</div>
                      <div class="text-xs text-gray-500">{{ offer.product_type }}</div>
                    </td>
                    <td class="px-4 py-3">
                      <div class="text-sm text-gray-900">{{ formatOfferPrice(offer) }}</div>
                      <div class="text-xs text-gray-500" v-if="offer.inventory !== null">Inventory: {{ offer.inventory }}</div>
                    </td>
                    <td class="px-4 py-3">
                      <span :class="offer.status === 'published' ? 'bg-green-100 text-green-800' : (offer.status === 'archived' ? 'bg-gray-100 text-gray-700' : 'bg-yellow-100 text-yellow-800')" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                        {{ offer.status }}
                      </span>
                      <div class="text-xs text-gray-500 mt-1">{{ offer.is_active ? 'Active' : 'Inactive' }}</div>
                    </td>
                    <td class="px-4 py-3 text-right">
                      <div class="flex justify-end gap-2">
                        <button @click="openOfferModalFromOffer(offer)" class="text-sm text-purple-600 hover:text-purple-800">Manage</button>
                        <button @click="deleteOfferFromList(offer)" class="text-sm text-red-600 hover:text-red-800">Delete</button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div v-else class="py-8 text-center text-gray-500">
              <p>No offers found. Attach a product to a reel to see it here.</p>
            </div>

            <div v-if="offers.last_page" class="mt-4 flex items-center justify-between">
              <div class="text-sm text-gray-600">
                Page {{ offers.current_page }} of {{ offers.last_page }}
              </div>
              <div class="space-x-2">
                <button :disabled="offers.current_page <= 1" @click="fetchOffersPage(offers.current_page - 1)" class="rounded-md bg-gray-200 px-3 py-1.5 text-sm font-medium text-gray-700 disabled:opacity-50">Prev</button>
                <button :disabled="offers.current_page >= offers.last_page" @click="fetchOffersPage(offers.current_page + 1)" class="rounded-md bg-gray-200 px-3 py-1.5 text-sm font-medium text-gray-700 disabled:opacity-50">Next</button>
              </div>
            </div>
        </div>
      </div>
      </div>
      </div>
      </template>

      <transition name="fade">
        <div v-if="offerModal.open" class="fixed inset-0 z-50 flex items-center justify-center px-4" data-admin-shell>
          <div class="absolute inset-0 bg-black/60" @click="closeOfferModal"></div>
          <div class="relative w-full max-w-3xl rounded-2xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
              <div>
                <h3 class="text-lg font-semibold text-gray-900">
                  {{ offerModal.productId ? 'Update Reel Offer' : 'Create Reel Offer' }}
                </h3>
                <p class="text-sm text-gray-500">Attach tickets or products to this reel</p>
              </div>
              <button @click="closeOfferModal" class="rounded-full p-2 text-gray-500 hover:bg-gray-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>

            <div class="max-h-[70vh] overflow-y-auto px-6 py-4">
              <div v-if="offerModal.loading" class="flex items-center justify-center py-10 text-gray-500">
                <div class="mr-2 h-5 w-5 animate-spin rounded-full border-2 border-purple-500 border-t-transparent"></div>
                Loading offer...
              </div>
              <div v-else class="space-y-5">
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                  <div>
                    <label class="text-sm font-semibold text-gray-700">Product Type</label>
                    <select v-model="offerForm.product_type" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                      <option value="product">Product</option>
                      <option value="ticket">Ticket</option>
                      <option value="experience">Experience</option>
                      <option value="service">Service</option>
                    </select>
                  </div>
                  <div>
                    <label class="text-sm font-semibold text-gray-700">CTA Label</label>
                    <input v-model="offerForm.cta_label" type="text" placeholder="e.g. Buy Ticket"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                  </div>
                </div>

                <div v-if="offerForm.product_type === 'product'">
                  <label class="text-sm font-semibold text-gray-700">Attach Existing Product (optional)</label>
                  <div class="relative mt-1">
                    <input
                      v-model="offerProductQuery"
                      @input="searchOfferProducts"
                      type="text"
                      placeholder="Search by name"
                      class="w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                    />
                    <button v-if="offerProductQuery" @click="clearOfferProduct" type="button" class="absolute inset-y-0 right-3 flex items-center text-gray-400 hover:text-gray-600">
                      ✕
                    </button>
                    <div v-if="offerProductResults.length" class="absolute z-10 mt-2 w-full rounded-xl border border-gray-200 bg-white shadow-lg">
                      <div
                        v-for="product in offerProductResults"
                        :key="product.id"
                        @click="selectOfferProduct(product)"
                        class="cursor-pointer border-b border-gray-100 px-4 py-2 text-sm hover:bg-gray-50"
                      >
                        <div class="font-medium text-gray-900">{{ product.name }}</div>
                        <div class="text-xs text-gray-500">ID: {{ product.id }} · {{ (product.currency || 'RWF').toUpperCase() }} {{ formatCurrency(product.price || 0) }}</div>
                      </div>
                      <div class="px-4 py-2 text-center text-xs text-gray-400" v-if="offerProductLoading">Searching...</div>
                    </div>
                  </div>
                  <p class="mt-1 text-xs text-gray-500" v-if="selectedOfferProduct">Linked to: {{ selectedOfferProduct.name }}</p>
                  <p class="mt-1 text-xs text-gray-400" v-else>Search within the selected vendor's catalog</p>
                </div>
                <div v-else class="rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-3 text-xs text-gray-600">
                  No catalog product needed for {{ offerForm.product_type }} offers. Use the Title/Description fields above to describe the ticket or service.
                </div>

                <div>
                  <label class="text-sm font-semibold text-gray-700">Title</label>
                  <input v-model="offerForm.title" type="text" placeholder="Offer title"
                    class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                  <p v-if="offerErrors.title" class="mt-1 text-xs text-red-500">{{ offerErrors.title[0] }}</p>
                </div>

                <div>
                  <label class="text-sm font-semibold text-gray-700">Subtitle</label>
                  <input v-model="offerForm.subtitle" type="text" placeholder="Optional subtitle"
                    class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                </div>

                <div>
                  <label class="text-sm font-semibold text-gray-700">Description</label>
                  <textarea v-model="offerForm.description" rows="3" placeholder="Describe what the buyer receives"
                    class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500"></textarea>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                  <div>
                    <label class="text-sm font-semibold text-gray-700">Price</label>
                    <input v-model="offerForm.price" type="number" min="0" step="0.01" placeholder="0.00"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                  </div>
                  <div>
                    <label class="text-sm font-semibold text-gray-700">Currency</label>
                    <input v-model="offerForm.currency" type="text" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm uppercase text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                  </div>
                  <div>
                    <label class="text-sm font-semibold text-gray-700">Status</label>
                    <select v-model="offerForm.status" :disabled="isSalesMode" class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500 disabled:opacity-60">
                      <option value="draft">Draft</option>
                      <option value="published">Published</option>
                      <option value="archived">Archived</option>
                    </select>
                  </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                  <div>
                    <label class="text-sm font-semibold text-gray-700">Inventory</label>
                    <input v-model="offerForm.inventory" type="number" min="0" placeholder="Unlimited"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                  </div>
                  <div>
                    <label class="text-sm font-semibold text-gray-700">Max per User</label>
                    <input v-model="offerForm.max_per_user" type="number" min="1" placeholder="eg. 4"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                  </div>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                  <div>
                    <label class="text-sm font-semibold text-gray-700">Sale Starts</label>
                    <input v-model="offerForm.sale_starts_at" type="datetime-local"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                  </div>
                  <div>
                    <label class="text-sm font-semibold text-gray-700">Sale Ends</label>
                    <input v-model="offerForm.sale_ends_at" type="datetime-local"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-purple-500 focus:ring-purple-500" />
                  </div>
                </div>

                <div class="flex items-center gap-2">
                  <input id="offer-active" v-model="offerForm.is_active" type="checkbox" :disabled="isSalesMode" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500 disabled:opacity-60" />
                  <label for="offer-active" class="text-sm text-gray-700">Offer is active</label>
                </div>
              </div>
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-gray-100 px-6 py-4">
              <button v-if="offerModal.productId" @click="deleteOffer" class="text-sm text-red-600 hover:text-red-800">
                Remove Offer
              </button>
              <div class="flex flex-1 justify-end gap-3">
                <button @click="closeOfferModal" class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
                  Cancel
                </button>
                <button @click="saveOffer" :disabled="offerModal.saving" class="rounded-lg bg-purple-600 px-6 py-2 text-sm font-semibold text-white hover:bg-purple-700 disabled:opacity-50">
                  {{ offerModal.saving ? 'Saving...' : 'Save Offer' }}
                </button>
              </div>
            </div>
          </div>
        </div>
      </transition>
    </div>
  </component>
</template>

<script>
  import axios from 'axios'
  import AdminLayout from './AdminLayout.vue'
  import SalesLayout from './sales/SalesLayout.vue'
  import { useSettings } from '../composables/useSettings.js'

const blankForm = () => ({
  title: '',
  description: '',
  is_active: true,
  video_url: '',
  vendor_id: null,
})

const blankOffer = () => ({
  product_type: 'product',
  title: '',
  subtitle: '',
  description: '',
  cta_label: 'Buy Now',
  price: '',
  currency: 'RWF',
  inventory: '',
  max_per_user: '',
  sale_starts_at: '',
  sale_ends_at: '',
  status: 'draft',
  is_active: true,
})

  export default {
    name: 'NightlifeManagement',
    components: { AdminLayout, SalesLayout },
    props: {
      mode: {
        type: String,
        default: 'admin',
        validator: (value) => ['admin', 'sales'].includes(value),
      },
    },
  data() {
    return {
      videos: [],
      loading: true,
      activeTab: 'videos',
      viewMode: 'grid', // 'grid' or 'list'
      showForm: false,
      isEditing: false,
      submitting: false,
      currentVideo: null,
      form: blankForm(),
      errors: {},
      vendorQuery: '',
      vendorResults: [],
      vendorSearchLoading: false,
      selectedVendor: null,
      vendorSearchTimeout: null,
      preview: { type: null, embed: null, preview: null, tmp_path: null },
      selectedFile: null,
      uploadProgress: null,
      offerModal: { open: false, loading: false, saving: false, productId: null, reel: null },
      offerForm: blankOffer(),
      offerErrors: {},
      offers: { data: [] },
      offersLoading: true,
      offerProductQuery: '',
      offerProductResults: [],
      offerProductLoading: false,
      offerProductTimeout: null,
      selectedOfferProduct: null,
      offersLoadedOnce: false,
    }
  },
    computed: {
      isSalesMode() {
        return this.mode === 'sales'
      },
      canModerate() {
        return !this.isSalesMode
      },
      layoutComponent() {
        return this.isSalesMode ? SalesLayout : AdminLayout
      },
      layoutProps() {
        if (this.isSalesMode) {
          return {
            pageTitle: 'Reels & Offers',
            pageDescription: 'Create reels and attach offers for review',
          }
        }
        return {
          pageTitle: 'Nightlife Management',
          pageDescription: 'Manage nightlife videos and assign products to videos',
          activePage: 'Nightlife Management',
        }
      },
      apiBase() {
        return this.isSalesMode ? 'sales' : 'admin'
      },
      offerApiBase() {
        return this.apiBase
      },
    },
    watch: {
    'offerForm.product_type'(newType) {
      if (newType !== 'product') {
        this.clearOfferProduct();
      }
    },
  },
  mounted() { this.loadVideos(); this.loadOffers(); },
  methods: {
    isReelApproved(video) {
      if (!video) return false;
      const status = (video.status || '').toString().trim().toLowerCase();
      return status === 'approved';
    },
    handleManageOffer(video) {
      if (!this.isReelApproved(video)) {
        alert('Approve the reel before attaching or editing offers.');
        return;
      }
      this.openOfferModal(video);
    },
    setActiveTab(tab) {
      if (this.activeTab === tab) return
      this.activeTab = tab
      if (tab === 'offers' && !this.offersLoadedOnce) {
        this.loadOffers(this.offers?.current_page || 1)
      }
    },
      async loadVideos() {
        try {
          this.loading = true
          const res = await axios.get(`/api/${this.apiBase}/reels`)
          this.videos = res.data
        } finally { this.loading = false }
      },
    async searchOfferProducts() {
      if (this.offerProductTimeout) clearTimeout(this.offerProductTimeout);
      const q = (this.offerProductQuery || '').trim();
      if (!q || q.length < 2) {
        this.offerProductResults = [];
        this.offerProductLoading = false;
        return;
      }
      this.offerProductLoading = true;
      const vendor = this.resolveVideoVendor(this.offerModal.reel);
      const vendorId = this.deriveVendorId(vendor);
      this.offerProductTimeout = setTimeout(async () => {
          try {
            const res = await axios.get(`/api/${this.apiBase}/products`, {
              params: {
                search: q,
                per_page: 10,
                vendor_id: vendorId || undefined,
              },
            headers: { Accept: 'application/json' },
          });
          this.offerProductResults = res.data?.data || res.data || [];
        } catch (e) {
          console.error('Offer product search failed', e);
          this.offerProductResults = [];
        } finally {
          this.offerProductLoading = false;
        }
      }, 300);
    },
    selectOfferProduct(product) {
      this.selectedOfferProduct = product;
      this.offerProductQuery = product.name || `Product #${product.id}`;
      this.offerProductResults = [];
      this.offerForm.product_id = product.id;
    },
    clearOfferProduct() {
      this.selectedOfferProduct = null;
      this.offerProductQuery = '';
      this.offerForm.product_id = null;
      this.offerProductResults = [];
      this.offerProductLoading = false;
      if (this.offerProductTimeout) clearTimeout(this.offerProductTimeout);
    },
      async fetchPage(page) {
        this.loading = true
        try {
          const res = await axios.get(`/api/${this.apiBase}/reels`, { params: { page } })
          this.videos = res.data
        } finally { this.loading = false }
      },
      async approveVideo(video) {
        if (!this.canModerate) return
        await axios.post(`/api/${this.apiBase}/reels/${video.id}/approve`)
        this.loadVideos()
      },
      async rejectVideo(video) {
        if (!this.canModerate) return
        const reason = prompt('Reason (optional)') || ''
        await axios.post(`/api/${this.apiBase}/reels/${video.id}/reject`, { reason })
        this.loadVideos()
      },
    editVideo(video) {
      this.currentVideo = video
      const vendorEntity = this.resolveVideoVendor(video)
      const vendorId = vendorEntity ? this.deriveVendorId(vendorEntity) : null
      this.form = { title: video.title, description: video.description || '', is_active: !!video.is_active, video_url: video.video_url || '', vendor_id: vendorId }
      if (vendorEntity) {
        this.setSelectedVendor({ ...vendorEntity, user_id: vendorId })
      } else {
        this.setSelectedVendor(null)
      }
      this.isEditing = true
      this.showForm = true
      this.errors = {}
      this.preview = { type: video.video_type || null, embed: video.video_url || null, preview: video.video_url || null, tmp_path: null }
      this.selectedFile = null
    },
    async onVideoUrlChange() {
      if (!this.form.video_url) { this.preview = { type: null, embed: null, preview: null, tmp_path: null }; return }
      try { const res = await axios.post(`/api/${this.apiBase}/reels/preview`, { video_url: this.form.video_url }); this.preview = res.data } catch { this.preview = { type: null } }
    },
    async onFileSelected(e) {
      const f = e.target.files[0]; if (!f) return; this.selectedFile = f
      try { const fd = new FormData(); fd.append('video_file', f); const res = await axios.post(`/api/${this.apiBase}/reels/preview`, fd, { headers: { 'Content-Type': 'multipart/form-data' } }); this.preview = res.data } catch { this.preview = { type: null } }
    },
    async submitForm() {
      try {
        this.submitting = true
        this.uploadProgress = null
        const vendorId = this.deriveVendorId(this.selectedVendor) ?? this.form.vendor_id ?? null
        if (!vendorId) {
          alert('Please select a vendor to attach to this reel.')
          this.submitting = false
          return
        }
        this.form.vendor_id = vendorId
        let response
        if (this.selectedFile) {
          const fd = new FormData()
          fd.append('title', this.form.title)
          fd.append('description', this.form.description || '')
          fd.append('is_active', this.form.is_active ? 1 : 0)
          fd.append('vendor_id', this.form.vendor_id)
          fd.append('video_file', this.selectedFile)
          const config = {
            headers: { 'Content-Type': 'multipart/form-data' },
            onUploadProgress: this.handleUploadProgress,
          }
          response = this.isEditing && this.currentVideo
            ? await axios.post(`/api/${this.apiBase}/reels/${this.currentVideo.id}?_method=PUT`, fd, config)
            : await axios.post(`/api/${this.apiBase}/reels`, fd, config)
        } else {
          response = this.isEditing && this.currentVideo
            ? await axios.put(`/api/${this.apiBase}/reels/${this.currentVideo.id}`, this.form)
            : await axios.post(`/api/${this.apiBase}/reels`, this.form)
        }
        alert(response.data.message || 'Saved')
        this.closeForm(); this.loadVideos()
      } catch (error) {
        if (error.response?.status === 422) this.errors = error.response.data.errors; else alert(error.response?.data?.error || 'An error occurred')
      } finally { this.submitting = false; this.uploadProgress = null }
    },
    async openPreview(video) {
      console.log('openPreview called with video:', video);
      if (!video) {
        console.error('Video object is null or undefined');
        alert('Cannot open preview: Video data is missing');
        return;
      }
      if (!video.id) {
        console.error('Video ID is missing:', video);
        alert('Cannot open preview: Video ID is missing');
        return;
      }
      const base = this.isSalesMode ? '/sales/reels' : '/admin/reels'
      const url = `${base}/${video.id}/preview`;
      console.log('Opening preview URL:', url);
      window.open(url, '_blank')
    },
    async deleteVideo(video) { const ok = await window.AppConfirm?.('Delete this video?'); if (!ok) return; await axios.delete(`/api/${this.apiBase}/reels/${video.id}`); this.loadVideos() },
    resolveVideoVendor(video) {
      if (!video) return null
      return video.vendor_profile || video.vendorProfile || video.vendor || (video.product && video.product.vendor) || null
    },
    deriveVendorId(vendor) {
      if (!vendor) return null
      if (typeof vendor === 'number') return vendor
      if (vendor.user_id) return vendor.user_id
      if (vendor.user && vendor.user.id) return vendor.user.id
      return vendor.id ?? null
    },
    getVendorDisplay(vendor) {
      if (!vendor) return ''
      return vendor.business_name || vendor.name || vendor.contact_name || vendor.email || `Vendor #${vendor.id}`
    },
    setSelectedVendor(vendor) {
      if (vendor) {
        const id = this.deriveVendorId(vendor)
        this.selectedVendor = { ...vendor, user_id: id }
        this.form.vendor_id = id
        this.vendorQuery = this.getVendorDisplay(vendor)
        this.vendorResults = []
      } else {
        this.selectedVendor = null
        this.form.vendor_id = null
        this.vendorQuery = ''
        this.vendorResults = []
      }
    },
    async onVendorSearch() {
      if (this.vendorSearchTimeout) clearTimeout(this.vendorSearchTimeout)
      const q = (this.vendorQuery || '').trim()
      if (!q || q.length < 2) { this.vendorResults = []; this.vendorSearchLoading = false; return }
      this.vendorSearchLoading = true
      this.vendorSearchTimeout = setTimeout(async () => {
        try {
        const res = await axios.get(`/api/${this.apiBase}/vendors-simple`, { params: { search: q, limit: 10 }, headers: { Accept: 'application/json' } })
          this.vendorResults = Array.isArray(res.data?.vendors) ? res.data.vendors : []
        } catch (e) {
          console.error('Vendor search failed', e)
          this.vendorResults = []
        } finally {
          this.vendorSearchLoading = false
        }
      }, 300)
    },
    selectVendor(vendor) { this.setSelectedVendor(vendor) },
    clearSelectedVendor() { this.setSelectedVendor(null); this.vendorSearchLoading = false },
      async loadOffers(page = 1) {
        this.offersLoading = true
        try {
          const res = await axios.get(`/api/${this.offerApiBase}/reel-products`, { params: { page } })
          this.offers = res.data
          this.offersLoadedOnce = true
        } catch (e) {
          console.error('Failed to load offers', e)
          this.offers = { data: [] }
        } finally {
          this.offersLoading = false
        }
      },
    async fetchOffersPage(page) {
      if (page < 1) return
      await this.loadOffers(page)
    },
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
    formatCurrency(amount) {
      const value = Number(amount);
      if (Number.isNaN(value)) return amount ?? '';
      return value.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    },
    formatOfferPrice(offer) {
      if (!offer) return '';
      const price = this.formatCurrency(offer.price ?? 0);
      return `${(offer.currency || 'RWF').toUpperCase()} ${price}`;
    },
    openOfferModal(video) {
      this.offerModal = { open: true, loading: true, saving: false, productId: null, reel: video };
      this.offerErrors = {};
      this.offerForm = blankOffer();
      axios
        .get(`/api/${this.offerApiBase}/reel-products/by-reel/${video.id}`)
        .then((res) => {
          const data = res.data?.data;
          if (data) {
            this.offerModal.productId = data.id;
            this.offerForm = this.hydrateOfferForm(data);
            this.selectedOfferProduct = data.product || null;
            this.offerProductQuery = data.product ? data.product.name : '';
            if (this.offerModal.reel) {
              this.offerModal.reel.offer = data;
            }
          } else {
            this.selectedOfferProduct = null;
            this.offerProductQuery = '';
          }
        })
        .catch(() => {
          this.selectedOfferProduct = null;
          this.offerProductQuery = '';
        })
        .finally(() => {
          this.offerModal.loading = false;
        });
    },
    openOfferModalFromOffer(offer) {
      const reel = offer.reel || this.findVideoById(offer.reel_id) || { id: offer.reel_id, offer };
      if (reel) {
        reel.offer = offer;
        this.openOfferModal(reel);
        this.offerModal.productId = offer.id;
        this.offerModal.loading = false;
        this.offerForm = this.hydrateOfferForm(offer);
      }
    },
    closeOfferModal() {
      this.offerModal.open = false;
      this.offerModal.loading = false;
      this.offerModal.saving = false;
      this.offerModal.productId = null;
      this.offerModal.reel = null;
      this.offerErrors = {};
      this.offerForm = blankOffer();
    },
    hydrateOfferForm(product) {
      return {
        product_type: product.product_type || 'product',
        title: product.title || '',
        subtitle: product.subtitle || '',
        description: product.description || '',
        cta_label: product.cta_label || 'Buy Now',
        price: product.price ?? '',
        currency: product.currency || 'RWF',
        inventory: product.inventory ?? '',
        max_per_user: product.max_per_user ?? '',
        sale_starts_at: product.sale_starts_at ? product.sale_starts_at.substring(0, 16) : '',
        sale_ends_at: product.sale_ends_at ? product.sale_ends_at.substring(0, 16) : '',
        status: product.status || 'draft',
        is_active: product.is_active ?? true,
        product_id: product.product_id ?? null,
      };
    },
    mapOfferPayload() {
      const payload = {
        ...this.offerForm,
        reel_id: this.offerModal.reel?.id,
        price: Number(this.offerForm.price) || 0,
        currency: (this.offerForm.currency || 'RWF').toUpperCase(),
        inventory: this.offerForm.inventory === '' ? null : Number(this.offerForm.inventory),
        max_per_user: this.offerForm.max_per_user === '' ? null : Number(this.offerForm.max_per_user),
        sale_starts_at: this.offerForm.sale_starts_at || null,
        sale_ends_at: this.offerForm.sale_ends_at || null,
      };
      const vendorEntity = this.resolveVideoVendor(this.offerModal.reel);
      const vendorId = this.deriveVendorId(vendorEntity);
      if (vendorId) {
        payload.vendor_id = vendorId;
      }
      payload.product_id = this.selectedOfferProduct ? this.selectedOfferProduct.id : (this.offerForm.product_id || null);
      if (this.isSalesMode) {
        payload.status = 'draft';
        payload.is_active = false;
      }
      return payload;
    },
    async saveOffer() {
      if (!this.offerModal.reel) return;
      this.offerModal.saving = true;
      this.offerErrors = {};
      try {
        const payload = this.mapOfferPayload();
        let response;
        if (this.offerModal.productId) {
          response = await axios.put(`/api/${this.offerApiBase}/reel-products/${this.offerModal.productId}`, payload);
        } else {
          response = await axios.post(`/api/${this.offerApiBase}/reel-products`, payload);
        }
        const data = response.data?.data;
        if (data) {
          this.offerModal.productId = data.id;
          this.offerModal.reel.offer = data;
        }
        alert('Offer saved');
        this.closeOfferModal();
        this.loadOffers(this.offers?.current_page || 1);
      } catch (error) {
        if (error.response?.status === 422) {
          this.offerErrors = error.response.data.errors || {};
        } else {
          alert(error.response?.data?.message || 'Failed to save offer');
        }
      } finally {
        this.offerModal.saving = false;
      }
    },
    async deleteOffer() {
      if (!this.offerModal.productId) return;
      const ok = await window.AppConfirm?.('Remove this offer from the reel?')
      if (!ok) return;
      try {
        await axios.delete(`/api/${this.offerApiBase}/reel-products/${this.offerModal.productId}`);
        if (this.offerModal.reel) {
          this.offerModal.reel.offer = null;
        }
        this.closeOfferModal();
        this.loadOffers(this.offers?.current_page || 1);
      } catch (error) {
        alert(error.response?.data?.message || 'Failed to delete offer');
      }
    },
    async deleteOfferFromList(offer) {
      if (!offer?.id) return;
      const ok = await window.AppConfirm?.('Delete this offer?')
      if (!ok) return;
      try {
        await axios.delete(`/api/${this.offerApiBase}/reel-products/${offer.id}`);
        const reel = this.findVideoById(offer.reel_id);
        if (reel) {
          reel.offer = null;
        }
        await this.loadOffers(this.offers?.current_page || 1);
      } catch (error) {
        alert(error.response?.data?.message || 'Failed to delete offer');
      }
    },
    handlePageChange() {},
    findVideoById(id) {
      const list = this.videos?.data || this.videos || []
      return list.find((video) => Number(video.id) === Number(id))
    },
    formatPrice(amount) { try { const { formatCurrency } = useSettings(); return formatCurrency ? formatCurrency(Number(amount) || 0) : (amount ?? '') } catch { return amount ?? '' } },
    openCreateForm() {
      this.currentVideo = null
      this.isEditing = false
      this.showForm = true
      this.form = blankForm()
      this.errors = {}
      this.preview = { type: null, embed: null, preview: null, tmp_path: null }
      this.selectedFile = null
      this.uploadProgress = null
      this.clearSelectedVendor()
    },
    closeForm() {
      this.showForm = false
      this.isEditing = false
      this.currentVideo = null
      this.form = blankForm()
      this.errors = {}
      this.preview = { type: null, embed: null, preview: null, tmp_path: null }
      this.selectedFile = null
      this.uploadProgress = null
      this.clearSelectedVendor()
    },
    handleUploadProgress(event) {
      if (!event.lengthComputable) {
        this.uploadProgress = null
        return
      }
      const percent = Math.min(100, Math.round((event.loaded / event.total) * 100))
      this.uploadProgress = percent
    },
  }
}
</script>

<style scoped>
</style>
