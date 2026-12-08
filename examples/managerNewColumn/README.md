# Example: add a column to a manager table

Shows how a plugin can add its own column to a table of the application and fill it with data from its own API endpoint. The example adds an "iThenticate" column to the list of submission files.

![The column added to the submission files](screenshot.png)

## Where to see it

As an editor open a submission that is in the Submission stage from the dashboard. The table "Submission Files" has the column "iThenticate", with the same made-up value for every file.

## Files

| File                                | What it does                                              |
| ----------------------------------- | --------------------------------------------------------- |
| `index.js`                          | Fetches the data for the listed files and adds the column |
| `BuiFileManagerCellIthenticate.vue` | The component that renders the cell of a row              |
| `ManagerNewColumnExample.php`       | The API endpoint that returns the data                    |
| `locale/en/locale.po`               | The header of the column                                  |

The example is wired in with one line in `BackendUiExamplePlugin::register()` and one import in `resources/js/main.js`.

## Extension points used

| Extension point                                       | Used for                                                                                                 |
| ----------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `pkp.registry.storeExtend()`                          | Run code of the plugin when the store of the manager is created: fetch the data and keep it on the store |
| `getColumns` of the store, with `extender.extendFn()` | Add the column                                                                                           |
| `APIHandler::endpoints::submissions` (PHP hook)       | Add the route `submissions/ithenticate` to the API                                                       |

## Good to know

- **The same works for the other managers.** A manager is a list with its actions, e.g. the files, reviewers, galleys or discussions of a submission. At the time of writing these have both `getColumns` and `getItemActions`: CategoryManager, CitationManager, DataCitationManager, DiscussionManager, FileManager, FunderManager, GalleyManager, MediaFileManager, ReviewerManager, TaskTemplateManager and UserAccessManager. A few others have one of the two.
- **To extend another manager, change the name of the store** given to `pkp.registry.storeExtend()`. The file lists share one manager and differ by the end of the name: `fileManager_SUBMISSION_FILES` here, `fileManager_COPYEDITED_FILES` or `fileManager_PRODUCTION_READY_FILES` for other lists. The Vue devtools show the stores of the page, and `pkp.registry.getPiniaStore("fileManager_SUBMISSION_FILES").extender.listExtendableFns()` in the console of the browser lists what a store offers.
- **The data is fetched once for all listed files**, and again when the list changes. It is kept on the store of the manager, where the component of the cell reads it. Fetching in the cell would mean one request per row.
- **The column is added only on the editorial dashboard**, because the endpoint of the example answers only to editors. Authors see the same list of files on their dashboard.
- **The endpoint is added without an API controller.** That is quick for a route or two, for more a controller of your own is easier to follow.
- **A column without data of its own** needs just the `getColumns` part and the component of the cell, which gets the file of the row as a prop.
- **An action for the rows** is in the [managerNewAction](../managerNewAction) example.
