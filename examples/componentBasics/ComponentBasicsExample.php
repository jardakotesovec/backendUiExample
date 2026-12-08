<?php

/**
 * @file examples/componentBasics/ComponentBasicsExample.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Example: what a Vue component of a plugin can do.
 *
 * The PHP part only gives the component a place to be shown, a tab in Settings > Website.
 * How the tab is added is explained in the settingsNewTab example.
 */

namespace APP\plugins\generic\backendUiExample\examples\componentBasics;

use APP\template\TemplateManager;
use PKP\plugins\Hook;
use PKP\plugins\Plugin;

class ComponentBasicsExample
{
    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        Hook::add('Template::Settings::website', $this->addTab(...));
    }

    public function addTab(string $hookName, array $args): bool
    {
        $templateMgr = $args[1]; /** @var TemplateManager $templateMgr */
        $output = &$args[2]; /** @var string $output */

        $output .= $templateMgr->fetch($this->plugin->getTemplateResource('componentBasics/tab.tpl'));

        return Hook::CONTINUE;
    }
}
