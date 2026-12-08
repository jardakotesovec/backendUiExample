<template>
  <div>
    <p>{{ t("plugins.generic.backendUiExample.settingsNewTab.intro") }}</p>

    <h3>{{ t("plugins.generic.backendUiExample.settingsNewTab.counter") }}</h3>
    <PkpButton @click="incrementCount">
      {{
        t("plugins.generic.backendUiExample.settingsNewTab.counter.button", {
          count,
        })
      }}
    </PkpButton>

    <h3>{{ t("plugins.generic.backendUiExample.settingsNewTab.form") }}</h3>
    <!-- The form was created in PHP, see SettingsNewTabExample::getForm() -->
    <PkpForm v-bind="initData.form" />
  </div>
</template>

<script setup>
import { ref } from "vue";

const { useLocalize } = pkp.modules.useLocalize;

// The data passed from PHP, see SettingsNewTabExample::addData()
defineProps({ initData: { type: Object, required: true } });

const { t } = useLocalize();

const count = ref(0);

function incrementCount() {
  count.value += 1;
}
</script>

<style scoped>
h3 {
  margin-top: var(--spacing-8);
}
</style>
