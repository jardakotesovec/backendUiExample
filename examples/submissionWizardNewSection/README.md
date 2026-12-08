# Example: add a section of your own to the submission wizard

Shows how a plugin can add a section to a step of the submission wizard that is rendered by its own Vue component, and a block for it in the review step. Use it when what you need from the author is more than a form field.

![The section added to the Upload Files step](screenshot.png)

## Where to see it

Start a new submission as an author.

| Where             | What to look for                                         |
| ----------------- | -------------------------------------------------------- |
| Upload Files step | The "Custom section" below the files                     |
| Review step       | The "Custom section" block after the blocks of the steps |

## Files

| File                                    | What it does                                                  |
| --------------------------------------- | ------------------------------------------------------------- |
| `SubmissionWizardNewSectionExample.php` | Adds the section to the step and the block to the review step |
| `BuiSubmissionWizardExample.vue`        | The component of the section                                  |
| `BuiSubmissionWizardReviewExample.vue`  | The component of the block in the review step                 |
| `index.js`                              | Registers both components under a name                        |
| `locale/en/locale.po`                   | The texts                                                     |

The example is wired in with one line in `BackendUiExamplePlugin::register()` and one import in `resources/js/main.js`.

## Hook used

| Hook                       | Used for                                                |
| -------------------------- | ------------------------------------------------------- |
| `TemplateManager::display` | Change the steps of the wizard before the page is shown |

## Good to know

- **The steps and their sections are data** that the application prepares in PHP and passes to the page. The plugin adds to it: a section with a `component` is rendered by that component, with the given `props`. The same goes for the blocks of the review step in `reviewSteps`.
- **To use another step** change `SubmissionWizardNewSectionExample::STEP_ID`. To add a step of your own, add it to `steps` with its sections.
- **The components only show a text.** What the section collects, where it is saved and how the review step shows it is up to your plugin, the components can use everything from the [componentBasics](../componentBasics) example.
- **To block the submission** while something is missing in the section, add an error in the `Submission::validateSubmit` hook, as the [submissionWizardNewField](../submissionWizardNewField) example does.
- **For a single field** you do not need a component, see the [submissionWizardNewField](../submissionWizardNewField) example.
