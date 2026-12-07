# Example: customise the submission wizard

Shows how a plugin can ask authors for more during submission, without changing the application:

- **A new required field** under "Details", called "Custom Statement" here.
- **Required affiliations and CRediT roles** for each contributor.

## Where to see it

Start a new submission as an author.

| Where                                             | What to look for                                                                                  |
| ------------------------------------------------- | ------------------------------------------------------------------------------------------------- |
| Details step                                      | The "Custom Statement" field after the abstract                                                   |
| Contributors step, add or edit a contributor      | The required mark on Affiliations and CRediT roles, the form refuses to save while they are empty |
| Review step                                       | The field in the "Details" panel, and the errors for a missing statement, affiliation or role     |
| Workflow of a submitted article, Title & Abstract | The same field, so that editors can change it                                                     |

## Files

| File                            | What it does                                                                |
| ------------------------------- | --------------------------------------------------------------------------- |
| `SubmissionFormExample.php`     | Entry point. Registers the locale file and the two parts below              |
| `CustomPublicationField.php`    | The new field: storage, form field, validation on submit, review step       |
| `RequiredContributorFields.php` | The required contributor fields: form, API validation, validation on submit |
| `locale/en/locale.po`           | All texts of this example                                                   |

The example is wired in with one line in `BackendUiExamplePlugin::register()`. It is PHP only: it has no Vue components and nothing in the JavaScript build of the plugin.

## Hooks used

| Hook                                                   | Used for                                                  |
| ------------------------------------------------------ | --------------------------------------------------------- |
| `Schema::get::publication`                             | Add the field as a property of the publication            |
| `Form::config::before`                                 | Add fields to a form, or change its fields                |
| `Submission::validateSubmit`                           | Block the submission, errors are shown in the review step |
| `Author::validate`                                     | Refuse to save a contributor through the API              |
| `Template::SubmissionWizard::Section::Review::Details` | Add items to the "Details" panel of the review step       |

## Good to know

- **The field in the review step needs a change in pkp-lib that is not in a release yet.** The hook has to pass the language of the panel, see [pkp/pkp-lib#13994](https://github.com/pkp/pkp-lib/pull/13994). Without it the field is not shown in the review step, everything else works.
- **Adapt the field** with `CustomPublicationField::PROP` and the locale file. Pick a property name that the application is unlikely to add itself later. For another field, repeat the four steps of the class.
- **A field description can contain a link.** It is sanitised HTML, see the description of the field in the locale file. The URL there is a placeholder.
- **A field added to a form needs the `groupId` of its neighbours**, when the form has groups. Without it the field is not shown.
- **The field is not anonymised.** It is returned with the publication like the title. With anonymous review, keep in mind what authors may reveal in it.
- **The value is stored only.** It is not shown on the article page or exported, e.g. to JATS.
- **Anonymous contributors are skipped**, they have no affiliations.
- **The required mark and the error of the affiliations and CRediT roles fields need a change in the UI library that is not in a release yet.** See [pkp/ui-library#1080](https://github.com/pkp/ui-library/pull/1080). Without it the form still refuses to save, but does not show why.
