<template>
  <component :is="layoutComponent" v-bind="layoutProps">
    <div class="p-6">
      <!-- Header -->
      <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Reel Preview</h1>
        <p class="text-gray-600 mt-1">{{ reel.title }}</p>
      </div>

      <div class="flex flex-col lg:flex-row gap-6">
        <!-- Mobile-Style Video Player -->
        <div class="lg:w-1/2">
          <div class="bg-black rounded-2xl shadow-2xl overflow-hidden mx-auto" style="max-width: 400px;">
            <!-- Mobile Frame -->
            <div class="relative" style="aspect-ratio: 9/16;">
              <!-- Local Video -->
              <div v-if="videoType === 'local' && reel.video_url" class="w-full h-full relative">
                <video 
                  ref="videoPlayer"
                  class="w-full h-full object-cover" 
                  autoplay 
                  loop 
                  :muted="isMuted"
                  playsinline
                  @click="togglePlay"
                >
                  <source :src="reel.video_url" type="video/mp4">
                  Your browser does not support the video tag.
                </video>
                
                <!-- Custom Play/Pause Overlay -->
                <div 
                  class="absolute inset-0 flex items-center justify-center cursor-pointer"
                  @click="togglePlay"
                >
                  <transition name="fade">
                    <div v-if="showPlayIcon" class="bg-black/50 rounded-full p-4">
                      <svg v-if="!isPlaying" class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"/>
                      </svg>
                      <svg v-else class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                      </svg>
                    </div>
                  </transition>
                </div>
              </div>
              
              <!-- Embedded Video (YouTube, TikTok, etc.) - No controls, autoplay, loop -->
              <div v-else-if="embedUrl" class="w-full h-full relative">
                <iframe 
                  ref="iframePlayer"
                  :src="embedUrlWithParams" 
                  class="w-full h-full"
                  frameborder="0" 
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                  allowfullscreen
                ></iframe>
                
                <!-- Play/Pause overlay for iframe -->
                <div 
                  class="absolute inset-0 cursor-pointer"
                  @click="toggleIframePlay"
                >
                  <transition name="fade">
                    <div v-if="showPlayIcon" class="absolute inset-0 flex items-center justify-center pointer-events-none">
                      <div class="bg-black/50 rounded-full p-4">
                        <svg v-if="!isPlaying" class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M8 5v14l11-7z"/>
                        </svg>
                        <svg v-else class="w-12 h-12 text-white" fill="currentColor" viewBox="0 0 24 24">
                          <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z"/>
                        </svg>
                      </div>
                    </div>
                  </transition>
                </div>
              </div>
              
              <!-- Fallback -->
              <div v-else class="w-full h-full bg-gray-900 flex items-center justify-center">
                <div class="text-center p-6">
                  <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                  </svg>
                  <p class="text-gray-300 mb-2 text-sm">Preview not available</p>
                  <a :href="reel.video_url" target="_blank" class="text-blue-400 hover:text-blue-300 underline text-sm">
                    Open video link
                  </a>
                </div>
              </div>

              <!-- Reel Overlay Info (Mobile-like UI) -->
              <div class="absolute bottom-0 left-0 right-0 p-4 pb-6 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                <div class="text-white">
                  <div class="flex items-center mb-2">
                    <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-xs font-bold">
                      {{ reel.title?.charAt(0).toUpperCase() }}
                    </div>
                    <span class="ml-2 font-semibold text-sm">{{ reel.title }}</span>
                  </div>
                  <p v-if="reel.product" class="text-sm text-gray-200 mb-1">
                    {{ reel.product.name }}
                  </p>
                  <p v-if="reel.product" class="text-xs text-gray-300">
                    {{ formatPrice(reel.product.price, reel.product.currency) }}
                  </p>
                </div>
              </div>

              <!-- Right Side Action Buttons (Like TikTok/Reels) -->
              <div class="absolute right-3 bottom-20 flex flex-col gap-4">
                <!-- Like Button -->
                <div class="flex flex-col items-center">
                  <button class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                    </svg>
                  </button>
                  <span v-if="likeCount !== null" class="text-white text-xs mt-1 font-semibold">{{ likeCount }}</span>
                </div>

                <!-- Comment Button -->
                <div class="flex flex-col items-center">
                  <button class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z"/>
                    </svg>
                  </button>
                  <span v-if="commentCount !== null" class="text-white text-xs mt-1 font-semibold">{{ commentCount }}</span>
                </div>

                <!-- Share Button -->
                <div class="flex flex-col items-center">
                  <button class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                    </svg>
                  </button>
                  <span class="text-white text-xs mt-1 font-semibold">Share</span>
                </div>

                <!-- Save Button -->
                <div class="flex flex-col items-center">
                  <button class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                  </button>
                  <span class="text-white text-xs mt-1 font-semibold">Save</span>
                </div>

                <!-- Sound Control Button -->
                <div class="flex flex-col items-center">
                  <button @click="toggleMute" class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
                    <svg v-if="!isMuted" class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
                    </svg>
                    <svg v-else class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                      <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>
                    </svg>
                  </button>
                  <span class="text-white text-xs mt-1 font-semibold">{{ isMuted ? 'Muted' : 'Sound' }}</span>
                </div>

                <!-- Product/Buy Button (if product exists) -->
                <div v-if="reel.product" class="flex flex-col items-center mt-2">
                  <button class="w-12 h-12 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center hover:from-yellow-500 hover:to-orange-600 transition-all transform hover:scale-110 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                  </button>
                  <span class="text-white text-xs mt-1 font-bold">Buy</span>
                </div>
              </div>

              <!-- Status Badge -->
              <div class="absolute top-4 right-4">
                <span :class="statusClass" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                  {{ reel.status }}
                </span>
              </div>
            </div>
          </div>

          <!-- Mobile Frame Caption -->
          <p class="text-center text-gray-500 text-sm mt-4">Mobile Reel View (9:16)</p>
        </div>

        <!-- Reel Details -->
        <div class="lg:w-1/2">
          <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Reel Details</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <p class="text-gray-900">{{ reel.title }}</p>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <span :class="statusClass" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium">
              {{ reel.status }}
            </span>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Video Type</label>
            <p class="text-gray-900 capitalize">{{ videoType }}</p>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Product</label>
            <p v-if="reel.product" class="text-gray-900">
              <a :href="`/product/${reel.product.id}`" class="text-blue-600 hover:text-blue-700 underline">
                {{ reel.product.name }}
              </a>
            </p>
            <p v-else class="text-gray-500">No product linked</p>
          </div>
          
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Video URL</label>
            <a :href="reel.video_url" target="_blank" class="text-blue-600 hover:text-blue-700 underline break-all text-sm">
              {{ reel.video_url }}
            </a>
          </div>
        </div>

        <!-- Actions -->
        <div class="mt-6 pt-6 border-t flex gap-3">
          <a :href="backUrl" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors text-center">
            ← Back to Reels
          </a>
          <a
            v-if="canEdit"
            :href="`/admin/reels/${reel.id}/edit`"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors"
          >
            Edit Reel
          </a>
        </div>
          </div>
        </div>
      </div>
    </div>
  </component>
