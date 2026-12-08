# Example: add a menu item to the workflow page

Shows how a plugin can add its own item to the menu of the workflow page and decide what is shown when the item is selected. The example lists the versions of the submission in a table.

![The menu item and its content](screenshot.png)

## Where to see it

As an editor open a submission from the dashboard. "Custom menu" is the last item of the menu on the left.

## Files

| File                        | What it does                                                  |
| --------------------------- | ------------------------------------------------------------- |
| `index.js`                  | Adds the menu item and its content                            |
| `BuiPublicationListing.vue` | The component shown as the content, a table of the ui-library |
| `locale/en/locale.po`       | The texts                                                     |

The example is wired in with one import in `resources/js/main.js`. It has no PHP part.

## Extension points used

Both are functions of the `workflow` store, extended with `extender.extendFn()`.

| Function          | Used for                                                 |
| ----------------- | -------------------------------------------------------- |
| `getMenuItems`    | Add the item to the menu                                 |
| `getPrimaryItems` | Return the components to show while the item is selected |

## Good to know

- **How it works:** the function of the application runs first, and the function of the plugin gets its result to change it. Return the result you were given when there is nothing to change.
- **The `state` of a menu item** is what `getPrimaryItems` gets as `args.selectedMenuState` once the item is selected. That is how the content is tied to the item.
- **The item is added for everyone who can open the workflow page**, authors included. Check `args` in `getMenuItems` to offer it only to some, it holds the submission, the permissions of the user and the dashboard the page was opened from.
- **The other parts of the page are extended in the same way**, see the [workflowNewContent](../workflowNewContent) example.
