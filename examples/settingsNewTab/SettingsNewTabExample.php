<?php

/**
 * @file examples/settingsNewTab/SettingsNewTabExample.php
 *
 * Copyright (c) 2026 Simon Fraser University
 * Copyright (c) 2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Example: add a tab to a settings page.
 *
 * The tab shows a Vue component of the plugin, which gets its data from PHP.
 * The data here is a form created in PHP.
 */

namespace APP\plugins\generic\backendUiExample\examples\settingsNewTab;

use APP\core\Application;
use APP\template\TemplateManager;
use PKP\components\forms\FieldText;
use PKP\components\forms\FormComponent;
use PKP\plugins\Hook;
use PKP\plugins\Plugin;

class SettingsNewTabExample
{
    public function __construct(protected Plugin $plugin)
    {
    }

    public function register(): void
    {
        Hook::add('Template::Settings::website', $this->addTab(...));
        Hook::add('TemplateManager::display', $this->addData(...));
    }

    /**
     * 1. The tab: add a template with the Vue component to Settings > Website.
     *
     * The settings pages are rendered from Smarty templates, which offer hooks to add more tabs.
     * See templates/settingsNewTab/tab.tpl
     */
    public function addTab(string $hookName, array $args): bool
    {
        $templateMgr = $args[1]; /** @var TemplateManager $templateMgr */
        $output = &$args[2]; /** @var string $output */

        $output .= $templateMgr->fetch($this->plugin->getTemplateResource('settingsNewTab/tab.tpl'));

        return Hook::CONTINUE;
    }

    /**
     * 2. The data: pass it from PHP to the page.
     *
     * Everything given to `setState()` is available in the templates of the page,
     * the template of the tab passes it to the Vue component as a prop.
     */
    public function addData(string $hookName, array $args): bool
    {
        $templateMgr = $args[0]; /** @var TemplateManager $templateMgr */
        $template = $args[1]; /** @var string $template */

        // Only on the page where the tab is
        if ($template !== 'management/website.tpl') {
            return Hook::CONTINUE;
        }

        $templateMgr->setState([
            'buiSettingsNewTabData' => [
                'form' => $this->getForm()->getConfig(),
            ],
        ]);

        return Hook::CONTINUE;
    }

    /**
     * A form created in PHP, as the application does it for its own forms.
     *
     * The component gets the configuration of the form and shows it with `<PkpForm>`.
     */
    protected function getForm(): FormComponent
    {
        $request = Application::get()->getRequest();

        $locales = $request->getSite()->getSupportedLocaleNames();
        $locales = array_map(
            fn (string $locale, string $name) => ['key' => $locale, 'label' => $name],
            array_keys($locales),
            $locales
        );

        // The form is only shown in this example. Nothing answers at this URL,
        // in your plugin it is the API endpoint that saves the form.
        $saveUrl = $request->getDispatcher()->url(
            $request,
            Application::ROUTE_API,
            $request->getContext()->getData('urlPath'),
            'examplePlugin/saveSettings'
        );

        $form = new FormComponent('buiSettingsNewTabForm', 'POST', $saveUrl, $locales);

        $form->addField(new FieldText('exampleTitle', [
            'label' => __('plugins.generic.backendUiExample.settingsNewTab.form.title'),
            'isRequired' => true,
            'value' => '',
        ]));

        return $form;
    }
}
