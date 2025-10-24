<template>
  <div class="cars-layout">
    <header><h2>Cars</h2></header>
    <slot />
  </div>
</template>

<script>
export default { name: 'CarsLayout' };
</script>

<style scoped>
.cars-layout { padding: 1rem; }
</style>