</template>

<script setup>
import { ref, computed } from 'vue';
import AdminLayout from './AdminLayout.vue';
import SalesLayout from './sales/SalesLayout.vue';

const props = defineProps({
  mode: {
    type: String,
    default: 'admin',
    validator: (value) => ['admin', 'sales'].includes(value),
  },
});

const reel = ref(window.reelData || {});
const videoPlayer = ref(null);
const iframePlayer = ref(null);
const isPlaying = ref(true);
const isMuted = ref(false); // Start unmuted by default
const showPlayIcon = ref(false);
let hideIconTimeout = null;

const videoType = computed(() => {
  const type = (reel.value.video_type || '').toLowerCase();
  const url = reel.value.video_url || '';
  
  // If type is set and valid, use it
  if (['youtube', 'tiktok', 'instagram', 'gdrive', 'google_drive', 'local'].includes(type)) {
    return type;
  }
  
  // Try to infer from URL
  if (url.includes('youtube.com') || url.includes('youtu.be')) return 'youtube';
  if (url.includes('tiktok.com')) return 'tiktok';
  if (url.includes('instagram.com')) return 'instagram';
  if (url.includes('drive.google.com')) return 'gdrive';
  
  return 'link';
});

const embedUrl = computed(() => {
  const url = reel.value.video_url || '';
  const type = videoType.value;
  
  // Extract YouTube ID (including Shorts)
  const extractYouTubeId = (u) => {
    const patterns = [
      /youtu\.be\/([\w-]{6,})/i,
      /v=([\w-]{6,})/i,
      /\/embed\/([\w-]{6,})/i,
      /\/shorts\/([\w-]{6,})/i
    ];
    for (const pattern of patterns) {
      const match = u.match(pattern);
      if (match) return match[1];
    }
    return null;
  };
  
  // Extract TikTok ID
  const extractTikTokId = (u) => {
    const match = u.match(/\/video\/(\d+)/);
    return match ? match[1] : null;
  };
  
  // Extract Instagram Reel ID
  const extractInstagramId = (u) => {
    // Match patterns like:
    // https://www.instagram.com/reel/ABC123/
    // https://www.instagram.com/p/ABC123/
    // https://instagram.com/reels/ABC123/
    const patterns = [
      /instagram\.com\/reel\/([A-Za-z0-9_-]+)/,
      /instagram\.com\/p\/([A-Za-z0-9_-]+)/,
      /instagram\.com\/reels\/([A-Za-z0-9_-]+)/
    ];
    for (const pattern of patterns) {
      const match = u.match(pattern);
      if (match) return match[1];
    }
    return null;
  };
  
  // Extract Google Drive ID
  const extractGDriveId = (u) => {
    const match = u.match(/\/file\/d\/([\w-]+)/);
    return match ? match[1] : null;
  };
  
  // Generate embed URL based on type
  if (type === 'youtube') {
    const id = extractYouTubeId(url);
    return id ? `https://www.youtube.com/embed/${id}` : null;
  } else if (type === 'tiktok') {
    const id = extractTikTokId(url);
    return id ? `https://www.tiktok.com/embed/v2/video/${id}` : null;
  } else if (type === 'instagram') {
    const id = extractInstagramId(url);
    return id ? `https://www.instagram.com/p/${id}/embed` : null;
  } else if (type === 'gdrive' || type === 'google_drive') {
    const id = extractGDriveId(url);
    return id ? `https://drive.google.com/file/d/${id}/preview` : null;
  }
  
  return null;
});

