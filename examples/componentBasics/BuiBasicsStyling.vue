<template>
  <section>
    <h3 class="heading">
      {{ t("plugins.generic.backendUiExample.componentBasics.styling") }}
    </h3>
    <p>
      {{
        t(
          "plugins.generic.backendUiExample.componentBasics.styling.description",
        )
      }}
    </p>
    <div class="box"></div>
  </section>
</template>

<script setup>
const { useLocalize } = pkp.modules.useLocalize;

const { t } = useLocalize();
</script>

<!-- Scoped styles apply only to this component. They end up in the build.css of the plugin. -->
<style scoped>
/* The colors, fonts and spacing of the application are available as CSS variables */
.heading {
  font: var(--font-3xl-bold);
  color: var(--text-color-heading);
}

.box {
  margin-top: var(--spacing-4);
  height: var(--spacing-12);
  background-color: var(--color-stage-in-review);
}
</style>
