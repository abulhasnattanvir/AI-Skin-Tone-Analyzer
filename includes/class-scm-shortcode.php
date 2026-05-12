<?php

if (!defined('ABSPATH')) {
    exit;
}

class SCM_Shortcode
{
    public function __construct()
    {
        add_shortcode(
            'smart_color_matcher',
            [$this, 'render']
        );
    }

    public function render()
    {
        ob_start();

        include SCM_PLUGIN_PATH . 'templates/upload-form.php';

        return ob_get_clean();
    }
}