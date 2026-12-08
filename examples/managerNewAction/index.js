// The store of the manager to extend. This one is the list of submission files
// on the workflow page, other managers are extended in the same way.
pkp.registry.storeExtend("fileManager_SUBMISSION_FILES", (piniaContext) => {
  // Only for editors
  const dashboardStore = pkp.registry.getPiniaStore("dashboard");
  if (dashboardStore.dashboardPage !== "editorialDashboard") {
    return;
  }

  const fileStore = piniaContext.store;

  // The actions offered for a row, `args.file` is the file of the row
  fileStore.extender.extendFn("getItemActions", (actions, args) => {
    const { useLocalize } = pkp.modules.useLocalize;
    const { t } = useLocalize();

    // Available here, if the action depends on it:
    // - args.file, to offer the action only for some files
    // - fileStore.props, what was passed to the manager, e.g. fileStore.props.submission

    return [
      ...actions,
      {
        label: t("plugins.generic.backendUiExample.managerNewAction.action"),
        name: "buiCustomAction",
        icon: "Globe",
        // Called when the action is selected
        actionFn: ({ file }) => {
          const { useModal } = pkp.modules.useModal;
          const { openDialog } = useModal();
          const { localize, localizeSubmission } = useLocalize();

          // Another store of the page can be used as well
          const workflowStore = pkp.registry.getPiniaStore("workflow");
          const submission = workflowStore.submission;

          openDialog({
            title: t(
              "plugins.generic.backendUiExample.managerNewAction.dialog.title",
            ),
            message: t(
              "plugins.generic.backendUiExample.managerNewAction.dialog.message",
              {
                fileName: localize(file.name),
                submissionTitle: localizeSubmission(
                  submission.publications[0].fullTitle,
                  submission.locale,
                ),
              },
            ),
            actions: [
              {
                label: t(
                  "plugins.generic.backendUiExample.managerNewAction.dialog.yes",
                ),
                isPrimary: true,
                callback: (close) => {
                  // the user has confirmed
                  close();
                  // An action of the other store: opens the submission library
                  workflowStore.workflowViewLibrary();
                },
              },
              {
                label: t(
                  "plugins.generic.backendUiExample.managerNewAction.dialog.no",
                ),
                isWarnable: true,
                callback: (close) => {
                  // the user has cancelled
                  close();
                },
              },
            ],
          });
        },
      },
    ];
  });
});
