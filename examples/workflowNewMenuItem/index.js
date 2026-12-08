import BuiPublicationListing from "./BuiPublicationListing.vue";

// Registered under a name, so that the workflow page can render it by that name
pkp.registry.registerComponent("BuiPublicationListing", BuiPublicationListing);

pkp.registry.storeExtend("workflow", (piniaContext) => {
  const workflowStore = piniaContext.store;

  // 1. The menu: add an item after the existing ones
  workflowStore.extender.extendFn("getMenuItems", (menuItems, args) => {
    const { useLocalize } = pkp.modules.useLocalize;
    const { t } = useLocalize();

    return [
      ...menuItems,
      {
        key: "buiCustomMenu",
        label: t(
          "plugins.generic.backendUiExample.workflowNewMenuItem.menuItem",
        ),
        // What is selected when the item is clicked, passed to getPrimaryItems below
        state: { primaryMenuItem: "buiCustomMenu" },
      },
    ];
  });

  // 2. The content: what to show when the item is selected
  workflowStore.extender.extendFn("getPrimaryItems", (primaryItems, args) => {
    if (args?.selectedMenuState?.primaryMenuItem === "buiCustomMenu") {
      return [
        {
          component: "BuiPublicationListing",
          props: { submission: args.submission },
        },
      ];
    }

    return primaryItems;
  });
});
