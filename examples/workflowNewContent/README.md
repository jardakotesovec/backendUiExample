# Example: add a component to an existing view of the workflow page

Shows how a plugin can add its own component to a view that the workflow page already has. The example adds a note below the files and discussions of the Submission stage.

![The component added to the Submission stage](screenshot.png)

## Where to see it

As an editor open a submission from the dashboard and select Workflow > Submission in the menu. The note "Custom content" is at the end of the main column.

## Files

| File                    | What it does                                    |
| ----------------------- | ----------------------------------------------- |
| `index.js`              | Adds the component to the view                  |
| `BuiSubmissionNote.vue` | The component, it gets the submission as a prop |
| `locale/en/locale.po`   | The texts                                       |

The example is wired in with one import in `resources/js/main.js`. It has no PHP part.

## Extension point used

A function of the `workflow` store, extended with `extender.extendFn()`.

| Function          | Used for                                                                    |
| ----------------- | --------------------------------------------------------------------------- |
| `getPrimaryItems` | Add the component to the main column, when the Submission stage is selected |

## Good to know

- **The view is recognised by `args.selectedMenuState`**, which says what is selected in the menu. Return the items you were given for the views you do not change.
- **The position is the position in the returned list.** The example adds the component to the end, put it elsewhere in the list to show it higher.
- **The other parts of the page have functions of their own:** `getHeaderItems`, `getSecondaryItems` for the right column, `getActionItems`, `getPrimaryControlsLeft` and `getPrimaryControlsRight`. To list what a store offers, open the page and run `pkp.registry.getPiniaStore("workflow").extender.listExtendableFns()` in the console of the browser.
- **The same view is shown to authors**, the component is added for them as well. The `dashboard` store tells the dashboards apart, as used in the [managerNewColumn](../managerNewColumn) example.
- **A menu item of your own with its own content** is in the [workflowNewMenuItem](../workflowNewMenuItem) example.
