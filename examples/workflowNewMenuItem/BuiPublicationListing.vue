<template>
  <PkpTable>
    <template #label>
      <h3>
        {{
          t("plugins.generic.backendUiExample.workflowNewMenuItem.publications")
        }}
      </h3>
    </template>
    <PkpTableHeader>
      <PkpTableColumn>
        {{
          t(
            "plugins.generic.backendUiExample.workflowNewMenuItem.publications.id",
          )
        }}
      </PkpTableColumn>
      <PkpTableColumn>
        {{
          t(
            "plugins.generic.backendUiExample.workflowNewMenuItem.publications.title",
          )
        }}
      </PkpTableColumn>
    </PkpTableHeader>
    <PkpTableBody>
      <PkpTableRow
        v-for="publication in submission.publications"
        :key="publication.id"
      >
        <PkpTableCell>
          {{ publication.id }}
        </PkpTableCell>
        <PkpTableCell>
          {{ localizeSubmission(publication.fullTitle, submission.locale) }}
        </PkpTableCell>
      </PkpTableRow>
    </PkpTableBody>
  </PkpTable>
</template>

<script setup>
const { useLocalize } = pkp.modules.useLocalize;

const { t, localizeSubmission } = useLocalize();

// The submission is passed in the props of the item, see index.js
defineProps({ submission: { type: Object, required: true } });
</script>
