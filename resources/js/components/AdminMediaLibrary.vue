<template>
  <AdminLayout pageTitle="Media Library" pageDescription="Upload and manage media" activePage="Media Library">
    <MediaLibraryInner api-base="/api/admin/media" />
  </AdminLayout>
</template>

<script>
import AdminLayout from './AdminLayout.vue'
import MediaLibraryInner from './MediaLibraryInner.vue'

export default {
  name: 'AdminMediaLibrary',
  components: { AdminLayout, MediaLibraryInner }
}
</script>
