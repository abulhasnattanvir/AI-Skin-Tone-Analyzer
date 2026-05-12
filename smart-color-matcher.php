<?php

/**
 * Plugin Name: Smart Color Matcher
 * Plugin URI: https://example.com/smart-color-matcher
 * Description: AI-powered skin tone fashion recommendation plugin that detects skin tone from uploaded images and suggests matching fashion colors.
 * Version: 1.0.0
 * Author: Abul Hasnat Tanvir
 * Author URI: https://linuxbangla.com
 * Requires at least: 6.0
 * Tested up to: 6.9
 * Requires PHP: 8.0
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: smart-color-matcher
 * Domain Path: /languages
 *
 * @package SmartColorMatcher
 */


if (!defined('ABSPATH')) {
    exit;
}

define('SCM_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('SCM_PLUGIN_URL', plugin_dir_url(__FILE__));

function scm_init() {
    if (!class_exists('WooCommerce')) {
        add_action('admin_notices', function () {
?>
<div class="notice notice-error">
    <p>
        <?php esc_html_e('Smart Color Matcher requires WooCommerce plugin.', 'smart-color-matcher'); ?>
    </p>
</div>
<?php
        });
        return;
    }

    require_once SCM_PLUGIN_PATH . 'includes/class-scm-plugin.php';

    SCM_Plugin::init();
}
add_action('plugins_loaded', 'scm_init');