const embedUrlWithParams = computed(() => {
  if (!embedUrl.value) return null;
  
  const url = new URL(embedUrl.value);
  
  // For YouTube: Remove controls and enable API
  if (url.hostname.includes('youtube.com')) {
    url.searchParams.set('controls', '0'); // Hide controls
    url.searchParams.set('modestbranding', '1'); // Minimal YouTube branding
    url.searchParams.set('rel', '0'); // Don't show related videos
    url.searchParams.set('autoplay', '1'); // Autoplay
    url.searchParams.set('loop', '1'); // Loop video
    url.searchParams.set('mute', isMuted.value ? '1' : '0'); // Mute based on state
    url.searchParams.set('playsinline', '1'); // Play inline on mobile
    url.searchParams.set('enablejsapi', '1'); // Enable JavaScript API
    url.searchParams.set('disablekb', '1'); // Disable keyboard controls
    url.searchParams.set('fs', '0'); // Disable fullscreen button
    url.searchParams.set('iv_load_policy', '3'); // Hide annotations
    
    // For looping, we need the playlist parameter with the video ID
    const videoId = embedUrl.value.split('/embed/')[1]?.split('?')[0];
    if (videoId) {
      url.searchParams.set('playlist', videoId); // Required for loop to work
    }
  }
  
  // For TikTok: Add autoplay
  if (url.hostname.includes('tiktok.com')) {
    url.searchParams.set('autoplay', '1');
  }
  
  // For Instagram: Add autoplay and hide captions
  if (url.hostname.includes('instagram.com')) {
    url.searchParams.set('autoplay', '1');
    url.searchParams.set('hidecaption', '1');
  }
  
  return url.toString();
});

