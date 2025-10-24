<template>
  <div class="travel-landing">
    <h1>Travel</h1>
    <router-link to="/categories/travel/flights">Flights</router-link>
    <router-link to="/categories/travel/hotels">Hotels</router-link>
  </div>
</template>

<script>
export default {
  name: 'TravelLanding',
};
</script>

<style scoped>
.travel-landing { padding: 1rem; }
</style>
