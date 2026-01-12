<template>
  <div class="relative w-full h-full bg-black">
    <!-- Video Player -->
    <div class="absolute inset-0">
      <!-- Local Video -->
      <video
        v-if="videoType === 'local'"
        ref="videoPlayer"
        class="w-full h-full object-cover"
        :src="reel.video_url"
        :muted="isMuted"
        loop
        playsinline
        @click="togglePlay"
      ></video>

      <!-- Embedded Video (YouTube, TikTok, Instagram) -->
      <iframe
        v-else-if="embedUrl"
        ref="iframePlayer"
        :src="embedUrlWithParams"
        class="w-full h-full"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen
      ></iframe>
    </div>

    <!-- Play/Pause Overlay -->
    <div
      v-if="videoType === 'local'"
      class="absolute inset-0 flex items-center justify-center pointer-events-none"
    >
      <transition name="fade">
        <div v-if="showPlayIcon" class="bg-black/50 rounded-full p-6">
          <svg v-if="!isPlaying" class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M8 5v14l11-7z" />
          </svg>
          <svg v-else class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M6 4h4v16H6V4zm8 0h4v16h-4V4z" />
          </svg>
        </div>
      </transition>
    </div>

    <!-- Bottom Info Overlay -->
    <div class="absolute bottom-0 left-0 right-0 p-4 pb-20 bg-gradient-to-t from-black/90 via-black/50 to-transparent">
      <div class="text-white">
        <!-- User Info -->
        <div class="flex items-center mb-3">
          <div class="w-10 h-10 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold">
            {{ reel.title?.charAt(0).toUpperCase() }}
          </div>
          <span class="ml-3 font-semibold">{{ reel.title }}</span>
        </div>

        <!-- Product Info (if linked) -->
        <div v-if="reel.product" class="mb-2">
          <p class="text-sm font-medium">{{ reel.product.name }}</p>
          <p class="text-lg font-bold">{{ formatPrice(reel.product.price, reel.product.currency) }}</p>
        </div>

        <!-- Description/Caption -->
        <p v-if="reel.description" class="text-sm text-gray-200 line-clamp-2">
          {{ reel.description }}
        </p>
        <div v-if="reel.offer" class="mt-4">
          <button
            @click="handleOfferCTA"
            class="w-full rounded-full border border-white/30 px-4 py-2 text-sm font-semibold uppercase tracking-wide hover:bg-white/10 transition"
          >
            {{ offerCtaLabel }}
          </button>
        </div>
      </div>
    </div>

    <!-- Right Side Actions (Like TikTok) -->
    <div class="absolute right-3 bottom-24 flex flex-col gap-6">
      <!-- Like Button -->
      <button @click="toggleLike" class="flex flex-col items-center group">
        <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
          <svg
            :class="{ 'text-red-500 fill-current': isLiked, 'text-white': !isLiked }"
            class="w-7 h-7 transition-colors"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"
            />
          </svg>
        </div>
        <span class="text-white text-xs mt-1 font-bold">{{ formatCount(likesCount) }}</span>
      </button>

      <!-- Comment Button -->
      <button @click="openComments" class="flex flex-col items-center group">
        <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
          <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H6l-2 2V4h16v12z" />
          </svg>
        </div>
        <span class="text-white text-xs mt-1 font-bold">{{ formatCount(commentsCount) }}</span>
      </button>

      <!-- Share Button -->
      <button @click="shareReel" class="flex flex-col items-center group">
        <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
          </svg>
        </div>
        <span class="text-white text-xs mt-1 font-bold">Share</span>
      </button>

      <!-- Save Button -->
      <button @click="toggleSave" class="flex flex-col items-center group">
        <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
          <svg
            :class="{ 'fill-current': isSaved }"
            class="w-7 h-7 text-white transition-all"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
          </svg>
        </div>
        <span class="text-white text-xs mt-1 font-bold">Save</span>
      </button>

      <!-- Sound Control Button -->
      <button @click="toggleMute" class="flex flex-col items-center group">
        <div class="w-14 h-14 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center hover:bg-white/30 transition-all transform hover:scale-110">
          <svg v-if="!isMuted" class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"/>
          </svg>
          <svg v-else class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
            <path d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"/>
          </svg>
        </div>
        <span class="text-white text-xs mt-1 font-bold">{{ isMuted ? 'Muted' : 'Sound' }}</span>
      </button>

      <!-- Buy Button (if product exists) -->
      <button v-if="reel.product" @click="buyProduct" class="flex flex-col items-center group mt-2">
        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center hover:from-yellow-500 hover:to-orange-600 transition-all transform hover:scale-110 shadow-lg">
          <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
        </div>
        <span class="text-white text-xs mt-1 font-bold">Buy</span>
      </button>
    </div>

    <!-- Comments Modal -->
    <transition name="slide-up">
      <div v-if="showCommentsModal" class="absolute inset-0 z-50">
        <!-- Semi-transparent backdrop -->
        <div class="absolute inset-0 bg-black/70" @click="closeComments"></div>
        
        <!-- Comments panel -->
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-2xl max-h-[70vh] flex flex-col">
          <!-- Header -->
          <div class="flex items-center justify-between p-4 border-b">
            <h3 class="text-lg font-semibold">Comments</h3>
            <button @click="closeComments" class="p-2 hover:bg-gray-100 rounded-full">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
          
          <!-- Comments List -->
          <div class="flex-1 overflow-y-auto p-4 space-y-4">
            <div v-if="loadingComments" class="text-center py-8">
              <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600 mx-auto"></div>
              <p class="mt-2 text-gray-500">Loading comments...</p>
            </div>
            
            <div v-else-if="comments.length === 0" class="text-center py-8 text-gray-500">
              <svg class="w-16 h-16 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
              </svg>
              <p class="font-medium">No comments yet</p>
              <p class="text-sm">Be the first to comment! here</p>
            </div>
            
            <div v-else v-for="comment in comments" :key="comment.id" class="flex gap-3">
              <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white text-sm font-bold flex-shrink-0">
                {{ (comment.user?.name || 'A').charAt(0).toUpperCase() }}
              </div>
              <div class="flex-1">
                <div class="bg-gray-100 rounded-lg p-3">
                  <p class="font-semibold text-sm">{{ comment.user?.name || 'Anonymous' }}</p>
                  <p class="text-gray-800 text-sm mt-1">{{ comment.comment }}</p>
                </div>
                <p class="text-xs text-gray-500 mt-1">{{ formatTimeAgo(comment.created_at) }}</p>
              </div>
            </div>
          </div>
          
          <!-- Comment Input -->
          <div class="p-4 border-t bg-gray-50">
            <div class="flex gap-2">
              <input
                v-model="newComment"
                @keyup.enter="postComment"
                type="text"
                placeholder="Add a comment..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-purple-500"
              />
              <button
                @click="postComment"
                :disabled="!newComment.trim() || postingComment"
                class="px-6 py-2 bg-purple-600 text-white rounded-full font-semibold disabled:opacity-50 disabled:cursor-not-allowed hover:bg-purple-700 transition-colors"
              >
                {{ postingComment ? 'Posting...' : 'Post' }}
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import axios from 'axios';

