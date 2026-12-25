<?php
/**
 * Plugin Name: Yoolab White Label for YOOtheme Pro
 * Plugin URI: https://github.com/yoolab-dev/yoolab-white-label-for-yootheme-pro
 * Description: Shows your agency's brand instead of YOOtheme in the admin and hides technical panels from clients. Not affiliated with YOOtheme GmbH.
 * Version: {{VERSION}}
 * Author: Lucas C.S.
 * Author URI: https://github.com/lucascouts
 * License: MIT
 * Text Domain: yoolab-white-label-for-yootheme-pro
 * Requires at least: 6.4
 * Requires PHP: 8.3
 */

defined('ABSPATH') || exit();

use WhiteLabel\Wordpress\OlderCopy;
use YOOtheme\Application;

// Up to 0.4.0 the plugin lived in the folder "white-label", so WordPress lists both. This copy waits until
// the older one is deactivated, and keeps the settings when that one is deleted.
require_once __DIR__ . '/modules/whitelabel-wordpress/src/OlderCopy.php';

add_action('pre_uninstall_plugin', [OlderCopy::class, 'beforeUninstall']);

if (OlderCopy::isActive()) {
    add_action('admin_notices', [OlderCopy::class, 'notice']);
    add_action('network_admin_notices', [OlderCopy::class, 'notice']);

    return;
}

// Based on the YOOtheme Starter Plugin entry file (MIT, see NOTICE).
add_action('after_setup_theme', function () {
    // YOOtheme Pro is not the active theme: stay inert, tell administrators why.
    if (!class_exists(Application::class, false)) {
        add_action('admin_notices', function () {
            if (current_user_can('activate_plugins')) {
                printf(
                    '<div class="notice notice-warning"><p>%s</p></div>',
                    esc_html__('Yoolab White Label for YOOtheme Pro does nothing: YOOtheme Pro is not the active theme.', 'yoolab-white-label-for-yootheme-pro'),
                );
            }
        });

        return;
    }

    require __DIR__ . '/vendor/autoload.php';

    Application::getInstance()->load(__DIR__ . '/modules/*/bootstrap.php');
}, 20);
