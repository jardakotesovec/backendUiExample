<template>
  <div class="bui-submission-note">
    <h3>
      {{ t("plugins.generic.backendUiExample.workflowNewContent.title") }}
    </h3>
    <p>
      {{
        t("plugins.generic.backendUiExample.workflowNewContent.text", {
          id: submission.id,
          count: submission.publications.length,
        })
      }}
    </p>
  </div>
</template>

<script setup>
const { useLocalize } = pkp.modules.useLocalize;

const { t } = useLocalize();

// The submission is passed in the props of the item, see index.js
defineProps({ submission: { type: Object, required: true } });
</script>

<style scoped>
.bui-submission-note {
  border: 1px solid var(--border-color-light);
  border-radius: var(--radius);
  padding: var(--spacing-4);
  background-color: var(--background-color-secondary);
}

.bui-submission-note h3 {
  font: var(--font-lg-bold);
  color: var(--text-color-heading);
  margin: 0 0 var(--spacing-2) 0;
}
</style>
