import { ref } from "vue";

// The errors of the section, shared by the two components of the example
const errors = ref([]);

// The wizard validates the submission when the review step is opened, and announces
// the errors with this event. It shows the ones it knows a place for: the fields of
// its forms and its own panels. An error under any other name is not shown anywhere,
// so pick the errors of the section here and show them in its components.
pkp.eventBus.$on("submission:submit:errors", (allErrors) => {
  // Under the name used in SubmissionWizardNewSectionExample::validateSubmit()
  errors.value = allErrors.customConfirmation || [];
});

export function useSectionErrors() {
  return errors;
}
