<?php

declare(strict_types=1);

namespace WhiteLabel\Wordpress;

/**
 * Migration from the folder "white-label" (releases up to 0.4.0): WordPress lists that copy as a second
 * plugin. Both use the same option and files, so they must never run together, and deleting the older one
 * must not run its uninstall.php: it removes the settings.
 *
 * Loaded by the entry file before the autoloader, so it uses no other class of the plugin.
 */
final class OlderCopy
{
    public const PLUGIN = 'white-label/white-label.php';

    /** Active on this site or network-wide, and really this plugin (another one may use the folder). */
    public static function isActive(): bool
    {
        $network = is_multisite() ? (array) get_site_option('active_sitewide_plugins', []) : [];

        return (\in_array(self::PLUGIN, (array) get_option('active_plugins', []), true) || isset($network[self::PLUGIN]))
            && self::isOurs();
    }

    /**
     * Runs right before WordPress looks for the older copy's uninstall.php. The folder is about to be
     * deleted, so removing that file first is all it takes, on every site of a multisite. Only while
     * this copy is active: WordPress does not load an inactive plugin.
     *
     * @param string $plugin
     */
    public static function beforeUninstall($plugin): void
    {
        if ($plugin !== self::PLUGIN || !self::isOurs()) {
            return;
        }

        $file = WP_PLUGIN_DIR . '/white-label/uninstall.php';
        if (is_file($file)) {
            wp_delete_file($file);
            clearstatcache(true, $file);
        }
        if (is_file($file)) {
            // Going on would run it. Nothing has been deleted yet, so stop here.
            wp_die(esc_html__('Yoolab White Label: the older copy was not deleted, because its uninstall.php could not be removed first and would delete your settings. Delete the folder wp-content/plugins/white-label by hand instead.', 'yoolab-white-label-for-yootheme-pro'));
        }
    }

    public static function notice(): void
    {
        if (!current_user_can('activate_plugins')) {
            return;
        }
        printf(
            '<div class="notice notice-warning"><p>%s</p></div>',
            esc_html__('Yoolab White Label for YOOtheme Pro: an older copy of this plugin (folder "white-label") is still active, so this copy waits. Keep this copy active, deactivate the older one, then delete it: your settings are kept.', 'yoolab-white-label-for-yootheme-pro'),
        );
    }

    private static function isOurs(): bool
    {
        return is_file(WP_PLUGIN_DIR . '/white-label/modules/whitelabel/bootstrap.php');
    }
}
