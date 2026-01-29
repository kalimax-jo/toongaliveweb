<template>
  <VendorLayout pageTitle="Media Library" pageDescription="Upload and manage your media">
    <MediaLibraryInner api-base="/api/vendor/media" />
  </VendorLayout>
</template>

<script>
import VendorLayout from './VendorLayout.vue'
import MediaLibraryInner from './MediaLibraryInner.vue'

export default {
  name: 'VendorMediaLibrary',
  components: { VendorLayout, MediaLibraryInner }
}
</script>
