<template>
  <div class="container">
    <label class="confirmation">
      <input v-model="isConfirmed" type="checkbox" @change="onChange" />
      {{
        t("plugins.generic.backendUiExample.submissionWizardNewSection.confirm")
      }}
    </label>
    <!-- Shown once the review step has validated the submission -->
    <PkpNotification v-for="error in errors" :key="error" type="warning">
      {{ error }}
    </PkpNotification>
  </div>
</template>

<script setup>
import { computed, ref } from "vue";
import { useSectionErrors } from "./sectionErrors.js";

const { useLocalize } = pkp.modules.useLocalize;
const { useUrl } = pkp.modules.useUrl;
const { useFetch } = pkp.modules.useFetch;

// The props given in SubmissionWizardNewSectionExample.php
const props = defineProps({
  submissionId: { type: [String, Number], required: true },
  confirmed: { type: Boolean, default: false },
});

const { t } = useLocalize();
const errors = useSectionErrors();

const isConfirmed = ref(props.confirmed);

// Saved to the submission as soon as it changes, the wizard saves its own forms in the same way
const { apiUrl } = useUrl(`submissions/${props.submissionId}`);
const { fetch: save } = useFetch(apiUrl, {
  method: "PUT",
  body: computed(() => ({ customConfirmation: isConfirmed.value })),
});

function onChange() {
  // The error no longer describes what is shown, the review step validates again
  errors.value = [];
  save();
}
</script>

<style scoped>
.container {
  display: flex;
  flex-direction: column;
  row-gap: var(--spacing-4);
  border: 1px solid var(--border-color-light);
  border-radius: var(--radius);
  padding: var(--spacing-4);
}

.confirmation {
  display: flex;
  align-items: center;
  column-gap: var(--spacing-2);
  color: var(--text-color-default);
  font: var(--font-base-normal);
}
</style>
