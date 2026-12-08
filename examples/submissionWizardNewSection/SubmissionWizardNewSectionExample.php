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
 * A second component shows it in the review step.
 */

namespace APP\plugins\generic\backendUiExample\examples\submissionWizardNewSection;

use APP\core\Application;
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

    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        Hook::add('TemplateManager::display', $this->addToSubmissionWizard(...));
    }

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

        // 1. The section: add it to the sections of a step.
        //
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
                    'props' => ['submissionId' => $submission->getId()],
                ];
            }
        }
        unset($step);
        $templateMgr->setState(['steps' => $steps]);

        // 2. The review step: add a block of your own after the blocks of the steps.
        //
        // It is rendered by the component with the given props, in the same way as the section.
        $reviewSteps = $templateMgr->getTemplateVars('reviewSteps') ?: [];
        $reviewSteps[] = [
            'id' => 'buiReviewCustom',
            'component' => 'BuiSubmissionWizardReviewExample',
            'props' => [
                'submissionId' => $submission->getId(),
                'title' => __('plugins.generic.backendUiExample.submissionWizardNewSection.review.title'),
            ],
        ];
        $templateMgr->assign('reviewSteps', $reviewSteps);

        return Hook::CONTINUE;
    }
}
