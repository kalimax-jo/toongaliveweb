<template>
  <NightlifeManagement
    :disable-offer-modal="true"
    :offers-only="false"
    :hide-videos="true"
    :auto-open-ticket-modal="true"
  />
</template>

<script setup>
import NightlifeManagement from './NightlifeManagement.vue'
</script>
