<template>
  <div class="travel-layout">
    <header><h2>Travel</h2></header>
    <slot />
  </div>
</template>

<script>
export default { name: 'TravelLayout' };
</script>

<style scoped>
.travel-layout { padding: 1rem; }
</style>
