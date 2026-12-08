# Example: add a tab to a settings page

Shows how a plugin can add its own tab to a settings page and show a Vue component in it, with data passed from PHP. It is the smallest example with a Vue component, a good one to start with.

![The tab added to the website settings](screenshot.png)

## Where to see it

As a journal manager go to Settings > Website and open the tab "Example: New Tab".

## Files

| File                                                    | What it does                                             |
| ------------------------------------------------------- | -------------------------------------------------------- |
| `SettingsNewTabExample.php`                             | Adds the tab, creates the form and passes it to the page |
| `templates/settingsNewTab/tab.tpl` (in the plugin root) | The Smarty template of the tab, it uses the component    |
| `BuiSettingsNewTab.vue`                                 | The component shown in the tab                           |
| `index.js`                                              | Registers the component under a name                     |
| `locale/en/locale.po`                                   | The texts                                                |

The example is wired in with one line in `BackendUiExamplePlugin::register()` and one import in `resources/js/main.js`.

## Hooks used

| Hook                          | Used for                                          |
| ----------------------------- | ------------------------------------------------- |
| `Template::Settings::website` | Add the template of the tab to Settings > Website |
| `TemplateManager::display`    | Pass the data from PHP to the page                |

## Good to know

- **The component has to be registered under a name** to be used in a Smarty template, see `index.js`. `BuiSettingsNewTab` is written as `<bui-settings-new-tab>` in the template. Start the names with a prefix of your plugin, so that they do not clash with the components of the application or of another plugin.
- **The form is only shown.** It illustrates how a form created in PHP with `FormComponent` is shown with `<PkpForm>`. Nothing answers at the URL it saves to, so "Save" ends with the message "The requested URL was not recognized.". In your plugin the URL is an API endpoint of yours, the [managerNewColumn](../managerNewColumn) example shows how to add one.
