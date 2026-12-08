# Example: what a Vue component of a plugin can do

Shows the basics that most components of a plugin need, one small component per topic: translated texts, data from the API, components of the ui-library, dialogs and side modals, and own styles.

![The tab with the basics](screenshot.png)

## Where to see it

As a journal manager go to Settings > Website and open the tab "Example: Component Basics".

## Files

| File                                                                                   | Topic                                                                                                        |
| -------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------ |
| `BuiBasicsTranslation.vue`                                                             | Translate the texts of a component with `useLocalize`, with and without parameters                           |
| `BuiBasicsFetch.vue`                                                                   | Fetch data from the API with `useUrl` and `useFetch`, and show it with the list components of the ui-library |
| `BuiBasicsModals.vue`                                                                  | Open a dialog and a side modal with `useModal`                                                               |
| `BuiBasicsSideModal.vue`                                                               | The content of the side modal, which closes it when done                                                     |
| `BuiBasicsStyling.vue`                                                                 | Own styles with the CSS variables of the application                                                         |
| `BuiComponentBasics.vue`                                                               | Puts the components above together                                                                           |
| `index.js`                                                                             | Registers `BuiComponentBasics` under a name                                                                  |
| `ComponentBasicsExample.php`, `templates/componentBasics/tab.tpl` (in the plugin root) | Only give the component a place to be shown, see the [settingsNewTab](../settingsNewTab) example             |
| `locale/en/locale.po`                                                                  | The texts                                                                                                    |

The example is wired in with one line in `BackendUiExamplePlugin::register()` and one import in `resources/js/main.js`.

## Good to know

- **Nothing of the application is imported.** The composables are taken from `pkp.modules`, e.g. `const { useFetch } = pkp.modules.useFetch;`, and the components of the ui-library are available everywhere with the `Pkp` prefix, e.g. `<PkpButton>`. Only `vue` itself is imported, and the build of the plugin maps it to the copy of the application, see `vite.config.js`.
- **The texts used with `t()` are collected when the plugin is built**, to `registry/uiLocaleKeysBackend.json`. The application sends just these texts to the browser. A key has to be written as a plain string in the `t()` call to be found. After adding a text run the build again.
- **Only the component used in a Smarty template has to be registered under a name.** The components it is composed of are imported in the usual Vue way.
- **Everything here works in any component of a plugin**, wherever it is shown. The other examples use the same composables, e.g. a dialog opened from an action in [managerNewAction](../managerNewAction).
- **The documentation of the ui-library** lists the components and composables that are available, see the [guide for plugins](https://github.com/pkp/ui-library/blob/main/src/docs/guide/Plugins/Plugins.mdx).
