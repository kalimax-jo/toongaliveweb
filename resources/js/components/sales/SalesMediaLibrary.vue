<template>
  <SalesLayout pageTitle="Media Library" pageDescription="Upload and manage media">
    <MediaLibraryInner api-base="/api/sales/media" />
  </SalesLayout>
</template>

<script>
import SalesLayout from './SalesLayout.vue'
import MediaLibraryInner from '../MediaLibraryInner.vue'

export default {
  name: 'SalesMediaLibrary',
  components: { SalesLayout, MediaLibraryInner }
}
</script>
