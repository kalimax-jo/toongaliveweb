<template>
  <reels-layout>
    <div class="h-screen overflow-hidden relative bg-black">
      <div v-if="loading" class="flex items-center justify-center h-full">
        <div class="animate-spin rounded-full h-16 w-16 border-4 border-purple-500 border-t-transparent"></div>
      </div>
      <div 
        v-else 
        ref="scrollContainer"
        @scroll="handleScroll"
        class="snap-y snap-mandatory h-full overflow-y-scroll scrollbar-hide"
      >
        <div v-for="(reel, index) in reels" :key="reel.id" class="snap-start h-full w-full relative">
          <reel-video :reel="reel" :is-active="currentIndex === index"></reel-video>

          <!-- Bottom gradient + caption -->
          <div class="pointer-events-none absolute inset-x-0 bottom-0 p-4">
            <div class="bg-gradient-to-t from-black/70 via-black/20 to-transparent rounded-xl -m-4 pb-8"></div>
            <div class="relative px-2 text-white">
              <div class="text-lg font-semibold drop-shadow">{{ reel.title || reel.caption || reel.description || 'Toonga' }}</div>
              <div class="mt-1 text-sm text-gray-200/80 line-clamp-2">{{ reel.subtitle || reel.vendor?.business_name || '' }}</div>
            </div>
          </div>

          <!-- Right action rail -->
          <div class="absolute right-3 top-1/2 -translate-y-1/2 flex flex-col gap-4 text-white">
            <button @click.stop class="w-12 h-12 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur flex items-center justify-center">
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
            </button>
            <button @click.stop class="w-12 h-12 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur flex items-center justify-center">
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/></svg>
            </button>
            <button @click.stop class="w-12 h-12 rounded-full bg-black/40 hover:bg-black/60 backdrop-blur flex items-center justify-center">
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M18 8a3 3 0 11-6 0 3 3 0 016 0zM6 14a3 3 0 110-6 3 3 0 010 6zm12 2a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </button>
          </div>
        </div>
      </div>
      <div v-if="!loading && reels.length === 0" class="flex items-center justify-center h-full text-white">
        <div class="text-center">
          <svg class="w-24 h-24 mx-auto mb-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
          </svg>
          <h3 class="text-xl font-semibold mb-2">No Reels Yet</h3>
          <p class="text-gray-400">Check back later for amazing content!</p>
        </div>
      </div>
    </div>
  </reels-layout>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';
import ReelsLayout from '../../../layouts/ReelsLayout.vue';
import ReelVideo from './components/ReelVideo.vue';

const reels = ref([]);
const loading = ref(true);
const currentIndex = ref(0);
const scrollContainer = ref(null);
const showHint = ref(true);

const loadReels = async () => {
  try {
    loading.value = true;
    const response = await axios.get('/api/public/reels');
    reels.value = response.data.data || response.data;
  } catch (error) {
    console.error('Failed to load reels:', error);
  } finally {
    loading.value = false;
  }
};

const handleScroll = () => {
  if (!scrollContainer.value || reels.value.length === 0) return;
  
  const container = scrollContainer.value;
  const scrollTop = container.scrollTop;
  const windowHeight = container.clientHeight;
  
  // Calculate current reel index
  const newIndex = Math.round(scrollTop / windowHeight);
  
  if (newIndex !== currentIndex.value && newIndex < reels.value.length) {
    currentIndex.value = newIndex;
  }
};

onMounted(() => {
  loadReels();
  
  if (scrollContainer.value) {
    scrollContainer.value.addEventListener('scroll', handleScroll);
  }
  // Hide the swipe hint after 2s
  setTimeout(() => { showHint.value = false; }, 2000);
});
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
</style>

<style>
/* Global hint pulse for reels */
.reels-hint {
  animation: hintPulse 1.6s ease-in-out infinite;
}
@keyframes hintPulse {
  0%, 100% { opacity: .85; transform: translateY(0); }
  50% { opacity: .4; transform: translateY(-3px); }
}
</style>
