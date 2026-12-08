{**
 * templates/settingsNewTab/tab.tpl
 *
 * Copyright (c) 2023 Simon Fraser University
 * Copyright (c) 2023 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * Example settingsNewTab: a tab with a Vue component of the plugin.
 *
 * `buiSettingsNewTabData` is the data passed from PHP with setState().
 *}
<tab id="buiSettingsNewTab" label="{translate key="plugins.generic.backendUiExample.settingsNewTab.tab"}">
	<bui-settings-new-tab :init-data="buiSettingsNewTabData" />
</tab>