const props = defineProps({
  reel: {
    type: Object,
    required: true
  },
  isActive: {
    type: Boolean,
    default: false
  }
});

const emit = defineEmits(['next', 'previous']);

const videoPlayer = ref(null);
const iframePlayer = ref(null);
const isPlaying = ref(false);
const showPlayIcon = ref(false);
const isMuted = ref(true); // Start muted for autoplay to work, then unmute
const isLiked = ref(false);
const isSaved = ref(false);
const likesCount = ref(props.reel.likes_count || 0);
const commentsCount = ref(props.reel.comments_count || 0);
const viewCounted = ref(false); // Track if view has been counted
const showCommentsModal = ref(false);
const comments = ref([]);
const newComment = ref('');
const loadingComments = ref(false);
const postingComment = ref(false);

let hideIconTimeout = null;
let viewCountTimeout = null;

// Video type detection
const videoType = computed(() => {
  const url = props.reel.video_url || '';
  const type = (props.reel.video_type || '').toLowerCase();

  if (['youtube', 'tiktok', 'instagram', 'gdrive'].includes(type)) return type;
  if (url.includes('youtube.com') || url.includes('youtu.be')) return 'youtube';
  if (url.includes('tiktok.com')) return 'tiktok';
  if (url.includes('instagram.com')) return 'instagram';
  if (url.includes('drive.google.com')) return 'gdrive';
  
  return 'local';
});

