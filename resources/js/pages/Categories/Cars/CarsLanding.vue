<template>
  <div class="cars-landing">
    <h1>Cars</h1>
    <router-link to="/categories/cars/rent">Rent</router-link>
    <router-link to="/categories/cars/buy">Buy</router-link>
  </div>
</template>

<script>
export default { name: 'CarsLanding' };
</script>

<style scoped>
.cars-landing { padding: 1rem; }
</style>