const likeCount = computed(() => {
  const raw = reel.value?.likes_count ?? reel.value?.like_count ?? null;
  if (raw === null || raw === undefined) return null;
  const n = Number(raw);
  if (!Number.isFinite(n)) return null;
  return n.toLocaleString();
});

const commentCount = computed(() => {
  const raw = reel.value?.comments_count ?? reel.value?.comment_count ?? null;
  if (raw === null || raw === undefined) return null;
  const n = Number(raw);
  if (!Number.isFinite(n)) return null;
  return n.toLocaleString();
});

const isSalesMode = computed(() => props.mode === 'sales');
const layoutComponent = computed(() => (isSalesMode.value ? SalesLayout : AdminLayout));
const layoutProps = computed(() => {
  if (isSalesMode.value) {
    return {
      pageTitle: 'Reel Preview',
      pageDescription: reel.value.title || '',
    };
  }
  return {};
});

const statusClass = computed(() => {
  const status = reel.value.status?.toLowerCase() || 'pending';
  return {
    'bg-green-100 text-green-800': status === 'approved',
    'bg-yellow-100 text-yellow-800': status === 'pending',
    'bg-red-100 text-red-800': status === 'rejected',
    'bg-gray-100 text-gray-800': !['approved', 'pending', 'rejected'].includes(status)
  };
});

const backUrl = computed(() => (isSalesMode.value ? '/sales/reels' : '/admin/nightlife'));
const canEdit = computed(() => !isSalesMode.value);

const togglePlay = () => {
  if (videoPlayer.value) {
    if (isPlaying.value) {
      videoPlayer.value.pause();
      isPlaying.value = false;
    } else {
      videoPlayer.value.play();
      isPlaying.value = true;
    }
    
    // Show icon briefly
    showPlayIcon.value = true;
    clearTimeout(hideIconTimeout);
    hideIconTimeout = setTimeout(() => {
      showPlayIcon.value = false;
    }, 800);
  }
};

const toggleIframePlay = () => {
  // For YouTube iframe API
  if (iframePlayer.value && videoType.value === 'youtube') {
    const message = isPlaying.value ? '{"event":"command","func":"pauseVideo","args":""}' : '{"event":"command","func":"playVideo","args":""}';
    iframePlayer.value.contentWindow.postMessage(message, '*');
    isPlaying.value = !isPlaying.value;
    
    // Show icon briefly
    showPlayIcon.value = true;
    clearTimeout(hideIconTimeout);
    hideIconTimeout = setTimeout(() => {
      showPlayIcon.value = false;
    }, 800);
  }
};

const toggleMute = () => {
  isMuted.value = !isMuted.value;
  
  // For local video
  if (videoPlayer.value && videoType.value === 'local') {
    videoPlayer.value.muted = isMuted.value;
  }
  
  // For YouTube iframe, we need to reload with new mute parameter
  // Note: YouTube iframe doesn't support runtime mute toggle easily
  // The computed embedUrlWithParams will update automatically
};

const formatPrice = (price, currency = null) => {
  if (!price) return 'N/A';
  
  // If currency is provided from the API, use it
  if (currency && currency.symbol) {
    return `${currency.symbol} ${Number(price).toLocaleString('en-US', { 
      minimumFractionDigits: 0, 
      maximumFractionDigits: 0 
    })}`;
  }
  
  // Default to RWF if no currency provided
  return `RWF ${Number(price).toLocaleString('en-US', { 
    minimumFractionDigits: 0, 
    maximumFractionDigits: 0 
  })}`;
};
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}
</style>
