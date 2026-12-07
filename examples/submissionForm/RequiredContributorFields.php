<?php

/**
 * @file examples/submissionForm/RequiredContributorFields.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Makes fields of the contributor form required, which are optional in the core:
 *  the affiliations and the CRediT roles.
 */

namespace APP\plugins\generic\backendUiExample\examples\submissionForm;

use APP\author\Author;
use APP\submission\Submission;
use PKP\author\contributorRole\ContributorType;
use PKP\components\forms\FormComponent;
use PKP\components\forms\publication\ContributorForm;
use PKP\plugins\Hook;

class RequiredContributorFields
{
    /**
     * The fields to require: field name => locale key of the message of the API.
     */
    public const REQUIRED_FIELDS = [
        'affiliations' => 'plugins.generic.backendUiExample.submissionForm.affiliationRequired',
        'creditRoles' => 'plugins.generic.backendUiExample.submissionForm.creditRoleRequired',
    ];

    public function register(): void
    {
        Hook::add('Form::config::before', $this->addToContributorForm(...));
        Hook::add('Author::validate', $this->validateContributor(...));
        Hook::add('Submission::validateSubmit', $this->validateSubmit(...));
    }

    /**
     * Anonymous contributors have no affiliations, so nothing is required from them.
     */
    protected function getContributorTypes(): array
    {
        return [ContributorType::PERSON->getName(), ContributorType::ORGANIZATION->getName()];
    }

    /**
     * 1. Form: mark the fields as required.
     *
     * The form then shows the required mark, and refuses to save while the field is empty.
     * The condition makes the field required only for these types of contributors.
     */
    public function addToContributorForm(string $hookName, FormComponent $form): bool
    {
        if (!$form instanceof ContributorForm) {
            return Hook::CONTINUE;
        }

        foreach (array_keys(self::REQUIRED_FIELDS) as $fieldName) {
            $field = $form->getField($fieldName);
            if ($field) {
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
                        "plugins.generic.backendUiExample.submissionForm.contributorMissing.{$fieldName}",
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
