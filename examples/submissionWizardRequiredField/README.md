# Example: make fields of the submission wizard required

Shows how a plugin can require fields that are optional in the application. Here each contributor of a submission needs at least one affiliation and one CRediT role.

![The required fields in the contributor form](screenshot.png)

## Where to see it

Start a new submission as an author.

| Where                                        | What to look for                                                                                  |
| -------------------------------------------- | ------------------------------------------------------------------------------------------------- |
| Contributors step, add or edit a contributor | The required mark on Affiliations and CRediT roles, the form refuses to save while they are empty |
| Review step                                  | An error in the "Contributors" panel for each contributor without an affiliation or a CRediT role |

## Files

| File                                       | What it does                                                  |
| ------------------------------------------ | ------------------------------------------------------------- |
| `SubmissionWizardRequiredFieldExample.php` | The whole example: form, API validation, validation on submit |
| `locale/en/locale.po`                      | The error messages                                            |

The example is wired in with one line in `BackendUiExamplePlugin::register()`. It is PHP only: it has no Vue components and nothing in the JavaScript build of the plugin.

## Hooks used

| Hook                         | Used for                                                      |
| ---------------------------- | ------------------------------------------------------------- |
| `Form::config::before`       | Mark the fields as required in the contributor form           |
| `Author::validate`           | Refuse to save a contributor through the API                  |
| `Submission::validateSubmit` | Block the submission, the errors are shown in the review step |

## Good to know

- **Three places, each for a reason.** The form check runs in the browser and tells the author early. The API check is the one that can be trusted. The check on submit catches contributors that were not saved through the form, such as the submitting author, who is added from the user profile.
- **Anonymous contributors are left out on purpose.** The affiliations field is not shown for them. The CRediT roles field is, see `getContributorTypes()` to require a role from them too.
- **Adapt the fields** in `SubmissionWizardRequiredFieldExample::REQUIRED_FIELDS`, and the messages in the locale file.
- **The required mark and the error of the affiliations and CRediT roles fields need a change in the UI library that is not in a release yet.** See [pkp/ui-library#1080](https://github.com/pkp/ui-library/pull/1080). Without it the form still refuses to save, but does not show why.
