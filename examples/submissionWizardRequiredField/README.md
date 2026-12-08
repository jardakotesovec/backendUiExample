# Example: make a field of the submission wizard required

Shows how a plugin can require a field that is optional in the application. Here each contributor of a submission needs a bio statement.

![The required field in the contributor form](screenshot.png)

## Where to see it

Start a new submission as an author.

| Where                                        | What to look for                                                                  |
| -------------------------------------------- | --------------------------------------------------------------------------------- |
| Contributors step, add or edit a contributor | The required mark on "Bio Statement", the form refuses to save while it is empty  |
| Review step                                  | An error in the "Contributors" panel for each contributor without a bio statement |

## Files

| File                                       | What it does                                                  |
| ------------------------------------------ | ------------------------------------------------------------- |
| `SubmissionWizardRequiredFieldExample.php` | The whole example: form, API validation, validation on submit |
| `locale/en/locale.po`                      | The message of the review step                                |

The example is wired in with one line in `BackendUiExamplePlugin::register()`. It is PHP only: it has no Vue components and nothing in the JavaScript build of the plugin.

## Hooks used

| Hook                         | Used for                                                      |
| ---------------------------- | ------------------------------------------------------------- |
| `Form::config::before`       | Mark the field as required in the contributor form            |
| `Author::validate`           | Refuse to save a contributor through the API                  |
| `Submission::validateSubmit` | Block the submission, the errors are shown in the review step |

## Good to know

- **Three places, each for a reason.** The form check runs in the browser and tells the author early. The API check is the one that can be trusted. The check on submit catches contributors that were not saved through the form, such as the submitting author, who is added from the user profile.
- **To require another field** change `SubmissionWizardRequiredFieldExample::FIELD` and the message in the locale file. The bio statement is multilingual, so the checks ask for it in the language of the submission. For a field that is not multilingual check the value itself.
- **Anonymous contributors are left out**, the form does not show the bio statement for them. They exist since 3.6, see `isAskedFor()`.
- **A field of another form** is made required in the same way: `isRequired` on the field in `Form::config::before`, and a check on the server. For the forms of the wizard steps the check on the server is `Submission::validateSubmit` only, because they are saved while they are incomplete, see the [submissionWizardNewField](../submissionWizardNewField) example.
- **The affiliations and CRediT roles fields** of the contributor form do not show the required mark and the error yet, the form just refuses to save. That is fixed in [pkp/ui-library#1080](https://github.com/pkp/ui-library/pull/1080).
