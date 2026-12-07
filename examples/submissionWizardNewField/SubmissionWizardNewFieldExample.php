<?php

/**
 * @file examples/submissionWizardNewField/SubmissionWizardNewFieldExample.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Example: add a new field to the submission wizard.
 *
 * The field is a property of the publication. It is shown under "Details"
 * in the submission wizard and in the Title & Abstract form of the workflow.
 */

namespace APP\plugins\generic\backendUiExample\examples\submissionWizardNewField;

use APP\submission\Submission;
use APP\template\TemplateManager;
use PKP\components\forms\FieldRichTextarea;
use PKP\components\forms\FormComponent;
use PKP\components\forms\publication\TitleAbstractForm;
use PKP\facades\Locale;
use PKP\plugins\Hook;
use PKP\plugins\Plugin;

class SubmissionWizardNewFieldExample
{
    /**
     * The name of the publication property.
     *
     * Pick a name that the application is unlikely to add itself later.
     */
    public const PROP = 'customStatement';

    /**
     * The prefix of the locale keys of the field, see `.label` and `.description` in the locale file.
     */
    public const LOCALE_KEY = 'plugins.generic.backendUiExample.submissionWizardNewField.customStatement';

    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        // This example keeps its own locale file next to its code
        Locale::registerPath($this->plugin->getPluginPath() . '/examples/submissionWizardNewField/locale');

        Hook::add('Schema::get::publication', $this->addToPublicationSchema(...));
        Hook::add('Form::config::before', $this->addToDetailsForm(...));
        Hook::add('Submission::validateSubmit', $this->validateSubmit(...));
        Hook::add('Template::SubmissionWizard::Section::Review::Details', $this->addToReviewStep(...));
    }

    /**
     * 1. Storage: declare the new property in the publication schema.
     *
     * That is all that is needed to accept it in the publication API,
     * save it in `publication_settings` and return it with the publication.
     */
    public function addToPublicationSchema(string $hookName, array $args): bool
    {
        $schema = $args[0]; /** @var \stdClass $schema */

        $schema->properties->{self::PROP} = (object) [
            'type' => 'string',
            'multilingual' => true,
            'validation' => ['nullable'],
        ];

        return Hook::CONTINUE;
    }

    /**
     * 2. Input: add the field to the Title & Abstract form, after the abstract.
     *
     * The same form is used for the "Details" step of the submission wizard
     * and in the workflow, so the field can be edited in both places.
     */
    public function addToDetailsForm(string $hookName, FormComponent $form): bool
    {
        if (!$form instanceof TitleAbstractForm) {
            return Hook::CONTINUE;
        }

        $form->addField(new FieldRichTextarea(self::PROP, [
            'label' => __(self::LOCALE_KEY . '.label'),
            // A description can contain HTML, such as a link, see the locale file
            'description' => __(self::LOCALE_KEY . '.description'),
            // A field without a group is not shown, once the form has groups
            'groupId' => $form->getField('abstract')?->groupId,
            'isMultilingual' => true,
            'isRequired' => true,
            'value' => $form->publication->getData(self::PROP),
        ]), [FIELD_POSITION_AFTER, 'abstract']);

        return Hook::CONTINUE;
    }

    /**
     * 3. Validation: block the submission until the field is filled in.
     *
     * The wizard autosaves incomplete forms, so required fields are only
     * enforced here, when the author reaches the review step and on submit.
     * An error keyed by the field name is shown next to the field and in the review step.
     */
    public function validateSubmit(string $hookName, array $args): bool
    {
        $errors = &$args[0]; /** @var array $errors */
        $submission = $args[1]; /** @var Submission $submission */

        $locale = $submission->getData('locale');

        // The same check as the application does for the abstract
        if (!$submission->getCurrentPublication()->getData(self::PROP, $locale)) {
            $errors[self::PROP] = [$locale => [__('validator.required')]];
        }

        return Hook::CONTINUE;
    }

    /**
     * 4. Review: show the field in the "Details" panel of the review step.
     *
     * The panel is shown once for each language of the submission. The hook is called
     * inside of it, and the template is the one that core uses for its own fields.
     */
    public function addToReviewStep(string $hookName, array $args): bool
    {
        $params = $args[0];
        $templateMgr = $args[1]; /** @var TemplateManager $templateMgr */
        $output = &$args[2];

        // The language of the panel is passed to the hook since pkp/pkp-lib#13993
        if (!isset($params['locale'])) {
            return Hook::CONTINUE;
        }

        $templateMgr->assign([
            'prop' => self::PROP,
            'inLocale' => $params['locale'],
            'name' => __(self::LOCALE_KEY . '.label'),
            'type' => 'html',
        ]);
        $output .= $templateMgr->fetch('submission/review-publication-field.tpl');

        return Hook::CONTINUE;
    }
}
