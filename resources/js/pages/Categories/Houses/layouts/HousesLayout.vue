<template>
  <div class="houses-layout">
    <header><h2>Houses</h2></header>
    <slot />
  </div>
</template>

<script>
export default { name: 'HousesLayout' };
</script>

<style scoped>
.houses-layout { padding: 1rem; }
</style>
