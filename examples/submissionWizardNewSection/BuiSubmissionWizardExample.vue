<template>
  <div class="container">
    <p>
      {{
        t(
          "plugins.generic.backendUiExample.submissionWizardNewSection.section.text",
        )
      }}
    </p>
    <p class="submission-info">
      {{
        t(
          "plugins.generic.backendUiExample.submissionWizardNewSection.submissionId",
          { id: submissionId },
        )
      }}
    </p>
  </div>
</template>

<script setup>
const { useLocalize } = pkp.modules.useLocalize;

const { t } = useLocalize();

// The props given in SubmissionWizardNewSectionExample.php
defineProps({ submissionId: { type: [String, Number], required: true } });
</script>

<style scoped>
.container {
  border: 1px solid var(--border-color-light);
  border-radius: var(--radius);
  padding: var(--spacing-4);
  margin: var(--spacing-4) 0;
  background-color: var(--background-color-secondary);
}

.container p {
  color: var(--text-color-default);
  font: var(--font-base-normal);
  margin: var(--spacing-2) 0;
}

.submission-info {
  color: var(--text-color-secondary);
  font: var(--font-sm-normal);
  background-color: var(--background-color-default);
  padding: var(--spacing-2);
  border-radius: var(--radius);
}
</style>
