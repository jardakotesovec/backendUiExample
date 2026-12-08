import { computed, watch } from "vue";
import BuiFileManagerCellIthenticate from "./BuiFileManagerCellIthenticate.vue";

// Registered under a name, so that the table can render the cell by that name
pkp.registry.registerComponent(
  "BuiFileManagerCellIthenticate",
  BuiFileManagerCellIthenticate,
);

// The store of the manager to extend. This one is the list of submission files
// on the workflow page, other managers are extended in the same way.
pkp.registry.storeExtend("fileManager_SUBMISSION_FILES", (piniaContext) => {
  // Only for editors: the API endpoint of the example is not available to authors
  const dashboardStore = pkp.registry.getPiniaStore("dashboard");
  if (dashboardStore.dashboardPage !== "editorialDashboard") {
    return;
  }

  const { useUrl } = pkp.modules.useUrl;
  const { useFetch } = pkp.modules.useFetch;

  const fileStore = piniaContext.store;

  // 1. The data: fetch the status of the listed files from the API of the plugin,
  // see ManagerNewColumnExample.php

  // The query changes whenever the listed files change
  const ithenticateQueryParams = computed(() => {
    const fileIds = fileStore?.files?.map((file) => file.id) || [];

    return { fileIds };
  });

  const { apiUrl } = useUrl(`submissions/ithenticate`);

  const { fetch: fetchIthenticateStatus, data: ithenticateStatus } = useFetch(
    apiUrl,
    {
      query: ithenticateQueryParams,
    },
  );

  watch(ithenticateQueryParams, (newQueryParams) => {
    if (newQueryParams?.fileIds?.length) {
      fetchIthenticateStatus();
    }
  });

  // Attach the data to the store, so that the component of the cell can read it
  fileStore.ithenticateStatus = ithenticateStatus;

  // 2. The column: add it to the columns of the table
  fileStore.extender.extendFn("getColumns", (columns, args) => {
    const { useLocalize } = pkp.modules.useLocalize;
    const { t } = useLocalize();

    // Available here, if the column depends on it:
    // - fileStore.props, what was passed to the manager, e.g. fileStore.props.submission
    // - anything else on the store, e.g. fileStore.files

    const newColumns = [...columns];

    // Before the last column, which holds the actions
    newColumns.splice(newColumns.length - 1, 0, {
      // The header of the column
      header: t(
        "plugins.generic.backendUiExample.managerNewColumn.ithenticate",
      ),
      // The component that renders the cell, it gets the file of the row as a prop
      component: "BuiFileManagerCellIthenticate",
      props: {},
    });

    return newColumns;
  });
});
