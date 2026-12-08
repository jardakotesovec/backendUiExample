# Example: add an action to the rows of a manager table

Shows how a plugin can add its own action to the rows of a table of the application. The example adds "Custom action" to the submission files, which asks for a confirmation in a dialog.

![The action in the menu of a file](screenshot.png)

## Where to see it

As an editor open a submission that is in the Submission stage from the dashboard. In the table "Submission Files" open the menu at the end of a row and select "Custom action".

## Files

| File                  | What it does                                            |
| --------------------- | ------------------------------------------------------- |
| `index.js`            | The whole example: adds the action and opens the dialog |
| `locale/en/locale.po` | The texts                                               |

The example is wired in with one import in `resources/js/main.js`. It has no PHP part.

## Extension point used

A function of the store of the manager, extended with `extender.extendFn()`.

| Function         | Used for                               |
| ---------------- | -------------------------------------- |
| `getItemActions` | Add the action to the actions of a row |

## Good to know

- **The same works for the other managers.** A manager is a list with its actions, e.g. the files, reviewers, galleys or discussions of a submission. At the time of writing these have both `getColumns` and `getItemActions`: CategoryManager, CitationManager, DataCitationManager, DiscussionManager, FileManager, FunderManager, GalleyManager, MediaFileManager, ReviewerManager, TaskTemplateManager and UserAccessManager. A few others have one of the two.
- **To extend another manager, change the name of the store** given to `pkp.registry.storeExtend()`. The file lists share one manager and differ by the end of the name: `fileManager_SUBMISSION_FILES` here, `fileManager_COPYEDITED_FILES` or `fileManager_PRODUCTION_READY_FILES` for other lists. The Vue devtools show the stores of the page, and `pkp.registry.getPiniaStore("fileManager_SUBMISSION_FILES").extender.listExtendableFns()` in the console of the browser lists what a store offers.
- **`args.file` is the file of the row**, check it in `getItemActions` to offer the action only for some files. `actionFn` gets the file as well.
- **`actionFn` can do anything:** open a dialog or a side modal, call the API, or use another store of the page. The example reads the submission from the `workflow` store and calls one of its actions.
- **The icon** is the name of an icon of the ui-library.
- **A column for the table** is in the [managerNewColumn](../managerNewColumn) example.
