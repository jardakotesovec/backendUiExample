# Backend UI Example Plugin

Examples of how a plugin can extend the backend of OJS, OMP and OPS, with its own Vue components where they are needed. Each example covers one scenario and lives in its own folder with a README, so that you can read just the one you need.

Compatible with 3.5 and with the `main` branch of the applications (the upcoming 3.6). For version 3.4 check the `stable-3_4_0` branch.

## Find your scenario

| I want to…                                                                              | Example                                                                 | Parts    |
| --------------------------------------------------------------------------------------- | ----------------------------------------------------------------------- | -------- |
| **Settings**                                                                            |                                                                         |          |
| Add a tab to a settings page, with my own component and data from PHP                   | [settingsNewTab](examples/settingsNewTab)                               | PHP, Vue |
| **Workflow page**                                                                       |                                                                         |          |
| Add a menu item with its own content                                                    | [workflowNewMenuItem](examples/workflowNewMenuItem)                     | Vue      |
| Add a component to an existing view                                                     | [workflowNewContent](examples/workflowNewContent)                       | Vue      |
| **Manager tables** (files, reviewers, galleys, discussions, …)                          |                                                                         |          |
| Add a column, with data from my own API endpoint                                        | [managerNewColumn](examples/managerNewColumn)                           | PHP, Vue |
| Add an action to the rows                                                               | [managerNewAction](examples/managerNewAction)                           | Vue      |
| **Submission wizard**                                                                   |                                                                         |          |
| Add a field to an existing form                                                         | [submissionWizardNewField](examples/submissionWizardNewField)           | PHP      |
| Make an existing field required                                                         | [submissionWizardRequiredField](examples/submissionWizardRequiredField) | PHP      |
| Add a section of my own to a step                                                       | [submissionWizardNewSection](examples/submissionWizardNewSection)       | PHP, Vue |
| **Vue component basics**                                                                |                                                                         |          |
| Translate texts, fetch data, use components of the ui-library, open dialogs, add styles | [componentBasics](examples/componentBasics)                             | Vue      |

If you are new to this, start with [settingsNewTab](examples/settingsNewTab) and [componentBasics](examples/componentBasics).

## Find a technique

| Technique                                                       | Where to look                                                                                                                                                                                             |
| --------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Getting a component to a page**                               |                                                                                                                                                                                                           |
| Use a component in a Smarty template                            | [settingsNewTab](examples/settingsNewTab)                                                                                                                                                                 |
| Add a component through a store of the page                     | [workflowNewContent](examples/workflowNewContent), [managerNewColumn](examples/managerNewColumn)                                                                                                          |
| Add a component through the data that PHP prepares for the page | [submissionWizardNewSection](examples/submissionWizardNewSection)                                                                                                                                         |
| Pass data from PHP to a component                               | [settingsNewTab](examples/settingsNewTab), [submissionWizardNewSection](examples/submissionWizardNewSection)                                                                                              |
| **Writing a Vue component**                                     |                                                                                                                                                                                                           |
| Translate texts, with parameters                                | [componentBasics](examples/componentBasics), `BuiBasicsTranslation.vue`                                                                                                                                   |
| Fetch data from the API                                         | [componentBasics](examples/componentBasics), `BuiBasicsFetch.vue`                                                                                                                                         |
| Use components of the ui-library                                | A list in [componentBasics](examples/componentBasics), a table in [workflowNewMenuItem](examples/workflowNewMenuItem)                                                                                     |
| Open a dialog or a side modal                                   | [componentBasics](examples/componentBasics), `BuiBasicsModals.vue`; from an action in [managerNewAction](examples/managerNewAction)                                                                       |
| Style with the CSS variables of the application                 | [componentBasics](examples/componentBasics), `BuiBasicsStyling.vue`                                                                                                                                       |
| Save data through the API                                       | [submissionWizardNewSection](examples/submissionWizardNewSection), `BuiSubmissionWizardExample.vue`                                                                                                       |
| Show the errors of the submission wizard                        | [submissionWizardNewSection](examples/submissionWizardNewSection)                                                                                                                                         |
| **Stores**                                                      |                                                                                                                                                                                                           |
| Change what a function of a store returns                       | [workflowNewMenuItem](examples/workflowNewMenuItem), [managerNewAction](examples/managerNewAction)                                                                                                        |
| Keep data of the plugin on a store                              | [managerNewColumn](examples/managerNewColumn)                                                                                                                                                             |
| Use another store of the page                                   | [managerNewAction](examples/managerNewAction)                                                                                                                                                             |
| **Forms**                                                       |                                                                                                                                                                                                           |
| Show a form created in PHP                                      | [settingsNewTab](examples/settingsNewTab)                                                                                                                                                                 |
| Add a field to a form of the application                        | [submissionWizardNewField](examples/submissionWizardNewField)                                                                                                                                             |
| Make a field of a form of the application required              | [submissionWizardRequiredField](examples/submissionWizardRequiredField)                                                                                                                                   |
| **Server side**                                                 |                                                                                                                                                                                                           |
| Add an API endpoint                                             | [managerNewColumn](examples/managerNewColumn)                                                                                                                                                             |
| Store a new property of a publication or a submission           | [submissionWizardNewField](examples/submissionWizardNewField), [submissionWizardNewSection](examples/submissionWizardNewSection)                                                                          |
| Validate on the server                                          | [submissionWizardNewField](examples/submissionWizardNewField), [submissionWizardRequiredField](examples/submissionWizardRequiredField), [submissionWizardNewSection](examples/submissionWizardNewSection) |

