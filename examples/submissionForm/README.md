# Example: customise the submission wizard

Shows how a plugin can ask authors for more during submission, without changing the application:

- **Two new required statements** under "Details": "Ethics and Consent" and "Declaration of AI Use".
- **Required affiliations and CRediT roles** for each contributor.

## Where to see it

Start a new submission as an author.

| Where                                             | What to look for                                                                                     |
| ------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| Details step                                      | The two statement fields after the abstract                                                          |
| Contributors step, add or edit a contributor      | The required mark on Affiliations and CRediT roles, the form refuses to save while they are empty    |
| Review step                                       | The statements in the "Details" panel, and the errors for missing statements, affiliations and roles |
| Workflow of a submitted article, Title & Abstract | The two statement fields, so that editors can change them                                            |

## Files

| File                            | What it does                                                                |
| ------------------------------- | --------------------------------------------------------------------------- |
| `SubmissionFormExample.php`     | Entry point. Registers the locale file and the two parts below              |
| `PublicationStatements.php`     | The statements: storage, form fields, validation on submit, review step     |
| `RequiredContributorFields.php` | The required contributor fields: form, API validation, validation on submit |
| `locale/en/locale.po`           | All texts of this example                                                   |

The example is wired in with one line in `BackendUiExamplePlugin::register()`. It is PHP only: it has no Vue components and nothing in the JavaScript build of the plugin.

## Hooks used

| Hook                                                   | Used for                                                  |
| ------------------------------------------------------ | --------------------------------------------------------- |
| `Schema::get::publication`                             | Add the statements as properties of the publication       |
| `Form::config::before`                                 | Add fields to a form, or change its fields                |
| `Submission::validateSubmit`                           | Block the submission, errors are shown in the review step |
| `Author::validate`                                     | Refuse to save a contributor through the API              |
| `Template::SubmissionWizard::Section::Review::Details` | Add items to the "Details" panel of the review step       |

## Good to know

- **The statements in the review step need a change in pkp-lib that is not in a release yet.** The hook has to pass the language of the panel, see [pkp/pkp-lib#13994](https://github.com/pkp/pkp-lib/pull/13994). Without it the statements are not shown in the review step, everything else works.
- **Adapt the statements** in `PublicationStatements::STATEMENTS` and the locale file. Pick property names that the application is unlikely to add itself later.
- **A field description can contain a link.** It is sanitised HTML, see the two statement descriptions in the locale file. The URLs there are placeholders.
- **A field added to a form needs the `groupId` of its neighbours**, when the form has groups. Without it the field is not shown.
- **The statements are not anonymised.** They are returned with the publication like the title. With anonymous review, an ethics statement can reveal the institution of the authors.
- **The statements are stored only.** They are not shown on the article page or exported, e.g. to JATS.
- **Anonymous contributors are skipped**, they have no affiliations.
- **The required mark and the error of the affiliations and CRediT roles fields need a change in the UI library that is not in a release yet.** See [pkp/ui-library#1080](https://github.com/pkp/ui-library/pull/1080). Without it the form still refuses to save, but does not show why.
