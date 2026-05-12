<?php

if (!defined('ABSPATH')) {
    exit;
}

class SCM_Admin
{
    public function __construct()
    {
        add_action('admin_menu', [$this, 'menu']);
    }

    public function menu()
    {
        add_menu_page(
            'Smart Color Matcher',
            'Color Matcher',
            'manage_options',
            'smart-color-matcher',
            [$this, 'dashboard'],
            'dashicons-art',
            25
        );
    }

    public function dashboard()
    {
?>
<div class="wrap">
    <h1>Smart Color Matcher</h1>

    <p>
        Use shortcode:
    </p>

    <code>
                [smart_color_matcher]
            </code>
</div>
<?php
    }
}