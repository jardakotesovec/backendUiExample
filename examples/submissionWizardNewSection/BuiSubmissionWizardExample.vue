<template>
  <div class="container">
    <label class="confirmation">
      <input v-model="isConfirmed" type="checkbox" @change="save" />
      {{
        t("plugins.generic.backendUiExample.submissionWizardNewSection.confirm")
      }}
    </label>
    <!-- Not shown once ticked: the errors are from the last time the review step validated -->
    <template v-if="!isConfirmed">
      <PkpNotification
        v-for="error in sectionErrors"
        :key="error"
        type="warning"
      >
        {{ error }}
      </PkpNotification>
    </template>
  </div>
</template>

<script setup>
import { computed, ref } from "vue";

const { useLocalize } = pkp.modules.useLocalize;
const { useUrl } = pkp.modules.useUrl;
const { useFetch } = pkp.modules.useFetch;

const props = defineProps({
  // The props given in SubmissionWizardNewSectionExample.php
  submissionId: { type: [String, Number], required: true },
  confirmed: { type: Boolean, default: false },
  // Passed by the wizard: the errors of the submission, from the last time the review step validated it
  errors: { type: Object, default: () => ({}) },
});

const { t } = useLocalize();

// Under the name used in SubmissionWizardNewSectionExample::validateSubmit()
const sectionErrors = computed(() => props.errors.customConfirmation || []);

const isConfirmed = ref(props.confirmed);

// Saved to the submission as soon as it changes, the wizard saves its own forms in the same way
const { apiUrl } = useUrl(`submissions/${props.submissionId}`);
const { fetch: save } = useFetch(apiUrl, {
  method: "PUT",
  body: computed(() => ({ customConfirmation: isConfirmed.value })),
});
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
