<?php

if (!defined('ABSPATH')) {
    exit;
}

class SCM_Plugin
{
    public static function init()
    {
        self::includes();
        self::hooks();
    }

    private static function includes()
    {
        require_once SCM_PLUGIN_PATH . 'includes/class-scm-assets.php';

        require_once SCM_PLUGIN_PATH . 'includes/class-scm-shortcode.php';

        require_once SCM_PLUGIN_PATH . 'includes/class-scm-ajax.php';

        require_once SCM_PLUGIN_PATH . 'includes/class-scm-image-processor.php';

        require_once SCM_PLUGIN_PATH . 'includes/class-scm-color-engine.php';

        require_once SCM_PLUGIN_PATH . 'includes/class-scm-product-matcher.php';

        require_once SCM_PLUGIN_PATH . 'includes/class-scm-admin.php';
    }

    private static function hooks()
    {
        new SCM_Assets();

        new SCM_Shortcode();

        new SCM_Ajax();

        new SCM_Admin();
    }
}