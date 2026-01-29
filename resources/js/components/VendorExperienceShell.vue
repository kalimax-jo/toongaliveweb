<template>
  <VendorLayout :pageTitle="pageTitle" :pageDescription="pageDescription">
    <div class="rounded-lg border border-dashed border-gray-200 bg-white p-6 text-sm text-gray-600">
      <div class="text-base font-semibold text-gray-900">Experience tools are ready for setup.</div>
      <div class="mt-2 text-xs text-gray-500">
        This section will use the new vendor experience APIs. We can wire full UI here next.
      </div>
      <ul class="mt-4 list-disc pl-5 text-xs text-gray-500 space-y-1">
        <li>Use vendor-only APIs under <span class="font-semibold">/api/vendor/experience</span>.</li>
        <li>Experiences are created as <span class="font-semibold">pending_approval</span> by default.</li>
        <li>Tables and venues are restricted to your vendor account.</li>
      </ul>
    </div>
  </VendorLayout>
</template>

<script>
export default {
  name: 'VendorExperienceShell',
  props: {
    pageTitle: { type: String, default: 'Experiences' },
    pageDescription: { type: String, default: '' },
  },
}
</script>
