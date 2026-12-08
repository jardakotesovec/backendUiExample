<?php

/**
 * @file BackendUiExamplePlugin.php
 *
 * Copyright (c) 2023 Simon Fraser University
 * Copyright (c) 2023 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Backend Ui Example Plugin
 *
 * The plugin itself only loads the JavaScript and CSS build and registers the examples.
 * Each example lives in its own folder, see examples/<name>/README.md
 */

namespace APP\plugins\generic\backendUiExample;

use APP\core\Application;
use APP\template\TemplateManager;
use PKP\facades\Locale;
use PKP\plugins\GenericPlugin;

class BackendUiExamplePlugin extends GenericPlugin
{
    /**
     * @copydoc Plugin::register()
     *
     * @param null|mixed $mainContextId
     */
    public function register($category, $path, $mainContextId = null)
    {
        if (parent::register($category, $path, $mainContextId)) {
            if ($this->getEnabled($mainContextId)) {
                $this->addJavaScriptAndStyles();
                $this->addExampleLocales();

                // The PHP part of the examples. An example without a line here has no PHP part.
                // The Vue part of the examples is imported in resources/js/main.js
                (new examples\settingsNewTab\SettingsNewTabExample($this))->register();
                (new examples\componentBasics\ComponentBasicsExample($this))->register();
                (new examples\managerNewColumn\ManagerNewColumnExample($this))->register();
                (new examples\submissionWizardNewSection\SubmissionWizardNewSectionExample($this))->register();
                (new examples\submissionWizardNewField\SubmissionWizardNewFieldExample($this))->register();
                (new examples\submissionWizardRequiredField\SubmissionWizardRequiredFieldExample($this))->register();
            }
            return true;
        }
        return false;
    }

    /**
     * Load the files built from resources/js/main.js on every page of the backend.
     *
     * This is what your plugin needs to get its Vue components to the browser.
     */
    public function addJavaScriptAndStyles(): void
    {
        $request = Application::get()->getRequest();
        $templateMgr = TemplateManager::getManager($request);
        $buildUrl = "{$request->getBaseUrl()}/{$this->getPluginPath()}/public/build";

        $templateMgr->addJavaScript(
            'BackendUiExample',
            "{$buildUrl}/build.iife.js",
            [
                'inline' => false,
                'contexts' => ['backend'],
                'priority' => TemplateManager::STYLE_SEQUENCE_LAST
            ]
        );
        $templateMgr->addStyleSheet(
            'backendUiExampleStyle',
            "{$buildUrl}/build.css",
            ['contexts' => ['backend']]
        );
    }

    /**
     * Register the locale folder of every example.
     *
     * Only needed because each example keeps its texts next to its code.
     * In your plugin put the texts to the `locale` folder of the plugin, which is loaded automatically.
     */
    public function addExampleLocales(): void
    {
        foreach (glob("{$this->getPluginPath()}/examples/*/locale") as $localePath) {
            Locale::registerPath($localePath);
        }
    }

    /**
     * Get the display name of this plugin.
     *
     * @return string
     */
    public function getDisplayName()
    {
        return __('plugins.generic.backendUiExample.displayName');
    }

    /**
     * Get a description of the plugin.
     */
    public function getDescription()
    {
        return __('plugins.generic.backendUiExample.description');
    }
}
