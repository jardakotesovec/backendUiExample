<?php

/**
 * @file examples/submissionForm/SubmissionFormExample.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Example: customise the submission wizard from a plugin.
 *
 * - PublicationStatements adds two required statement fields to the Details step.
 * - RequiredContributorFields makes affiliations and CRediT roles required for contributors.
 *
 * Each part is independent, delete the line below to drop one of them.
 */

namespace APP\plugins\generic\backendUiExample\examples\submissionForm;

use PKP\facades\Locale;
use PKP\plugins\Plugin;

class SubmissionFormExample
{
    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        // This example keeps its own locale file next to its code
        Locale::registerPath($this->plugin->getPluginPath() . '/examples/submissionForm/locale');

        (new PublicationStatements())->register();
        (new RequiredContributorFields())->register();
    }
}
