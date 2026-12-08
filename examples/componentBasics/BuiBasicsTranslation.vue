<template>
  <section>
    <h3>
      {{ t("plugins.generic.backendUiExample.componentBasics.translation") }}
    </h3>
    <p>
      {{
        t(
          "plugins.generic.backendUiExample.componentBasics.translation.description",
        )
      }}
    </p>
    <!-- Texts can have parameters, written as {$name} in the locale file -->
    <p>
      {{
        t(
          "plugins.generic.backendUiExample.componentBasics.translation.withParameter",
          { name: currentUser.getCurrentUserName() },
        )
      }}
    </p>
  </section>
</template>

<script setup>
// The composables of the application are available on pkp.modules
const { useLocalize } = pkp.modules.useLocalize;
const { useCurrentUser } = pkp.modules.useCurrentUser;

// The keys used with t() are collected when the plugin is built,
// so that the application sends just these texts to the browser.
const { t } = useLocalize();

const currentUser = useCurrentUser();
</script>
