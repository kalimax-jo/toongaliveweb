<template>
  <NightlifeManagement
    :mode="mode"
    initial-tab="offers"
    :offers-only="true"
    :disable-offer-modal="false"
    :reel-id="resolvedReelId"
  />
</template>

<script>
import NightlifeManagement from './NightlifeManagement.vue'

export default {
  name: 'NightlifeOffersManagement',
  components: { NightlifeManagement },
  props: {
    mode: {
      type: String,
      default: 'admin',
      validator: (value) => ['admin', 'sales'].includes(value),
    },
    reelId: {
      type: [Number, String, null],
      default: null,
    },
  },
  computed: {
    resolvedReelId() {
      if (this.reelId) return this.reelId
      if (typeof window !== 'undefined' && window.location?.pathname) {
        const match = window.location.pathname.match(/reels\\/(\\d+)/)
        if (match) return Number(match[1])
      }
      return null
    },
  },
}
</script>

<style scoped>
</style>
