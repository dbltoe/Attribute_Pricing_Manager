<?php
/**
 * Attribute Pricing Manager -- plugin manifest.
 *
 * @package  AttributePricingManager
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */

/**
 * Links shown in the Plugin Manager, alongside Install / Uninstall / Disable.
 *
 * Zen Cart stores `pluginDescription` in `plugin_control.description` (a TEXT
 * column) and echoes it into the Plugin Manager's info box as raw HTML,
 * without escaping, on every release from v1.5.8 to v3.0.0. That box is also
 * where the action buttons live, so markup placed here appears exactly once,
 * right where the store owner is already looking, with no core file changed.
 *
 * ReadMe opens README.md through the plugin's own admin page
 * (index.php?cmd=attribute_pricing_manager_readme): behind the admin login,
 * superusers only, in its own window. It is shown only to superusers; the page
 * enforces that too, because Zen Cart 1.5.8-2.1 keep the description they
 * first saw. Forum Thread and GitHub go off-site, so they open in a new
 * window with rel="noopener noreferrer" (zencart/zencart#8031).
 *
 * On v2.2 and later the description is refreshed from this file on every
 * Plugin Manager scan. On v1.5.8, v2.0 and v2.1 it is not: those releases
 * update only the `infs` column for a row that already exists, so the
 * description is whatever was captured the first time Plugin Manager saw the
 * plugin. The one state-dependent part, the Settings button, is handled
 * below.
 */
$apmReadmeUrl = 'index.php?cmd=attribute_pricing_manager_readme';
// Zen Cart 3.0.0 reads every manifest on every admin page, early (template resolver),
// before admin access is set up: zen_is_superuser() there is a fatal "Undefined constant
// SUPERUSER_PROFILE" that takes down the whole admin. Ask only once that exists.
$apmShowReadme = true;
if (function_exists('zen_is_superuser') && defined('SUPERUSER_PROFILE')) {
    $apmShowReadme = zen_is_superuser();
}
$apmGithubUrl = 'https://github.com/dbltoe/Attribute_Pricing_Manager';

/**
 * The Zen Cart forum's support thread for this plugin.
 *
 * PUT THE URL HERE BEFORE THE FIRST RELEASE, not after. On v1.5.8, v2.0 and
 * v2.1 plugin_control.description is written only by the INSERT that first
 * creates the row, so a link added later never reaches those stores short of
 * an uninstall and re-install. An empty string renders nothing at all, which
 * is the right outcome before the thread exists.
 */
$apmForumUrl = 'https://www.zen-cart.com/threads/207329?page=1#post-1347048';

/**
 * The Settings button: this plugin's Configuration page, shown only once the
 * plugin is installed. Its gID is assigned at install, so it differs from
 * store to store and can't be written here; it's read from the admin page the
 * installer registers (page key configAttributePricingManager). The link is
 * relative ("index.php?cmd=configuration&gID=N") because Plugin Manager is an
 * admin page, so it survives a domain or admin-folder rename.
 *
 * Zen Cart reads manifests only on the Plugin Manager page, but the lookup is
 * still guarded so a manifest read anywhere else (no database, catalog side,
 * CLI) just leaves the button out. On v2.2 and later this file is re-read on
 * every Plugin Manager visit, so the button follows the install state by
 * itself; on v1.5.8, v2.0 and v2.1 the installer saves the re-read
 * description at Install, Upgrade and Uninstall (apmRefreshPluginDescription).
 */
$apmSettingsUrl = '';
if (defined('IS_ADMIN_FLAG') && IS_ADMIN_FLAG === true && defined('TABLE_ADMIN_PAGES')
    && isset($GLOBALS['db']) && is_object($GLOBALS['db'])) {
    $apmPage = $GLOBALS['db']->Execute(
        "SELECT main_page, page_params FROM " . TABLE_ADMIN_PAGES
        . " WHERE page_key = 'configAttributePricingManager' LIMIT 1"
    );
    if (!$apmPage->EOF && defined($apmPage->fields['main_page'])) {
        $apmSettingsUrl = 'index.php?cmd=' . constant($apmPage->fields['main_page'])
            . '&' . $apmPage->fields['page_params'];
    }
}

// One row of buttons: ReadMe | Settings | Forum Thread | GitHub. The tighter
// padding and gaps keep all four on one line in Plugin Manager's side panel
// from a 1366px-wide window up (measured on the v2.2 admin).
$apmButtonGap = '4px';
$apmButtonStyle = ' style="margin:0 ' . $apmButtonGap . ' 0 0;padding-left:8px;padding-right:8px"';
$apmButton = static function ($url, $label, $newTab) use ($apmButtonStyle) {
    return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"'
        . ($newTab ? ' target="_blank" rel="noopener noreferrer"' : '')
        . ' class="btn btn-primary" role="button"' . $apmButtonStyle . '>' . $label . '</a>';
};

$apmLinks =
    '<div style="margin:10px 0 0;padding:0 0 0 ' . $apmButtonGap . '">'
    . ($apmShowReadme ? $apmButton($apmReadmeUrl, 'ReadMe', true) : '')
    . ($apmSettingsUrl !== '' ? $apmButton($apmSettingsUrl, 'Settings', false) : '')
    . ($apmForumUrl !== '' ? $apmButton($apmForumUrl, 'Forum Thread', true) : '')
    . $apmButton($apmGithubUrl, 'GitHub', true)
    . '</div>';

return [
    'pluginVersion' => 'v1.1.3',
    'pluginName' => 'Attribute Pricing Manager',
    'pluginDescription' =>
        'Replaces the static "Starting at:" price on product pages with a running '
        . 'total that changes as the customer picks options, and puts it right in '
        . 'front of the Add to Cart button. The figure is worked out the way the '
        . 'shopping cart works it out, so what they see is what they will pay. '
        . 'No AJAX, no template edits; works with the stock templates and ZCA Bootstrap.'
        . $apmLinks,
    // Shown as the Author in Plugin Manager, and stored in
    // plugin_control.author / plugin_control_versions.author (varchar(64)).
    'pluginAuthor' => 'myZenCartZone.com (dbltoe)',
    // ID from the Zen Cart Plugins Library -- the "Plugin ID" printed on the
    // plugin's Library page, not the release number in a download URL.
    // Plugin Manager sends it to the version server to check for updates.
    // It has to be right the FIRST time a store sees the plugin: on
    // v1.5.8/v2.0/v2.1 plugin_control.zc_contrib_id is written only by the
    // INSERT that creates the row (v2.2 and later refresh it on every Plugin
    // Manager scan). A bare integer, never quoted.
    'pluginId' => 2456, // assigned by the Library 2026-10-06; replaces 2258, which was also another plugin's id
    'zcVersions' => ['v1.5.8', 'v2.0.0', 'v2.0.1', 'v2.0.2', 'v2.1.0', 'v2.1.1', 'v2.2.0', 'v2.2.1', 'v2.2.2', 'v2.2.3', 'v2.3.0', 'v3.0.0'],
    'changelog' => 'changelog.txt',
    'github_repo' => $apmGithubUrl,
    'pluginGroups' => [],
];
