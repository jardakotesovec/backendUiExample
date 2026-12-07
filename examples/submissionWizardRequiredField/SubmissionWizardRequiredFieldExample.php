<?php

/**
 * @file examples/submissionWizardRequiredField/SubmissionWizardRequiredFieldExample.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Example: make fields of the submission wizard required.
 *
 * Makes two fields of the contributor form required, which are optional in the core:
 * the affiliations and the CRediT roles.
 */

namespace APP\plugins\generic\backendUiExample\examples\submissionWizardRequiredField;

use APP\author\Author;
use APP\submission\Submission;
use PKP\author\contributorRole\ContributorType;
use PKP\components\forms\FormComponent;
use PKP\components\forms\publication\ContributorForm;
use PKP\facades\Locale;
use PKP\plugins\Hook;
use PKP\plugins\Plugin;

class SubmissionWizardRequiredFieldExample
{
    /**
     * The fields to require: field name => locale key of the message of the API.
     */
    public const REQUIRED_FIELDS = [
        'affiliations' => 'plugins.generic.backendUiExample.submissionWizardRequiredField.affiliationRequired',
        'creditRoles' => 'plugins.generic.backendUiExample.submissionWizardRequiredField.creditRoleRequired',
    ];

    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        // This example keeps its own locale file next to its code
        Locale::registerPath($this->plugin->getPluginPath() . '/examples/submissionWizardRequiredField/locale');

        Hook::add('Form::config::before', $this->addToContributorForm(...));
        Hook::add('Author::validate', $this->validateContributor(...));
        Hook::add('Submission::validateSubmit', $this->validateSubmit(...));
    }

    /**
     * The types of contributors the fields are required for.
     *
     * Anonymous contributors are left out on purpose, this is a choice of this example:
     * - The affiliations field is not shown for them, so it could not be required anyway.
     * - The CRediT roles field is shown for them. Add ContributorType::ANONYMOUS here
     *   to require a CRediT role from them too.
     */
    protected function getContributorTypes(): array
    {
        return [ContributorType::PERSON->getName(), ContributorType::ORGANIZATION->getName()];
    }

    /**
     * 1. Form: mark the fields as required.
     *
     * The form then shows the required mark, and refuses to save while the field is empty.
     *
     * `isRequired` can be `true`, or a condition as here: the field is required
     * only while the contributor type field has one of the given values.
     * The core uses the same format, e.g. for the country in this form.
     */
    public function addToContributorForm(string $hookName, FormComponent $form): bool
    {
        if (!$form instanceof ContributorForm) {
            return Hook::CONTINUE;
        }

        foreach (array_keys(self::REQUIRED_FIELDS) as $fieldName) {
            $field = $form->getField($fieldName);
            if ($field) {
                // Not just `true`, so that anonymous contributors are not required to have a CRediT role
                $field->isRequired = ['contributorType', $this->getContributorTypes()];
            }
        }

        return Hook::CONTINUE;
    }

    /**
     * 2. API: refuse to save a contributor without the required fields.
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

        $contributorType = $props['contributorType'] ?? $author?->getData('contributorType');
        if (!in_array($contributorType, $this->getContributorTypes())) {
            return Hook::CONTINUE;
        }

        foreach (self::REQUIRED_FIELDS as $fieldName => $localeKey) {
            $value = array_key_exists($fieldName, $props) ? $props[$fieldName] : $author?->getData($fieldName);
            if (!$this->hasItems($value) && empty($errors[$fieldName])) {
                $errors[$fieldName] = [__($localeKey)];
            }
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
            if (!in_array($author->getData('contributorType'), $this->getContributorTypes())) {
                continue;
            }
            foreach (array_keys(self::REQUIRED_FIELDS) as $fieldName) {
                if (!$this->hasItems($author->getData($fieldName))) {
                    // The review step lists everything in `contributors` above the contributor names
                    $errors['contributors'][] = __(
                        "plugins.generic.backendUiExample.submissionWizardRequiredField.contributorMissing.{$fieldName}",
                        ['name' => $author->getFullName()]
                    );
                }
            }
        }

        return Hook::CONTINUE;
    }

    /**
     * Affiliations and CRediT roles are lists, which are an array or a collection
     */
    protected function hasItems(mixed $value): bool
    {
        return is_countable($value) ? count($value) > 0 : !empty($value);
    }
}
