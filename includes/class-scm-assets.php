<?php

if (!defined('ABSPATH')) {
    exit;
}

class SCM_Assets
{
    public function __construct()
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueue']);
    }

    public function enqueue()
    {
        wp_enqueue_script(
            'mediapipe-facemesh',
            'https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js',
            [],
            '1.0.0',
            true
        );

        wp_enqueue_script(
            'mediapipe-camera',
            'https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js',
            [],
            '1.0.0',
            true
        );

        wp_enqueue_script(
            'mediapipe-drawing',
            'https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js',
            [],
            '1.0.0',
            true
        );

        wp_enqueue_style(
            'scm-style',
            SCM_PLUGIN_URL . 'assets/css/style.css',
            [],
            '1.0.0'
        );

        wp_enqueue_script(
            'scm-script',
            SCM_PLUGIN_URL . 'assets/js/script.js',
            ['jquery', 'mediapipe-facemesh', 'mediapipe-camera', 'mediapipe-drawing'],
            '1.0.0',
            true
        );

        wp_localize_script(
            'scm-script',
            'scm_ajax',
            [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('scm_nonce'),
            ]
        );
    }
}