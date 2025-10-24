<template>
  <reels-layout>
    <div class="h-screen overflow-hidden">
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
});
</script>

<style scoped>
.scrollbar-hide::-webkit-scrollbar { display: none; }
</style>
