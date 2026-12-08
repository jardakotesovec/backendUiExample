<template>
  <div class="review-container">
    <h3>{{ title }}</h3>
    <PkpNotification v-for="error in sectionErrors" :key="error" type="warning">
      {{ error }}
    </PkpNotification>
    <p v-if="!sectionErrors.length">
      {{
        t(
          "plugins.generic.backendUiExample.submissionWizardNewSection.review.confirmed",
        )
      }}
    </p>
  </div>
</template>

<script setup>
import { computed } from "vue";

const { useLocalize } = pkp.modules.useLocalize;

const props = defineProps({
  // The prop given in SubmissionWizardNewSectionExample.php
  title: { type: String, required: true },
  // Passed by the wizard: the errors of the submission, the review step has just validated it
  errors: { type: Object, default: () => ({}) },
});

const { t } = useLocalize();

// Under the name used in SubmissionWizardNewSectionExample::validateSubmit().
// No error means that the author has confirmed.
const sectionErrors = computed(() => props.errors.customConfirmation || []);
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