## How the examples are put together

All examples are active at once when the plugin is enabled.

| Where                        | What is there                                                                                  |
| ---------------------------- | ---------------------------------------------------------------------------------------------- |
| `examples/<name>/`           | Everything of one example: its PHP class, Vue components, texts and README                     |
| `BackendUiExamplePlugin.php` | Loads the JavaScript and CSS build, and has one line for each example with a PHP part          |
| `resources/js/main.js`       | The entry point of the build, with one import for each example with a Vue part                 |
| `templates/<name>/`          | The Smarty templates of the examples, the application looks for the templates of a plugin here |
| `public/build/`              | The build, run `npm install` and `npm run build` after changing JavaScript or Vue files        |

Each example keeps its texts in its own `locale` folder only to have everything in one place, `BackendUiExamplePlugin::addExampleLocales()` registers these folders. In your plugin put the texts to the `locale` folder of the plugin, which is loaded without any code.

## Requirements of the examples

Two examples rely on a change of the application that is not in a release yet, see their READMEs. Everything else works without it.

- [submissionWizardNewField](examples/submissionWizardNewField) needs it to show the field in the review step.
- [submissionWizardNewSection](examples/submissionWizardNewSection) needs it to show the error of the section.

## Check list to set up build step in your plugin

The tooling follows what the official Vue scaffolding ([create-vue](https://github.com/vuejs/create-vue)) generates: Vite 8 for building, ESLint (flat config) for linting and Prettier for formatting.

- Install vite@8 and the vue plugin - `npm install --save-dev vite@8 @vitejs/plugin-vue`
- Copy over the `i18nExtractKeys.vite.js` to make easy to use translation in the vue.js components
- Copy over `vite.config.js`, adjust if necessary
- Copy over relevant `scripts`, `devDependencies` and `engines` from the `package.json` to your package.json
  - `npm run build` - production build
  - `npm run dev` - rebuild on every change
  - `npm run lint` - eslint with auto fixes
  - `npm run format` - prettier
- Linting and formatting are optional, but if you want them copy over `eslint.config.js`, `.prettierrc.json` and `.prettierignore` as well. Keep the `.prettierrc.json` even if empty - it stops Prettier from picking up the config of the OJS/OMP/OPS installation your plugin lives in.
- Create `resources/js/main.js`, which will be entry point to register your components
- Check out `addJavaScriptAndStyles` function in `BackendUiExamplePlugin.php` to see how to register the new JS and CSS file.

Node.js `^20.19.0 || ^22.13.0 || >=24.0.0` is required (see `engines` in `package.json`).

Also check out generic plugin template https://github.com/pkp/pluginTemplate to see how the cypress test can be written to automatically test your plugin.
