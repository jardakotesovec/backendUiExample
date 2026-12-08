<template>
  <div class="review-container">
    <h3>{{ title }}</h3>
    <p>
      {{
        t(
          "plugins.generic.backendUiExample.submissionWizardNewSection.review.text",
        )
      }}
    </p>
    <p>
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
defineProps({
  submissionId: { type: [String, Number], required: true },
  title: { type: String, required: true },
});
</script>

<style scoped>
.review-container {
  border: 2px solid var(--color-primary);
  border-radius: var(--radius);
  padding: var(--spacing-4);
  margin: var(--spacing-4) 0;
  background-color: var(--background-color-secondary);
}

.review-container h3 {
  color: var(--text-color-heading);
  font: var(--font-xl-bold);
  margin-top: 0;
  margin-bottom: var(--spacing-2);
}

.review-container p {
  color: var(--text-color-default);
  font: var(--font-base-normal);
  margin: var(--spacing-2) 0;
}
</style>
