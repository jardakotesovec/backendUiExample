# Example: add a section of your own to the submission wizard

Shows how a plugin can add a section to a step of the submission wizard that is rendered by its own Vue component, and a block for it in the review step. The section here asks the author for a confirmation, which is required to submit. Use it when what you need from the author is more than a form field.

![The section in the Upload Files step, with its error](screenshot.png)

## Where to see it

Start a new submission as an author.

| Where                                               | What to look for                                                                                     |
| --------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| Upload Files step                                   | The "Custom section" below the files, with a checkbox                                                |
| Review step                                         | The "Custom section" block after the blocks of the steps, with an error until the checkbox is ticked |
| Upload Files step, after the review step was opened | The same error below the checkbox                                                                    |

## Files

| File                                    | What it does                                                                            |
| --------------------------------------- | --------------------------------------------------------------------------------------- |
| `SubmissionWizardNewSectionExample.php` | Storage, the section and its review block, validation on submit                         |
| `BuiSubmissionWizardExample.vue`        | The component of the section: saves the confirmation, shows the error                   |
| `BuiSubmissionWizardReviewExample.vue`  | The component of the block in the review step: shows the error, or that it is confirmed |
| `sectionErrors.js`                      | Takes the errors of the section from the wizard, for both components                    |
| `index.js`                              | Registers both components under a name                                                  |
| `locale/en/locale.po`                   | The texts                                                                               |

The example is wired in with one line in `BackendUiExamplePlugin::register()` and one import in `resources/js/main.js`.

## Hooks and events used

| Hook or event                                        | Used for                                                                    |
| ---------------------------------------------------- | --------------------------------------------------------------------------- |
| `Schema::get::submission`                            | Add what the section saves as a property of the submission                  |
| `TemplateManager::display`                           | Add the section and the review block to the wizard before the page is shown |
| `Submission::validateSubmit`                         | Block the submission until the author has confirmed                         |
| `submission:submit:errors` (event of `pkp.eventBus`) | Get the errors of the submission in the components                          |

## Good to know

- **The steps and their sections are data** that the application prepares in PHP and passes to the page. The plugin adds to it: a section with a `component` is rendered by that component, with the given `props`. The same goes for the blocks of the review step in `reviewSteps`.
- **The wizard does not show the error of a section of a plugin.** It shows the errors it knows a place for, which are the fields of its forms and its own panels. For any other error the review step only says that there are problems. That is why the components take the errors from the `submission:submit:errors` event and show them themselves, see `sectionErrors.js`. With [pkp/pkp-lib#13994](https://github.com/pkp/pkp-lib/pull/13994) (for 3.5 [pkp/pkp-lib#14000](https://github.com/pkp/pkp-lib/pull/14000)) the wizard passes the errors to the components as the `errors` prop, and `sectionErrors.js` will not be needed once that is released.
- **To use another step** change `SubmissionWizardNewSectionExample::STEP_ID`. To add a step of your own, add it to `steps` with its sections.
- **For a single field** you do not need a component, see the [submissionWizardNewField](../submissionWizardNewField) example.
