<template>
  <PkpTableCell>
    <span v-if="status">{{ status }}</span>
    <PkpSpinner v-else></PkpSpinner>
  </PkpTableCell>
</template>

<script setup>
import { computed } from "vue";

// The file of the row
const props = defineProps({ file: { type: Object, required: true } });

// The data was attached to the store of the manager in index.js
const fileStore = pkp.registry.getPiniaStore("fileManager_SUBMISSION_FILES");
const status = computed(
  () => fileStore?.ithenticateStatus?.[props.file.id] || null,
);
</script>