// Extract video ID and generate embed URL
const embedUrl = computed(() => {
  const url = props.reel.video_url || '';
  const type = videoType.value;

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

  const extractTikTokId = (u) => {
    const match = u.match(/\/video\/(\d+)/);
    return match ? match[1] : null;
  };

  const extractInstagramId = (u) => {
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

  if (type === 'youtube') {
    const id = extractYouTubeId(url);
    return id ? `https://www.youtube.com/embed/${id}` : null;
  } else if (type === 'tiktok') {
    const id = extractTikTokId(url);
    return id ? `https://www.tiktok.com/embed/v2/video/${id}` : null;
  } else if (type === 'instagram') {
    const id = extractInstagramId(url);
    return id ? `https://www.instagram.com/p/${id}/embed` : null;
  }

  return null;
});

const embedUrlWithParams = computed(() => {
  if (!embedUrl.value) return null;
  const url = new URL(embedUrl.value);

  if (url.hostname.includes('youtube.com')) {
    url.searchParams.set('autoplay', '1');
    url.searchParams.set('mute', isMuted.value ? '1' : '0');
    url.searchParams.set('controls', '0');
    url.searchParams.set('modestbranding', '1');
    url.searchParams.set('rel', '0');
    url.searchParams.set('loop', '1');
    url.searchParams.set('playsinline', '1');
    url.searchParams.set('enablejsapi', '1');
    url.searchParams.set('showinfo', '0');
    url.searchParams.set('fs', '0');
    url.searchParams.set('iv_load_policy', '3');
    url.searchParams.set('cc_load_policy', '0');
    url.searchParams.set('disablekb', '1');
    url.searchParams.set('widget_referrer', window.location.href);
    const videoId = embedUrl.value.split('/embed/')[1]?.split('?')[0];
    if (videoId) url.searchParams.set('playlist', videoId);
  }

  return url.toString();
});

// Watch for active state changes to play/pause video and count views
watch(() => props.isActive, (active) => {
  if (active) {
    playVideo();
    startViewCountTimer();
  } else {
    pauseVideo();
    clearViewCountTimer();
  }
});

onMounted(() => {
  if (props.isActive) {
    playVideo();
    startViewCountTimer();
  }
});

onUnmounted(() => {
  clearViewCountTimer();
  pauseVideo(); // Ensure video is paused when component unmounts
});

const startViewCountTimer = () => {
  // Clear any existing timer
  clearViewCountTimer();
  
  // Only count view if not already counted
  if (!viewCounted.value) {
    viewCountTimeout = setTimeout(async () => {
      try {
        await axios.post(`/api/public/reels/${props.reel.id}/view`);
        viewCounted.value = true;
      } catch (error) {
        console.error('Failed to count view:', error);
      }
    }, 2000); // Count after 2 seconds
  }
};

const clearViewCountTimer = () => {
  if (viewCountTimeout) {
    clearTimeout(viewCountTimeout);
    viewCountTimeout = null;
  }
};

const playVideo = () => {
  if (videoPlayer.value && videoType.value === 'local') {
    videoPlayer.value.play().catch(err => {
      console.log('Play failed:', err);
    });
    isPlaying.value = true;
  }
  
  // For iframe videos (YouTube), send play command
  if (iframePlayer.value && videoType.value === 'youtube') {
    // Wait a bit for iframe to load, then send play command
    setTimeout(() => {
      try {
        iframePlayer.value.contentWindow.postMessage(
          '{"event":"command","func":"playVideo","args":""}',
          '*'
        );
        isPlaying.value = true;
      } catch (err) {
        console.log('Play iframe failed:', err);
      }
    }, 500);
  }
  
  // For other iframe types, autoplay is handled by URL params
  if (videoType.value !== 'local' && videoType.value !== 'youtube') {
    isPlaying.value = true;
  }
};

const pauseVideo = () => {
  // Pause local video
  if (videoPlayer.value && videoType.value === 'local') {
    videoPlayer.value.pause();
    isPlaying.value = false;
  }
  
  // Pause iframe videos (YouTube)
  if (iframePlayer.value && videoType.value === 'youtube') {
    try {
      iframePlayer.value.contentWindow.postMessage(
        '{"event":"command","func":"pauseVideo","args":""}',
        '*'
      );
      isPlaying.value = false;
    } catch (err) {
      console.log('Pause iframe failed:', err);
    }
  }
  
  // For other iframe types, we can't control them directly
  // but setting isPlaying to false helps track state
  if (videoType.value === 'tiktok' || videoType.value === 'instagram') {
    isPlaying.value = false;
  }
};

const togglePlay = () => {
  if (isPlaying.value) {
    pauseVideo();
  } else {
    playVideo();
  }

  showPlayIcon.value = true;
  clearTimeout(hideIconTimeout);
  hideIconTimeout = setTimeout(() => {
    showPlayIcon.value = false;
  }, 800);
};

const toggleMute = () => {
  isMuted.value = !isMuted.value;
  
  // For local video
  if (videoPlayer.value && videoType.value === 'local') {
    videoPlayer.value.muted = isMuted.value;
  }
  
  // For YouTube iframe, send mute/unmute command
  if (iframePlayer.value && videoType.value === 'youtube') {
    try {
      const command = isMuted.value ? 'mute' : 'unMute';
      iframePlayer.value.contentWindow.postMessage(
        `{"event":"command","func":"${command}","args":""}`,
        '*'
      );
    } catch (err) {
      console.log('Toggle mute failed:', err);
    }
  }
};

const toggleLike = async () => {
  isLiked.value = !isLiked.value;
  likesCount.value += isLiked.value ? 1 : -1;

  try {
    await axios.post(`/api/public/reels/${props.reel.id}/like`);
  } catch (error) {
    // Revert on error
    isLiked.value = !isLiked.value;
    likesCount.value += isLiked.value ? 1 : -1;
  }
};

const toggleSave = () => {
  isSaved.value = !isSaved.value;
  // TODO: API call to save/unsave
};

const openComments = async () => {
  showCommentsModal.value = true;
  loadingComments.value = true;
  
  try {
    const response = await axios.get(`/api/public/reels/${props.reel.id}/comments`);
    comments.value = response.data.data || response.data;
  } catch (error) {
    console.error('Failed to load comments:', error);
  } finally {
    loadingComments.value = false;
  }
};

const closeComments = () => {
  showCommentsModal.value = false;
};

const postComment = async () => {
  if (!newComment.value.trim()) return;
  
  postingComment.value = true;
  
  try {
    const response = await axios.post(`/api/public/reels/${props.reel.id}/comments`, {
      comment: newComment.value
    });
    
    // Add new comment to list
    comments.value.unshift(response.data.data || response.data);
    commentsCount.value++;
    newComment.value = '';
  } catch (error) {
    console.error('Failed to post comment:', error);
    alert('Failed to post comment. Please try again.');
  } finally {
    postingComment.value = false;
  }
};

const formatTimeAgo = (date) => {
  const seconds = Math.floor((new Date() - new Date(date)) / 1000);
  
  if (seconds < 60) return 'Just now';
  if (seconds < 3600) return `${Math.floor(seconds / 60)}m ago`;
  if (seconds < 86400) return `${Math.floor(seconds / 3600)}h ago`;
  if (seconds < 604800) return `${Math.floor(seconds / 86400)}d ago`;
  return new Date(date).toLocaleDateString();
};

const shareReel = () => {
  if (navigator.share) {
    navigator.share({
      title: props.reel.title,
      url: window.location.href
    });
  }
};

const offerTicketId = computed(() => {
  const offer = props.reel.offer;
  return offer?.ticket?.id || offer?.ticket_id || null;
});

const offerProductId = computed(() => {
  const offer = props.reel.offer;
  return offer?.product?.id || offer?.product_id || props.reel.product?.id || null;
});

const offerCtaLabel = computed(() => props.reel.offer?.cta_label?.trim() || 'View offer');

const handleOfferCTA = () => {
  if (offerTicketId.value) {
    window.location.href = `/tickets/${offerTicketId.value}`;
    return;
  }
  if (offerProductId.value) {
    window.location.href = `/product/${offerProductId.value}`;
  }
};

const buyProduct = () => {
  if (props.reel.product) {
    window.location.href = `/product/${props.reel.product.id}`;
  }
};

const formatPrice = (price, currency = null) => {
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

const formatCount = (count) => {
  if (count >= 1000000) return (count / 1000000).toFixed(1) + 'M';
  if (count >= 1000) return (count / 1000).toFixed(1) + 'K';
  return count.toString();
};
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.slide-up-enter-active,
.slide-up-leave-active {
  transition: all 0.3s ease;
}

.slide-up-enter-from .bg-white {
  transform: translateY(100%);
}

.slide-up-leave-to .bg-white {
  transform: translateY(100%);
}

.slide-up-enter-from .bg-black\/70,
.slide-up-leave-to .bg-black\/70 {
  opacity: 0;
}
</style>
