<template>
  <div class="fixed inset-0 bg-black">
    <!-- Minimal Top Bar (only logo and back button) -->
    <div class="absolute top-0 left-0 right-0 z-50 bg-gradient-to-b from-black/50 to-transparent">
      <div class="flex items-center justify-between px-4 py-3">
        <a href="/" class="flex items-center gap-2 text-white">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
          </svg>
        </a>
        <span class="text-xl font-bold bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
          Toonga Reels here
        </span>
        <a href="/search" class="text-white">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
          </svg>
        </a>
      </div>
    </div>

    <!-- Full Screen Content -->
    <slot />
  </div>
</template>

<script setup>
// Minimal layout - no extra logic needed
</script>

<style scoped>
/* Ensure full-screen immersive experience */
</style>
