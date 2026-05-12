<?php

/**
 * Plugin Name: Smart Color Matcher
 * Description: AI-powered skin tone fashion recommendation plugin.
 * Version: 1.0.0
 * Text Domain: smart-color-matcher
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