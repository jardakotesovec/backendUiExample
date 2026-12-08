<template>
  <section>
    <h3>{{ t("plugins.generic.backendUiExample.componentBasics.fetch") }}</h3>
    <p>
      {{
        t("plugins.generic.backendUiExample.componentBasics.fetch.description")
      }}
    </p>
    <!-- PkpList, PkpListItem and PkpOrderer are components of the ui-library -->
    <PkpList>
      <PkpListItem
        v-for="(issue, index) in issues?.items || []"
        :key="issue.id"
      >
        <a :href="issue.publishedUrl">{{ issue.identification }}</a>
        <PkpOrderer
          :is-draggable="false"
          :item-id="index"
          :item-title="issue.identification"
          @down="down"
          @up="up"
        />
      </PkpListItem>
    </PkpList>
  </section>
</template>

<script setup>
const { useUrl } = pkp.modules.useUrl;
const { useFetch } = pkp.modules.useFetch;
const { useLocalize } = pkp.modules.useLocalize;

const { t } = useLocalize();

// The URL of the issues endpoint of the current journal
const { apiUrl } = useUrl("issues");

// `issues` is filled once the request is finished
const { data: issues, fetch: fetchIssues } = useFetch(apiUrl);

fetchIssues();

function move(fromIndex, toIndex) {
  const items = issues.value.items;
  const [item] = items.splice(fromIndex, 1);
  items.splice(toIndex, 0, item);
}

function up(itemIndex) {
  if (itemIndex > 0) {
    move(itemIndex, itemIndex - 1);
  }
}

function down(itemIndex) {
  if (itemIndex < issues.value.items.length - 1) {
    move(itemIndex, itemIndex + 1);
  }
}
</script>
