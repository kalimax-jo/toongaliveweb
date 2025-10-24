<template>
  <div class="categories-root">
    <header class="categories-header">
      <h2>Categories</h2>
    </header>
    <main>
      <router-view />
    </main>
  </div>
</template>

<script>
export default {
  name: 'CategoryRoot'
};
</script>

<style scoped>
.categories-header { margin-bottom: 1rem; }
</style>
