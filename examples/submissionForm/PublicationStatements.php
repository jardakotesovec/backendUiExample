<?php

/**
 * @file examples/submissionForm/PublicationStatements.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Adds required statement fields to the publication, shown under "Details"
 *  in the submission wizard and in the Title & Abstract form of the workflow.
 */

namespace APP\plugins\generic\backendUiExample\examples\submissionForm;

use APP\submission\Submission;
use PKP\components\forms\FieldRichTextarea;
use PKP\components\forms\FormComponent;
use PKP\components\forms\publication\TitleAbstractForm;
use PKP\plugins\Hook;

class PublicationStatements
{
    /**
     * The statements to collect: publication property name => locale key prefix.
     *
     * To add another statement, add a line here and its `.label` and `.description`
     * strings to the locale file.
     */
    public const STATEMENTS = [
        'ethicsConsent' => 'plugins.generic.backendUiExample.submissionForm.ethicsConsent',
        'aiUseDeclaration' => 'plugins.generic.backendUiExample.submissionForm.aiUseDeclaration',
    ];

    public function register(): void
    {
        Hook::add('Schema::get::publication', $this->addToPublicationSchema(...));
        Hook::add('Form::config::before', $this->addToDetailsForm(...));
        Hook::add('Submission::validateSubmit', $this->validateSubmit(...));
        Hook::add('Template::SubmissionWizard::Section::Review::Details', $this->addToReviewStep(...));
    }

    /**
     * 1. Storage: declare the new properties in the publication schema.
     *
     * That is all that is needed to accept them in the publication API,
     * save them in `publication_settings` and return them with the publication.
     */
    public function addToPublicationSchema(string $hookName, array $args): bool
    {
        $schema = $args[0]; /** @var \stdClass $schema */

        foreach (array_keys(self::STATEMENTS) as $prop) {
            $schema->properties->{$prop} = (object) [
                'type' => 'string',
                'multilingual' => true,
                'validation' => ['nullable'],
            ];
        }

        return Hook::CONTINUE;
    }

    /**
     * 2. Input: add a field for each statement to the Title & Abstract form.
     *
     * The same form is used for the "Details" step of the submission wizard
     * and in the workflow, so the statements can be edited in both places.
     */
    public function addToDetailsForm(string $hookName, FormComponent $form): bool
    {
        if (!$form instanceof TitleAbstractForm) {
            return Hook::CONTINUE;
        }

        // Add them in reverse, so that they end up in the declared order after the abstract
        foreach (array_reverse(self::STATEMENTS) as $prop => $localeKey) {
            $form->addField(new FieldRichTextarea($prop, [
                'label' => __("{$localeKey}.label"),
                // A description can contain HTML, such as a link, see the locale file
                'description' => __("{$localeKey}.description"),
                // A field without a group is not shown, once the form has groups
                'groupId' => $form->getField('abstract')?->groupId,
                'isMultilingual' => true,
                'isRequired' => true,
                'value' => $form->publication->getData($prop),
            ]), [FIELD_POSITION_AFTER, 'abstract']);
        }

        return Hook::CONTINUE;
    }

    /**
     * 3. Validation: block the submission until each statement is filled in.
     *
     * The wizard autosaves incomplete forms, so required fields are only
     * enforced here, when the author reaches the review step and on submit.
     * Errors keyed by the field name are shown next to the field and in the review step.
     */
    public function validateSubmit(string $hookName, array $args): bool
    {
        $errors = &$args[0]; /** @var array $errors */
        $submission = $args[1]; /** @var Submission $submission */

        $locale = $submission->getData('locale');
        $publication = $submission->getCurrentPublication();

        foreach (array_keys(self::STATEMENTS) as $prop) {
            // The rich text editor can leave empty markup behind, e.g. <p></p>
            $text = trim(strip_tags((string) $publication->getData($prop, $locale)));
            if ($text === '') {
                $errors[$prop] = [$locale => [__('validator.required')]];
            }
        }

        return Hook::CONTINUE;
    }

    /**
     * 4. Review: show the statements in the "Details" panel of the review step
     *
     * The panel is shown once for each language of the submission. The hook is called
     * inside of it, and the template is the one that core uses for its own fields.
     */
    public function addToReviewStep(string $hookName, array $args): bool
    {
        $params = $args[0];
        $output = &$args[2];

        // The language of the panel is passed to the hook since pkp/pkp-lib#13993
        if (!isset($params['locale'])) {
            return Hook::CONTINUE;
        }

        foreach (self::STATEMENTS as $prop => $localeKey) {
            $output .= view('submission.review-publication-field', [
                'prop' => $prop,
                'inLocale' => $params['locale'],
                'name' => __("{$localeKey}.label"),
                'type' => 'html',
            ])->render();
        }

        return Hook::CONTINUE;
    }
}
