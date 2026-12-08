<template>
  <PkpSideModalBody>
    <template #title>
      {{
        t("plugins.generic.backendUiExample.componentBasics.sideModal.title")
      }}
    </template>
    <PkpSideModalLayoutBasic>
      <div>
        {{
          t(
            "plugins.generic.backendUiExample.componentBasics.sideModal.content",
          )
        }}
      </div>
      <div>
        <PkpButton @click="submit">
          {{
            t(
              "plugins.generic.backendUiExample.componentBasics.sideModal.submit",
            )
          }}
        </PkpButton>
      </div>
    </PkpSideModalLayoutBasic>
  </PkpSideModalBody>
</template>

<script setup>
import { inject } from "vue";

const { useLocalize } = pkp.modules.useLocalize;

// Provided by the side modal to the component shown in it
const closeModal = inject("closeModal");

const { t } = useLocalize();

function submit() {
  // Do what the side modal is for, and close it
  closeModal();
}
</script>
