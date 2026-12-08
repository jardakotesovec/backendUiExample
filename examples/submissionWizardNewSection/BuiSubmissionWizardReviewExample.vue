<template>
  <div class="review-container">
    <h3>{{ title }}</h3>
    <PkpNotification v-for="error in errors" :key="error" type="warning">
      {{ error }}
    </PkpNotification>
    <p v-if="!errors.length">
      {{
        t(
          "plugins.generic.backendUiExample.submissionWizardNewSection.review.confirmed",
        )
      }}
    </p>
  </div>
</template>

<script setup>
import { useSectionErrors } from "./sectionErrors.js";

const { useLocalize } = pkp.modules.useLocalize;

// The props given in SubmissionWizardNewSectionExample.php
defineProps({ title: { type: String, required: true } });

const { t } = useLocalize();

// The review step has just validated the submission, so no error means confirmed
const errors = useSectionErrors();
</script>

<style scoped>
.review-container {
  border: 1px solid var(--border-color-light);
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
  margin: var(--spacing-2) 0 0 0;
}
</style>
