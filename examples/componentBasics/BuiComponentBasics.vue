<template>
  <div class="bui-component-basics">
    <BuiBasicsTranslation />
    <BuiBasicsFetch />
    <BuiBasicsModals />
    <BuiBasicsStyling />
  </div>
</template>

<script setup>
// One component per topic
import BuiBasicsTranslation from "./BuiBasicsTranslation.vue";
import BuiBasicsFetch from "./BuiBasicsFetch.vue";
import BuiBasicsModals from "./BuiBasicsModals.vue";
import BuiBasicsStyling from "./BuiBasicsStyling.vue";
</script>

<style scoped>
.bui-component-basics {
  display: flex;
  flex-direction: column;
  row-gap: var(--spacing-8);
}
</style>
