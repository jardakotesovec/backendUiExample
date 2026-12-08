# Example: add a new field to the submission wizard

Shows how a plugin can add its own field to the submission, without changing the application. The field is called "Custom Statement" here and is required.

![The field in the Details step](screenshot.png)

## Where to see it

Start a new submission as an author.

| Where                                             | What to look for                                                  |
| ------------------------------------------------- | ----------------------------------------------------------------- |
| Details step                                      | The "Custom Statement" field after the abstract                   |
| Review step                                       | The field in the "Details" panel, with an error while it is empty |
| Workflow of a submitted article, Title & Abstract | The same field, so that editors can change it                     |

## Files

| File                                  | What it does                                                              |
| ------------------------------------- | ------------------------------------------------------------------------- |
| `SubmissionWizardNewFieldExample.php` | The whole example: storage, form field, validation on submit, review step |
| `locale/en/locale.po`                 | The label and the description of the field                                |

The example is wired in with one line in `BackendUiExamplePlugin::register()`. It is PHP only: it has no Vue components and nothing in the JavaScript build of the plugin.

## Hooks used

| Hook                                                   | Used for                                                 |
| ------------------------------------------------------ | -------------------------------------------------------- |
| `Schema::get::publication`                             | Add the field as a property of the publication           |
| `Form::config::before`                                 | Add the field to the Title & Abstract form               |
| `Submission::validateSubmit`                           | Block the submission while the field is empty            |
| `Template::SubmissionWizard::Section::Review::Details` | Show the field in the "Details" panel of the review step |

## Good to know

- **Adapt the field** with `SubmissionWizardNewFieldExample::PROP` and the locale file. Pick a property name that the application is unlikely to add itself later. For another field, repeat the four steps of the class.
- **To make the field optional**, remove `isRequired` from the form field and the `Submission::validateSubmit` hook.
- **Required is enforced on submit, not on save.** The forms of the wizard save automatically while they are incomplete. `isRequired` on the form field only shows the required mark there. The error from `Submission::validateSubmit` is keyed by the name of the field, so the wizard shows it on the field and in the review step.
- **The field in the review step needs a change in pkp-lib that is not in a release yet.** The hook has to pass the language of the panel, see [pkp/pkp-lib#13994](https://github.com/pkp/pkp-lib/pull/13994) for `main` and [pkp/pkp-lib#14000](https://github.com/pkp/pkp-lib/pull/14000) for 3.5. Without it the field is not shown in the review step, everything else works.
- **A field description can contain a link.** It is sanitised HTML, see the description of the field in the locale file. The URL there is a placeholder.
- **A field added to a form needs the `groupId` of its neighbours**, when the form has groups. Without it the field is not shown.
- **The field is not anonymised.** It is returned with the publication like the title. With anonymous review, keep in mind what authors may reveal in it.
- **The value is stored only.** It is not shown on the article page or exported, e.g. to JATS.
