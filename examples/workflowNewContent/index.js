import BuiSubmissionNote from "./BuiSubmissionNote.vue";

// Registered under a name, so that the workflow page can render it by that name
pkp.registry.registerComponent("BuiSubmissionNote", BuiSubmissionNote);

pkp.registry.storeExtend("workflow", (piniaContext) => {
  const workflowStore = piniaContext.store;

  // The items of the main column of the view that is selected in the menu
  workflowStore.extender.extendFn("getPrimaryItems", (primaryItems, args) => {
    // Only for Workflow > Submission
    if (
      args?.selectedMenuState?.primaryMenuItem === "workflow" &&
      args?.selectedMenuState?.stageId ===
        pkp.const.WORKFLOW_STAGE_ID_SUBMISSION
    ) {
      return [
        ...primaryItems,
        // Added after the existing items of the view
        {
          component: "BuiSubmissionNote",
          props: { submission: args.submission },
        },
      ];
    }

    return primaryItems;
  });
});
