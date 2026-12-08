<?php

/**
 * @file examples/submissionWizardRequiredField/SubmissionWizardRequiredFieldExample.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Example: make a field of the submission wizard required.
 *
 * Makes the bio statement of the contributors required, which is optional in the application.
 */

namespace APP\plugins\generic\backendUiExample\examples\submissionWizardRequiredField;

use APP\author\Author;
use APP\submission\Submission;
use PKP\components\forms\FormComponent;
use PKP\components\forms\publication\ContributorForm;
use PKP\plugins\Hook;
use PKP\plugins\Plugin;

class SubmissionWizardRequiredFieldExample
{
    /**
     * The field of the contributor form to require. It is a multilingual field.
     */
    public const FIELD = 'biography';

    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        Hook::add('Form::config::before', $this->addToContributorForm(...));
        Hook::add('Author::validate', $this->validateContributor(...));
        Hook::add('Submission::validateSubmit', $this->validateSubmit(...));
    }

    /**
     * 1. Form: mark the field as required.
     *
     * The form then shows the required mark, and refuses to save while the field is empty.
     * A field that the form does not show for a contributor is not checked.
     */
    public function addToContributorForm(string $hookName, FormComponent $form): bool
    {
        if (!$form instanceof ContributorForm) {
            return Hook::CONTINUE;
        }

        $field = $form->getField(self::FIELD);
        if ($field) {
            $field->isRequired = true;
        }

        return Hook::CONTINUE;
    }

    /**
     * 2. API: refuse to save a contributor without the field.
     *
     * The form already checks this in the browser, this is the check that can be trusted.
     * When a contributor is edited, only the changed properties may be sent,
     * so fall back to what the contributor already has.
     */
    public function validateContributor(string $hookName, array $args): bool
    {
        $errors = &$args[0]; /** @var array $errors */
        $author = $args[1]; /** @var ?Author $author */
        $props = $args[2]; /** @var array $props */
        $primaryLocale = $args[4]; /** @var string $primaryLocale The language of the submission */

        if (!$this->isAskedFor($props['contributorType'] ?? $author?->getData('contributorType'))) {
            return Hook::CONTINUE;
        }

        $value = array_key_exists(self::FIELD, $props) ? $props[self::FIELD] : $author?->getData(self::FIELD);

        // As for the required fields of the application, a multilingual field
        // has to be filled in the language of the submission
        if (empty($value[$primaryLocale]) && empty($errors[self::FIELD])) {
            $errors[self::FIELD] = [$primaryLocale => [__('validator.required')]];
        }

        return Hook::CONTINUE;
    }

    /**
     * 3. Submit: check the contributors that were not saved through the form.
     *
     * The submitting author is added as a contributor from the user profile when the
     * submission is started, without going through the validation above.
     */
    public function validateSubmit(string $hookName, array $args): bool
    {
        $errors = &$args[0]; /** @var array $errors */
        $submission = $args[1]; /** @var Submission $submission */

        foreach ($submission->getCurrentPublication()->getData('authors') as $author) {
            /** @var Author $author */
            if (!$this->isAskedFor($author->getData('contributorType'))) {
                continue;
            }
            if (!$author->getData(self::FIELD, $submission->getData('locale'))) {
                // The review step lists everything in `contributors` above the contributor names
                $errors['contributors'][] = __(
                    'plugins.generic.backendUiExample.submissionWizardRequiredField.contributorMissing',
                    ['name' => $author->getFullName()]
                );
            }
        }

        return Hook::CONTINUE;
    }

    /**
     * Whether the form asks a contributor of the given type for the field.
     *
     * Since 3.6 a contributor is a person, an organization or anonymous, and the
     * bio statement is not shown for anonymous contributors. Before 3.6 the
     * contributors have no type and the field is shown for everyone.
     */
    protected function isAskedFor(?string $contributorType): bool
    {
        return $contributorType !== 'ANONYMOUS';
    }
}
