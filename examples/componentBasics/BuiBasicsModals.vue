<template>
  <section>
    <h3>{{ t("plugins.generic.backendUiExample.componentBasics.modals") }}</h3>
    <p>
      {{
        t("plugins.generic.backendUiExample.componentBasics.modals.description")
      }}
    </p>
    <div class="buttons">
      <PkpButton @click="openExampleDialog">
        {{
          t(
            "plugins.generic.backendUiExample.componentBasics.modals.openDialog",
          )
        }}
      </PkpButton>
      <PkpButton @click="openExampleSideModal">
        {{
          t(
            "plugins.generic.backendUiExample.componentBasics.modals.openSideModal",
          )
        }}
      </PkpButton>
    </div>
  </section>
</template>

<script setup>
import BuiBasicsSideModal from "./BuiBasicsSideModal.vue";

const { useModal } = pkp.modules.useModal;
const { useLocalize } = pkp.modules.useLocalize;

const { t } = useLocalize();
const { openDialog, openSideModal } = useModal();

function openExampleDialog() {
  openDialog({
    title: t("plugins.generic.backendUiExample.componentBasics.dialog.title"),
    message: t(
      "plugins.generic.backendUiExample.componentBasics.dialog.message",
    ),
    actions: [
      {
        label: t("plugins.generic.backendUiExample.componentBasics.dialog.yes"),
        isPrimary: true,
        callback: (close) => {
          // the user has confirmed
          close();
        },
      },
      {
        label: t("plugins.generic.backendUiExample.componentBasics.dialog.no"),
        isWarnable: true,
        callback: (close) => {
          // the user has cancelled
          close();
        },
      },
    ],
  });
}

function openExampleSideModal() {
  // The content of the side modal is a component of its own
  openSideModal(BuiBasicsSideModal);
}
</script>

<style scoped>
.buttons {
  display: flex;
  column-gap: var(--spacing-2);
}
</style>
