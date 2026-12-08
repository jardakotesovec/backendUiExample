<?php

/**
 * @file examples/submissionWizardNewSection/SubmissionWizardNewSectionExample.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Example: add a section of your own to the submission wizard.
 *
 * The section is a Vue component of the plugin, added to the Upload Files step.
 * It asks the author for a confirmation, which is required to submit.
 * A second component shows the section in the review step.
 */

namespace APP\plugins\generic\backendUiExample\examples\submissionWizardNewSection;

use APP\core\Application;
use APP\submission\Submission;
use APP\template\TemplateManager;
use PKP\plugins\Hook;
use PKP\plugins\Plugin;

class SubmissionWizardNewSectionExample
{
    /**
     * The step to add the section to. The steps of OJS are:
     * files, details, contributors, editors, review
     */
    public const STEP_ID = 'files';

    /**
     * The name of the submission property that the section saves.
     *
     * The errors of the section are reported under the same name.
     */
    public const PROP = 'customConfirmation';

    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        Hook::add('Schema::get::submission', $this->addToSubmissionSchema(...));
        Hook::add('TemplateManager::display', $this->addToSubmissionWizard(...));
        Hook::add('Submission::validateSubmit', $this->validateSubmit(...));
    }

    /**
     * 1. Storage: declare what the section saves as a property of the submission.
     *
     * The component of the section then saves it through the submission API.
     */
    public function addToSubmissionSchema(string $hookName, array $args): bool
    {
        $schema = $args[0]; /** @var \stdClass $schema */

        $schema->properties->{self::PROP} = (object) [
            'type' => 'boolean',
            'validation' => ['nullable'],
        ];

        return Hook::CONTINUE;
    }

    /**
     * 2. The wizard: add the section to a step, and a block to the review step.
     */
    public function addToSubmissionWizard(string $hookName, array $args): bool
    {
        $templateMgr = $args[0]; /** @var TemplateManager $templateMgr */
        $template = $args[1]; /** @var string $template */

        // Only on the page of the submission wizard
        if ($template !== 'submission/wizard.tpl') {
            return Hook::CONTINUE;
        }

        $submission = Application::get()->getRequest()
            ->getRouter()
            ->getHandler()
            ->getAuthorizedContextObject(Application::ASSOC_TYPE_SUBMISSION);

        // The steps were prepared by the application and passed to the page.
        // A section with a `component` is rendered by that component, with the given props.
        $steps = $templateMgr->getState('steps');
        foreach ($steps as &$step) {
            if ($step['id'] === self::STEP_ID) {
                $step['sections'][] = [
                    'id' => 'buiCustom',
                    'name' => __('plugins.generic.backendUiExample.submissionWizardNewSection.name'),
                    'description' => __('plugins.generic.backendUiExample.submissionWizardNewSection.description'),
                    'component' => 'BuiSubmissionWizardExample',
                    'props' => [
                        'submissionId' => $submission->getId(),
                        'confirmed' => (bool) $submission->getData(self::PROP),
                    ],
                ];
            }
        }
        unset($step);
        $templateMgr->setState(['steps' => $steps]);

        // The review step shows a block for each of these, after the blocks of the steps.
        // A block with a `component` is rendered in the same way as the section.
        $reviewSteps = $templateMgr->getTemplateVars('reviewSteps') ?: [];
        $reviewSteps[] = [
            'id' => 'buiReviewCustom',
            'component' => 'BuiSubmissionWizardReviewExample',
            'props' => [
                'title' => __('plugins.generic.backendUiExample.submissionWizardNewSection.name'),
            ],
        ];
        $templateMgr->assign('reviewSteps', $reviewSteps);

        return Hook::CONTINUE;
    }

    /**
     * 3. Submit: block the submission until the author has confirmed.
     *
     * The wizard does not know where to show an error of a section of a plugin.
     * It passes all errors to the components of the example as the `errors` prop,
     * and they show the one reported here.
     */
    public function validateSubmit(string $hookName, array $args): bool
    {
        $errors = &$args[0]; /** @var array $errors */
        $submission = $args[1]; /** @var Submission $submission */

        if (!$submission->getData(self::PROP)) {
            $errors[self::PROP] = [__('plugins.generic.backendUiExample.submissionWizardNewSection.required')];
        }

        return Hook::CONTINUE;
    }
}
